<?php

use App\Http\Controllers\AppAssociado\AssistenciasController;
use App\Http\Controllers\AppAssociado\AuthController;
use App\Http\Controllers\AppAssociado\BoletosController;
use App\Http\Controllers\AppAssociado\ChamadosController;
use App\Http\Controllers\AppAssociado\EventosController;
use App\Http\Controllers\AppAssociado\GestaoController;
use App\Http\Controllers\AppAssociado\IndicacoesController;
use App\Http\Controllers\AppAssociado\PerfilController;
use Illuminate\Support\Facades\Route;

/*
| App do Associado — prefixo /api/app
| Incluído por routes/api.php.
*/
Route::prefix('app')->group(function () {
    Route::post('login', [AuthController::class, 'login'])->middleware('throttle:10,1');

    Route::middleware('auth.associado:troca-senha')->group(function () {
        Route::post('senha', [AuthController::class, 'trocarSenha']);
        Route::post('logout', [AuthController::class, 'logout']);
    });

    Route::middleware('auth.associado')->group(function () {
        Route::get('me', [PerfilController::class, 'me']);
        Route::get('veiculos/{placa}', [PerfilController::class, 'veiculo']);

        Route::get('boletos', [BoletosController::class, 'index']);
        Route::get('boletos/{nossoNumero}', [BoletosController::class, 'show']);

        Route::get('eventos', [EventosController::class, 'index']);
        Route::post('eventos', [EventosController::class, 'store']);
        Route::get('eventos/{protocolo}', [EventosController::class, 'show']);
        Route::post('eventos/{protocolo}/mensagens', [EventosController::class, 'mensagem']);
        Route::post('eventos/{protocolo}/retirada', [EventosController::class, 'confirmarRetirada']);
        Route::post('eventos/{protocolo}/avaliacao', [EventosController::class, 'avaliar']);

        Route::get('assistencias', [AssistenciasController::class, 'index']);
        Route::post('assistencias', [AssistenciasController::class, 'store']);
        Route::get('assistencias/{protocolo}', [AssistenciasController::class, 'show']);
        Route::post('assistencias/{protocolo}/cancelar', [AssistenciasController::class, 'cancelar']);
        Route::post('assistencias/{protocolo}/avaliacao', [AssistenciasController::class, 'avaliar']);

        Route::get('chamados', [ChamadosController::class, 'index']);
        Route::post('chamados', [ChamadosController::class, 'store']);

        Route::post('indicacoes', [IndicacoesController::class, 'store']);
    });
});

/*
| Gestão (equipe Realvale, login do painel) — prefixo /api/app-gestao
*/
Route::prefix('app-gestao')->middleware('auth:api')->group(function () {
    Route::get('eventos', [GestaoController::class, 'eventos']);
    Route::patch('eventos/{protocolo}', [GestaoController::class, 'atualizarEvento']);
    Route::post('eventos/{protocolo}/mensagens', [GestaoController::class, 'responderEvento']);
    Route::patch('assistencias/{protocolo}', [GestaoController::class, 'atualizarAssistencia']);
});
