<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Orion\Facades\Orion;
use App\Http\Controllers\Api\{
    CampanhaController,
    DoadorController,
    BeneficiarioController,
    CampanhaMetaController,
    CategoriaItemController,
    ItemController,
    EstoqueController,
    DonativoController,
    CheckinDonativoController,
    DashboardController,
    EntregaController,
    EntregaProcessamentoController,
    UserController
};

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Rota padrão do Breeze para retornar o usuário logado
Route::middleware(['auth:sanctum'])->get('/user', function (Request $request) {
    return $request->user();
});

// Grupo de rotas protegidas para o sistema de gestão
Route::middleware(['auth:sanctum'])->group(function () {
    // Rotas do fluxo transacional de Check-in
    Route::get('donativos/pendentes', [CheckinDonativoController::class, 'pendentes']);
    Route::get('donativos/{id}/itens-prometidos', [CheckinDonativoController::class, 'itensPrometidos']);
    Route::post('donativos/{id}/checkin', [CheckinDonativoController::class, 'checkin']);
    Route::post('donativos/checkin-imediato', [CheckinDonativoController::class, 'checkinImediato']);
    Route::post('/entregas/processamento', [EntregaProcessamentoController::class, 'store']);
    Route::get('dashboard', [DashboardController::class, 'index']);

    // O Orion::resource cria automaticamente todas as rotas CRUD (index, store, show, update, destroy)
    Route::group(['as' => 'api.'], function () {
        Orion::resource('campanhas', CampanhaController::class);
        Orion::resource('campanha-metas', CampanhaMetaController::class);
        Orion::resource('doadores', DoadorController::class);
        Orion::resource('beneficiarios', BeneficiarioController::class);
        Orion::resource('categoria-itens', CategoriaItemController::class);
        Orion::resource('itens', ItemController::class);
        Orion::resource('estoque', EstoqueController::class);
        Orion::resource('donativos', DonativoController::class);
        Orion::resource('entregas', EntregaController::class);
        Orion::resource('usuarios', UserController::class);
    });
});
