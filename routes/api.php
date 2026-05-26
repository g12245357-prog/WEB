<?php

use App\Http\Controllers\ClienteController;
use App\Http\Controllers\TestController;
use App\Http\Controllers\UsuarioController;
use App\Http\Middleware\auth_api;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/teste', [TestController::class, 'envia_teste']);
Route::get('/soma', [TestController::class, 'soma']);

Route::get('/enviar_codigo', [UsuarioController::class, 'enviar_codigo']);  
Route::post('/recuperar_senha/solicitar_codigo', [UsuarioController::class, 'solicitar_codigo_recuperacao']);
Route::post('/recuperar_senha/verificar_codigo', [UsuarioController::class, 'verificar_codigo_recuperacao']);
Route::post('/recuperar_senha/redefinir', [UsuarioController::class, 'redefinir_senha']);

Route::post('/cadastro_de_usuario', [UsuarioController::class, 'Cadastra_Usuario']);
Route::match(['get', 'post'], '/login_novo', [UsuarioController::class, 'login']);
Route::get('/testa_email/{id_usuario}', [UsuarioController::class, 'testa_email']);




Route::middleware(auth_api::class)->group(function () {
    Route::get('/busca_usuario', [UsuarioController::class, 'busca_usuario']);
    Route::get('/verperfil', [UsuarioController::class, 'perfil']);
    Route::put('/editar_usuario', [UsuarioController::class, 'editar_usuario']);
});

Route::post('/salva_carro', [TestController::class, 'salva_carro']);
Route::match(['post', 'put'], '/alterar_carro', [TestController::class, 'alterar_carro']);
Route::match(['post', 'delete'], '/deletar_carro', [TestController::class, 'deletar_carro']);
Route::get('/vem_carros', [TestController::class, 'vem_carros']);
Route::get('/todos_carros', [TestController::class, 'todos_carros']);

Route::post('/salva_cliente', [ClienteController::class, 'salva_cliente']);
Route::get('/exibe_cliente/{id}', [ClienteController::class, 'exibe_cliente']);
Route::get('/todos_clientes', [ClienteController::class, 'todos_clientes']);
Route::post('/renova_cache', [ClienteController::class, 'renova_cache']);
