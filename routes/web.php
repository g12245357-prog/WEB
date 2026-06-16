<?php

use App\Http\Controllers\TestController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UsuarioController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::get('/home', function () {
    return view('home');
})->name('home');

Route::get('/rifa', function () {
    // load static raffles definitions
    $raffles = [];
    $dataFile = resource_path('data/raffles.php');
    if (file_exists($dataFile)) {
        $raffles = require $dataFile;
    }

    // compute metrics for each raffle based on purchases data
    $purchasesFile = storage_path('app/rifa_purchases.json');
    $purchases = [];
    if (file_exists($purchasesFile)) {
        $content = @file_get_contents($purchasesFile);
        $purchases = $content ? json_decode($content, true) ?? [] : [];
    }

    $byRaffle = [];
    foreach ($purchases as $p) {
        $id = $p['rifa_id'] ?? null;
        if (! $id) continue;
        $byRaffle[$id] = ($byRaffle[$id] ?? 0) + (isset($p['quantidade']) ? (int)$p['quantidade'] : 0);
    }

    foreach ($raffles as &$r) {
        $rSold = $byRaffle[$r['id']] ?? 0;
        $r['sold'] = $rSold;
        $r['revenue'] = $rSold * ($r['price'] ?? 0);
        $r['soldPercent'] = $r['goal'] > 0 ? min(100, round(($rSold / $r['goal']) * 100)) : 0;
    }

    // Compute global metrics for the listing (total tickets sold, revenue, progress)
    $ticketCount = 0;
    $totalRevenue = 0.0;
    foreach ($purchases as $p) {
        $ticketCount += isset($p['quantidade']) ? (int)$p['quantidade'] : 0;
        $totalRevenue += isset($p['valor_total']) ? (float)$p['valor_total'] : 0.0;
    }

    // Choose a sensible goal: sum of raffle goals if available, otherwise 1000
    $totalGoal = 0;
    foreach ($raffles as $r) {
        $totalGoal += isset($r['goal']) ? (int)$r['goal'] : 0;
    }
    if ($totalGoal <= 0) {
        $totalGoal = 1000;
    }

    $soldPercent = $ticketCount > 0 ? min(100, round(($ticketCount / $totalGoal) * 100)) : 0;
    $ticketsLeft = max(0, $totalGoal - $ticketCount);

    // daysToDraw: pick the smallest positive daysToDraw among raffles or default to 7
    $days = array_filter(array_map(function($r){ return isset($r['daysToDraw']) ? (int)$r['daysToDraw'] : null; }, $raffles));
    $daysToDraw = !empty($days) ? min($days) : 7;

    return view('rifa', [
        'raffles' => $raffles,
        'soldNumbers' => $ticketCount,
        'totalRevenue' => $totalRevenue,
        'soldPercent' => $soldPercent,
        'ticketsLeft' => $ticketsLeft,
        'daysToDraw' => $daysToDraw,
    ]);
})->name('rifa');

Route::post('/rifa/comprar', function (Request $request) {
    $dados = $request->validate([
        'nome' => ['required', 'string', 'max:80'],
        'telefone' => ['required', 'string', 'max:20'],
        'quantidade' => ['required', 'integer', 'min:1', 'max:500'],
        'payment_method' => ['required', 'string', 'in:pix,boleto,cartao'],
        'rifa_id' => ['nullable', 'string'],
    ]);

    $precos = [
        'pix' => 1.00,
        'boleto' => 1.10,
        'cartao' => 1.20,
    ];

    $metodos = [
        'pix' => 'PIX',
        'boleto' => 'Boleto',
        'cartao' => 'Cartão',
    ];

    // If a specific raffle was selected, use its configured price
    $valorUnitario = $precos[$dados['payment_method']];
    if (!empty($dados['rifa_id'])) {
        $dataFile = resource_path('data/raffles.php');
        if (file_exists($dataFile)) {
            $allRaffles = require $dataFile;
            foreach ($allRaffles as $r) {
                if (isset($r['id']) && $r['id'] === $dados['rifa_id']) {
                    $valorUnitario = isset($r['price']) ? (float)$r['price'] : $valorUnitario;
                    break;
                }
            }
        }
    }
    $valorTotal = $dados['quantidade'] * $valorUnitario;

    $numeros = [];
    while (count($numeros) < $dados['quantidade']) {
        $numero = str_pad((string) random_int(1, 99999), 5, '0', STR_PAD_LEFT);
        $numeros[$numero] = $numero;
    }

    // Gerar informações de pagamento simuladas
    $paymentInfo = [];
    if ($dados['payment_method'] === 'pix') {
        try {
            $pixCode = 'PIX-' . strtoupper(bin2hex(random_bytes(4)));
        } catch (\Exception $e) {
            $pixCode = 'PIX-' . strtoupper(substr(md5(uniqid('', true)), 0, 8));
        }
        $paymentInfo = [
            'tipo' => 'PIX',
            'codigo' => $pixCode,
            'instrucoes' => 'Pague via PIX usando o código acima ou cole no seu app bancário.',
        ];
    } elseif ($dados['payment_method'] === 'boleto') {
        $linha = sprintf('23790.%05d %05d %05d %1d %010d', random_int(10000, 99999), random_int(10000, 99999), random_int(10000, 99999), random_int(0,9), random_int(1000000000, 9999999999));
        $paymentInfo = [
            'tipo' => 'Boleto',
            'linha_digitavel' => $linha,
            'vencimento' => date('Y-m-d', strtotime('+5 days')),
            'instrucoes' => 'Pague o boleto até a data de vencimento informada.',
        ];
    } else {
        $checkoutUrl = url('/checkout/simulado') . '?ref=' . urlencode($dados['nome']) . '&v=' . $valorTotal;
        $paymentInfo = [
            'tipo' => 'Cartão',
            'checkout_url' => $checkoutUrl,
            'instrucoes' => 'Siga para o checkout para finalizar o pagamento com cartão (simulado).',
        ];
    }

    // gerar id de compra único
    $purchaseId = uniqid('rifa_', true);

    session([
        'rifa_compra' => [
            'id' => $purchaseId,
            'nome' => $dados['nome'],
            'telefone' => $dados['telefone'],
            'quantidade' => $dados['quantidade'],
            'rifa_id' => $dados['rifa_id'] ?? null,
            'pagamento' => $metodos[$dados['payment_method']],
            'payment_method' => $dados['payment_method'],
            'payment' => $paymentInfo,
            'valor_unitario' => $valorUnitario,
            'valor_total' => $valorTotal,
            'numeros' => array_values($numeros),
        ],
    ]);

    // Salvar registro da compra em arquivo para exibir compradores
    try {
        $purchasesFile = storage_path('app/rifa_purchases.json');
        $existing = [];
        if (file_exists($purchasesFile)) {
            $content = @file_get_contents($purchasesFile);
            $existing = $content ? json_decode($content, true) ?? [] : [];
        }

        $existing[] = [
            'id' => $purchaseId,
            'rifa_id' => $dados['rifa_id'] ?? null,
            'nome' => $dados['nome'],
            'telefone' => $dados['telefone'],
            'quantidade' => $dados['quantidade'],
            'numeros' => array_values($numeros),
            'valor_total' => $valorTotal,
            'metodo' => $metodos[$dados['payment_method']],
            'created_at' => date('c'),
        ];

        @file_put_contents($purchasesFile, json_encode($existing, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX);
    } catch (\Exception $e) {
        // falha ao gravar arquivo não deve quebrar fluxo
    }

    return redirect()->route('rifa.numeros');
})->name('rifa.comprar');

Route::get('/rifa/numeros', function () {
    $compra = session('rifa_compra');

    if (! $compra) {
        return redirect()->route('rifa')->with('erro', 'Escolha seus números primeiro.');
    }

    $chanceDeGanho = 90; // 90% de chance de sortear um número do usuário

    if (mt_rand(1, 100) <= $chanceDeGanho && ! empty($compra['numeros'])) {
        $numeroSorteado = $compra['numeros'][array_rand($compra['numeros'])];
    } else {
        $numeroSorteado = str_pad((string) random_int(1, 99999), 5, '0', STR_PAD_LEFT);
    }

    $ganhou = in_array($numeroSorteado, $compra['numeros'], true);

    // Ler compradores recentes do arquivo
    $purchasesFile = storage_path('app/rifa_purchases.json');
    $compradores = [];
    if (file_exists($purchasesFile)) {
        $content = @file_get_contents($purchasesFile);
        $all = $content ? json_decode($content, true) ?? [] : [];
        // mostra os últimos 10 compradores
        $compradores = array_reverse(array_slice($all, -10));
    }

    return view('rifa_numeros', [
        'compra' => $compra,
        'numeroSorteado' => $numeroSorteado,
        'ganhou' => $ganhou,
        'compradores' => $compradores,
    ]);
})->name('rifa.numeros');

// Show a specific raffle purchase page
Route::get('/rifa/compra/{id}', function ($id) {
    $dataFile = resource_path('data/raffles.php');
    $raffles = [];
    if (file_exists($dataFile)) {
        $raffles = require $dataFile;
    }

    $found = null;
    foreach ($raffles as $r) {
        if (isset($r['id']) && $r['id'] === $id) {
            $found = $r;
            break;
        }
    }

    if (! $found) {
        return redirect()->route('rifa')->with('erro', 'Rifa não encontrada');
    }

    return view('rifa_compra', ['raffle' => $found]);
})->name('rifa.compra');



Route::get('/digita_codigo', function () {
    return view('digita_codigo');
})->name('digita_codigo');

// Checkout simulado (página exibida quando o usuário escolhe pagamento por cartão)
Route::get('/checkout/simulado', function (Request $request) {
    $compra = session('rifa_compra', null);

    if (! $compra) {
        // Tentar montar a compra a partir de query params (quando chamado via link)
        $compra = [
            'nome' => $request->query('ref', 'Cliente'),
            'quantidade' => (int) $request->query('q', 1),
            'valor_total' => $request->query('v', 1),
            'payment' => ['tipo' => 'Cartão'],
            'numeros' => [],
        ];
    }

    $purchasesFile = storage_path('app/rifa_purchases.json');
    $purchaseCount = 0;
    $ticketCount = 0;
    $uniqueBuyers = 0;
    $buyerNames = [];

    if (file_exists($purchasesFile)) {
        $content = @file_get_contents($purchasesFile);
        $all = $content ? json_decode($content, true) ?? [] : [];
        $purchaseCount = count($all);
        foreach ($all as $purchase) {
            $ticketCount += isset($purchase['quantidade']) ? (int) $purchase['quantidade'] : 0;
            if (! empty($purchase['nome'])) {
                $buyerNames[] = trim(strtolower($purchase['nome']));
            }
        }
        $uniqueBuyers = count(array_unique($buyerNames));
    }

    $ticketGoal = 1000;
    $soldPercent = $ticketCount > 0 ? min(100, round(($ticketCount / $ticketGoal) * 100)) : 0;
    $ticketLeft = max(0, $ticketGoal - $ticketCount);
    $paidTickets = $ticketCount;
    $reservedTickets = 0;
    $winChance = $ticketCount + max(0, (int) ($compra['quantidade'] ?? 0)) > 0
        ? round(((int) ($compra['quantidade'] ?? 0) / max(1, $ticketCount + (int) ($compra['quantidade'] ?? 0))) * 100, 2)
        : 0;

    return view('checkout_simulado', [
        'compra' => $compra,
        'purchaseCount' => $purchaseCount,
        'ticketCount' => $ticketCount,
        'uniqueBuyers' => $uniqueBuyers,
        'ticketGoal' => $ticketGoal,
        'soldPercent' => $soldPercent,
        'ticketLeft' => $ticketLeft,
        'winChance' => $winChance,
        'paidTickets' => $paidTickets,
        'reservedTickets' => $reservedTickets,
    ]);
})->name('checkout.simulado');

Route::post('/checkout/simulado/complete', function (Request $request) {
    $compra = session('rifa_compra');
    if ($compra) {
        // Não armazenar número completo ou CVV — guardar apenas os 4 últimos dígitos para confirmação
        $cardNumber = $request->input('card_number');
        $cardName = $request->input('card_name');
        $cardExpiry = $request->input('card_expiry');

        $digits = preg_replace('/\D/', '', $cardNumber ?? '');
        $last4 = $digits !== '' ? substr($digits, -4) : null;

        $compra['paid'] = true;
        if ($last4) {
            $compra['payment']['card_last4'] = $last4;
        }
        if ($cardName) {
            $compra['payment']['card_name'] = $cardName;
        }

        session(['rifa_compra' => $compra]);
        return redirect()->route('rifa.numeros')->with('success', 'Pagamento concluído (simulado).');
    }

    return redirect()->route('rifa')->with('erro', 'Compra não localizada.');
});

// Mostrar recibo HTML imprimível
Route::get('/receipt/{id}', function ($id) {
    $purchasesFile = storage_path('app/rifa_purchases.json');
    if (!file_exists($purchasesFile)) {
        abort(404);
    }
    $content = @file_get_contents($purchasesFile);
    $all = $content ? json_decode($content, true) ?? [] : [];
    foreach ($all as $purchase) {
        if (isset($purchase['id']) && $purchase['id'] === $id) {
            return view('receipt', ['purchase' => $purchase]);
        }
    }
    abort(404);
})->name('receipt.view');

// Baixar recibo (força download do HTML imprimível)
Route::get('/receipt/{id}/download', function ($id) {
    $purchasesFile = storage_path('app/rifa_purchases.json');
    if (!file_exists($purchasesFile)) {
        abort(404);
    }
    $content = @file_get_contents($purchasesFile);
    $all = $content ? json_decode($content, true) ?? [] : [];
    foreach ($all as $purchase) {
        if (isset($purchase['id']) && $purchase['id'] === $id) {
            $html = view('receipt', ['purchase' => $purchase])->render();
            return response($html, 200, [
                'Content-Type' => 'text/html; charset=utf-8',
                'Content-Disposition' => 'attachment; filename="recibo-' . $id . '.html"'
            ]);
        }
    }
    abort(404);
});

Route::get('/esqueci-senha', function () {
    return view('esqueci_senha');
})->name('esqueci_senha');




// Página inicial
Route::get('/', function () {
    return view('splash');
})->name('splash');

Route::get('/perfil',[UsuarioController::class,'perfil']);
Route::get('/editar',[UsuarioController::class,'editar_perfil']);


// Outras páginas
Route::get('/laravel', function () {
    return view('welcome');
})->name('laravel');

Route::get('/servicos', function () {
    return view('servicos');
})->name('servicos');

Route::get('/loginuser', function () {
    return view('loginuser');
})->name('loginuser');

Route::redirect('/loginn', '/loginuser')->name('loginn');



Route::get('/cadastro', function () {
    return view('cadastrouser');
})->name('cadastro');

Route::redirect('/cadastrouser', '/cadastro');

Route::get('/sobre', function () {
    return view('sobre');
})->name('sobre');

Route::get('/contato', function () {
    return view('contato');
})->name('contato');

Route::get('/reserva', function () {
    return view('reserva');
})->name('reserva');


Route::get('/bemvindo', function () {
    return view('email.bemvindo', [
        'usuario' => (object) ['nome' => 'Usuário Teste'],
    ]);
})->name('bemvindo');



Route::get('/formulario',[Testcontroller::class,'abrir_form']);
Route::get('/deleta_carro/{id_carro}',[TestController::class,'deleta_carro']);
Route::get('/alterarformulario/{id_carro}',[TestController::class,'vercarro']);
Route::get('/frota',[Testcontroller::class,'conta_marca']);

Route::get('/frota',[Testcontroller::class,'conta_marca']);





Route::get('/dashboard',[TestController::class,'dashboard'])->name('dashboard');
Route::redirect('/deshboard', '/dashboard');


//Route::get('/dashboard', function () {
  //  return view('dashboard');
//})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


require __DIR__.'/auth.php';
