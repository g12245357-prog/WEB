<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;
use App\Models\ToukeUser;
use App\Models\CodigoEmail;
use Carbon\Carbon;
use App\Jobs\EnviarEmail;
use App\Jobs\AutenticaJob;
use App\Mail\RecuperarSenhaCodigoMail;
use Illuminate\Support\Facades\Mail;

class UsuarioController extends Controller
{


   public function testa_email($id_usuario)
    {
        $usuario = Usuario::find($id_usuario);

        if (!$usuario) {
            return response()->json([
                'erro' => 's',
                'message' => 'Usuario nao encontrado',
            ], 404);
        }

        EnviarEmail::dispatch($usuario);
    
        $data =
        [
            'erro' => 'n',
            'message' => 'Email de boas vindas enviado para ' . $usuario->email,
            'usuario'=> $usuario

        ];      
      return response()->json($data);



    }


    public function perfil()
    {
        return view('perfil');
    }

       public function editar_perfil()
    {
        return view('editar');
    }

    // Esta função é para a API (retorna JSON)
    public function busca_usuario(Request $request)
    {
        // O middleware já anexou o usuário no $request
        // Por causa do middleware auth_api, temos $request->usuario
        
        if($request->usuario) {
            return response()->json([
                "erro" => "n",
                "usuario" => [
                    'id' => $request->usuario->id,
                    'nome' => $request->usuario->nome,
                    'email' => $request->usuario->email,
                    'telefone' => $request->usuario->telefone,
                    'nascimento' => $request->usuario->nascimento,
                    'genero' => $request->usuario->genero,
                    'created_at' => $request->usuario->created_at
                ]
            ], 200);
        } else {
            return response()->json([
                "erro" => "s",
                "msg" => "Usuário não encontrado"
            ], 404);
        }
    }








    public function Cadastra_Usuario(Request $request){
        
        $request->validate([
            'nome'=>'required',
            'email'=>'required',
            'senha'=>'required',
            'telefone'=>'required', 
            'nascimento'=>'required',
            'genero'=>'required',
        ]);
        try {
            $usuario = new Usuario();
            $usuario->email = $request->email;
            $usuario->nome = $request->nome;
            $usuario->telefone = $request->telefone;
            $usuario-> nascimento = $request->nascimento;
            $usuario->genero = $request->genero;
           $usuario->senha = md5($request->senha);
           $usuario->save();

           $data =[
                'erro' => 'n',
                'data' => $usuario
           ];
           return response()->json($data, 200);

        } catch (\Throwable $th) {
             $data =[
                'erro' => 's',
                'data' => 'Erro ao Cadastrar Usuario'
           ];
           return response()->json($data, 200);
        }
        
    }




    public function login(request $request){
        $request->validate([
        'email' => 'required',
        'senha' => 'required',
        ]);

        $usuario = Usuario::where('email','=', $request->email)
        ->where('senha','=',md5($request->senha))->get()->first();
        
        if ($usuario) {
          

             if($usuario->dupla_autenticacao == '1') {
                AutenticaJob::dispatch($usuario);
                $data = [
                    'erro' => 'n',
                    'msg' => 'autenticacao_ativa',
                ];
                return response()->json($data, 200);
            }




            ToukeUser::where('user_id', $usuario->id)->delete();
            $token =new ToukeUser();
            $token->user_id = $usuario->id;
            $data = date(format:"y-m-d H:i:s");
            $token->token = md5($usuario->id . $usuario->email . $data);
            $agora = Carbon::now();
            $agora->addDays(7);
            $token->valido_ate = $agora;
            $token->save();

        $data = [
            'erro' => 'n',
            'msg' => 'Usuario Logado',
            'token' => $token->token
        ];
        return response()->json($data, 200);
        }else{
         $data = [
            'erro' => 's',
            'msg' => 'não achei o usuario',
            
        ];
        return response()->json($data, 200);
        }
    }


    public function enviar_codigo(Request $request){
       $request->validate([
        'email' => 'required',
        'codigo' => 'required',
       ]);

       $codigo = CodigoEmail::where('email', $request->email)
       ->where('codigo', $request->codigo)
       ->where('valido_ate', '>', Carbon::now())
       ->get()->first();
         if($codigo) {
            $usuario = Usuario::where('email', $request->email)->get()->first();
            ToukeUser::where('user_id', $usuario->id)->delete();
            $token = new ToukeUser();
            $token->user_id = $usuario->id;
            $data = date(format:"y-m-d H:i:s");
            $token->token = md5($usuario->id . $usuario->email . $data);
            $agora = Carbon::now();
            $agora->addDays(7);
            $token->valido_ate = $agora;
            $token->save();

            CodigoEmail::where('email', $request->email)->delete();

            return response()->json([
                'erro' => 'n',
                'msg' => 'Código correto, usuário autenticado',
                'token' => $token->token
            ], 200);
         } else {
            return response()->json([
                'erro' => 's',
                'msg' => 'Código inválido ou expirado'
            ], 400);

    }


    }

    public function solicitar_codigo_recuperacao(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $usuario = Usuario::where('email', $request->email)->first();

        if (!$usuario) {
            return response()->json([
                'erro' => 's',
                'msg' => 'E-mail nao encontrado',
            ], 404);
        }

        CodigoEmail::where('email', $request->email)->delete();

        $codigo = rand(100000, 999999);

        CodigoEmail::create([
            'codigo' => $codigo,
            'email' => $request->email,
            'valido_ate' => Carbon::now()->addMinutes(10),
        ]);

        Mail::to($request->email)->send(new RecuperarSenhaCodigoMail($codigo));

        return response()->json([
            'erro' => 'n',
            'msg' => 'Codigo enviado para o e-mail informado',
        ], 200);
    }

    public function verificar_codigo_recuperacao(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'codigo' => 'required',
        ]);

        $codigo = CodigoEmail::where('email', $request->email)
            ->where('codigo', $request->codigo)
            ->where('valido_ate', '>', Carbon::now())
            ->first();

        if (!$codigo) {
            return response()->json([
                'erro' => 's',
                'msg' => 'Codigo invalido ou expirado',
            ], 400);
        }

        return response()->json([
            'erro' => 'n',
            'msg' => 'Codigo confirmado',
        ], 200);
    }

    public function redefinir_senha(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'codigo' => 'required',
            'senha' => 'required|min:6|confirmed',
        ]);

        $codigo = CodigoEmail::where('email', $request->email)
            ->where('codigo', $request->codigo)
            ->where('valido_ate', '>', Carbon::now())
            ->first();

        if (!$codigo) {
            return response()->json([
                'erro' => 's',
                'msg' => 'Codigo invalido ou expirado',
            ], 400);
        }

        $usuario = Usuario::where('email', $request->email)->first();

        if (!$usuario) {
            return response()->json([
                'erro' => 's',
                'msg' => 'Usuario nao encontrado',
            ], 404);
        }

        $usuario->senha = md5($request->senha);
        $usuario->save();

        CodigoEmail::where('email', $request->email)->delete();
        ToukeUser::where('user_id', $usuario->id)->delete();

        return response()->json([
            'erro' => 'n',
            'msg' => 'Senha alterada com sucesso',
        ], 200);
    }

    





     public function editar_usuario(Request $request){
    
        {$request ->validate ([

        'nome' => 'required',
        'email' => 'required',
        'telefone' => 'required',
        'genero' => 'required',
        'nascimento' => 'required',
        

        ]);

        try {



            $usuario = $request->usuario;
            $usuario->nome = $request->nome;
            $usuario->email = $request->email;
            $usuario->telefone = $request->telefone;
            $usuario->genero = $request->genero;
            $usuario->nascimento = $request->nascimento;
            $usuario->save();


            $data = [
                "erro" => 'n',
                'carro' => $usuario,
            ];

            return response()->json($data,200);

        } catch (\Throwable $th) {
            //throw $th;
        };

    };
}};
