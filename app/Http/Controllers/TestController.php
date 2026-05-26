<?php

namespace App\Http\Controllers;

use App\Models\CarroModel;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class TestController extends Controller
{
    public function envia_teste(Request $request)
    {
        return response()->json([
            'Palmeiras' => '51',
            'numero' => $request->numero,
        ], 200);
    }

    public function soma(Request $request)
    {
        return response()->json([
            'soma' => $request->numero + $request->numero_dois,
        ], 200);
    }

    public function salva_carro(Request $request)
    {
        $request->validate([
            'modelo' => 'required',
            'ano' => 'required',
            'cor' => 'required',
            'placa' => 'required',
            'dono' => 'required',
            'valor' => 'required',
            'potencia' => 'required',
            'fabricante' => 'required',
            'tipo_gasolina' => 'required',
            'sobre' => 'required',
            'img' => 'nullable',
        ]);

        try {
            $carro = new CarroModel();
            $carro->modelo = $request->modelo;
            $carro->ano = $request->ano;
            $carro->cor = $request->cor;
            $carro->placa = $request->placa;
            $carro->dono = $request->dono;
            $carro->valor = $request->valor;
            $carro->potencia = $request->potencia;
            $carro->tipo_gasolina = $request->tipo_gasolina;
            $carro->fabricante = $request->fabricante;
            $carro->sobre = $request->sobre;
            $carro->img = $request->img;
            $carro->save();
            Cache::forget('dashboard');

            return response()->json([
                'erro' => 'n',
                'msg' => 'carro salvo',
                'carro' => $carro,
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'erro' => 's',
                'msg' => 'erro ao salvar carro',
            ], 500);
        }
    }

    public function exibe_carro($id)
    {
        return response()->json([
            'erro' => 'n',
            'carro' => CarroModel::find($id),
        ], 200);
    }

    public function todos_carros()
    {
        try {
            $carros = CarroModel::orderByDesc('id')->get();

            return response()->json([
                'erro' => 'n',
                'msg' => $carros->isEmpty() ? 'nenhum carro encontrado' : 'carros encontrados',
                'total' => $carros->count(),
                'carros' => $carros,
                'carro' => $carros,
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'erro' => 's',
                'msg' => 'erro ao listar carros',
            ], 500);
        }
    }

    public function vercarro($id)
    {
        $carro = CarroModel::find($id);

        return view('alterarformulario')->with('carro', $carro);
    }

    public function abrir_form(Request $request)
    {
        return view('formulario1');
    }

    public function dashboard()
    {
        $data = Cache::rememberForever('dashboard', function () {
            $data = [];

            $data['totalUsuarios'] = User::count();
            $data['totalCarros'] = CarroModel::count();
            $data['valorTotal'] = CarroModel::sum('valor');
            $data['potenciaMedia'] = CarroModel::avg('potencia');
            $data['fabricantes'] = CarroModel::distinct('fabricante')->count('fabricante');
            $data['totalModelos'] = CarroModel::distinct('modelo')->count('modelo');
            $data['carrosPorFabricante'] = CarroModel::select('fabricante', DB::raw('count(*) as total'))
                ->groupBy('fabricante')
                ->get();
            $data['carrosPorCombustivel'] = CarroModel::select('tipo_gasolina', DB::raw('count(*) as total'))
                ->groupBy('tipo_gasolina')
                ->get();
            $data['ultimosCarros'] = CarroModel::orderBy('id', 'desc')->limit(5)->get();
            $data['carrosRecentes'] = CarroModel::orderByDesc('id')->limit(8)->get();

            return $data;
        });

        return view('dashboard', [
            'totalUsuarios' => $data['totalUsuarios'],
            'totalCarros' => $data['totalCarros'],
            'totalModelos' => $data['totalModelos'],
            'totalFabricantes' => $data['fabricantes'],
            'carrosRecentes' => $data['carrosRecentes'],
        ]);
    }

    public function conta_marca(Request $request)
    {
        return view('frota', [
            'qtd_masserati' => CarroModel::where('fabricante', 'maserati')->count(),
        ]);
    }

    public function deleta_carro($id)
    {
        $carro = CarroModel::find($id);

        return view('deleta_carro')->with('carro', $carro);
    }

    public function deletar_carro(Request $request)
    {
        $request->validate([
            'id_carro' => 'required',
        ]);

        try {
            $carro = CarroModel::findOrFail($request->id_carro);
            $carro->delete();
            Cache::forget('dashboard');

            return response()->json([
                'erro' => 'n',
                'msg' => 'carro deletado',
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'erro' => 's',
                'msg' => 'erro ao deletar carro',
            ], 500);
        }
    }

    public function vem_carros(Request $request)
    {
        try {
            $carros = CarroModel::where('fabricante', $request->fabricante)->get();

            return response()->json([
                'erro' => 'n',
                'data' => $carros,
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'erro' => 's',
                'msg' => 'erro ao buscar carros',
            ], 500);
        }
    }

    public function alterar_carro(Request $request)
    {
        $request->validate([
            'modelo' => 'required',
            'ano' => 'required',
            'cor' => 'required',
            'placa' => 'required',
            'dono' => 'required',
            'valor' => 'required',
            'potencia' => 'required',
            'fabricante' => 'required',
            'tipo_gasolina' => 'required',
            'sobre' => 'required',
            'img' => 'nullable',
            'id_carro' => 'required',
        ]);

        try {
            $carro = CarroModel::findOrFail($request->id_carro);
            $carro->modelo = $request->modelo;
            $carro->ano = $request->ano;
            $carro->cor = $request->cor;
            $carro->placa = $request->placa;
            $carro->dono = $request->dono;
            $carro->valor = $request->valor;
            $carro->potencia = $request->potencia;
            $carro->fabricante = $request->fabricante;
            $carro->tipo_gasolina = $request->tipo_gasolina;
            $carro->sobre = $request->sobre;
            $carro->img = $request->img;
            $carro->save();
            Cache::forget('dashboard');

            return response()->json([
                'erro' => 'n',
                'carro' => $carro,
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'erro' => 's',
                'msg' => 'erro ao alterar carro',
            ], 500);
        }
    }
}
