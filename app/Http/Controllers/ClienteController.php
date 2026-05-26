<?php

namespace App\Http\Controllers;


use App\Jobs\RenovaCache;
use App\Models\ClienteModel;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    public function salva_cliente(Request $request): JsonResponse
    {

        $request->validate([
            'nome' => 'required',
            'data_de_nascimento' => 'required',
            'cpf' => 'required',
            'numero' => 'required',
            'email' => 'required',
        ]);

        try {
            $cliente = new ClienteModel();
            $cliente->nome = $request->nome;
            $cliente->cpf = $request->cpf;
            $cliente->numero = $request->numero;
            $cliente->email = $request->email;
            $cliente->data_de_nascimento = $request->data_de_nascimento;
            $cliente->save();

            RenovaCache::dispatch();

            $data = [
                'erro' => 'n',
                'cliente' => $cliente,
            ];

            return response()->json($data, 200);
        } catch (\Throwable $th) {
            return response()->json([
                'erro' => 's',
                'msg' => 'erro ao salvar cliente',
            ], 500);
        }
    }

    public function exibe_cliente($id): JsonResponse
    {
        $cliente = ClienteModel::find($id);

        $data = [
            'erro' => 'n',
            'cliente' => $cliente,
        ];

        return response()->json($data, 200);
    }

    public function todos_clientes(): JsonResponse
    {
        $cliente = ClienteModel::get()->all();

        $data = [
            'erro' => 'n',
            'cliente' => $cliente,
        ];

        return response()->json($data, 200);
    }

    public function renova_cache(): JsonResponse
    {
        RenovaCache::dispatch();

        return response()->json([
            'erro' => 'n',
            'msg' => 'job RenovaCache enviada para a fila database',
        ], 200);
    }

    public function home($id)
    {
        $cliente = ClienteModel::find($id);

        return view('home')->with('home', $cliente);
    }
}
