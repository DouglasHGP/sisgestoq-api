<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Orion\Facades\Orion;
use App\Http\Controllers\Api\{
    CampanhaController,
    DoadorController,
    BeneficiarioController,
    ItemController,
    EstoqueController,
    DonativoController,
    EntregaController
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

    // O Orion::resource cria automaticamente todas as rotas CRUD (index, store, show, update, destroy)
    Route::group(['as' => 'api.'], function() {
        Orion::resource('campanhas', CampanhaController::class);
        Orion::resource('doadores', DoadorController::class);
        Orion::resource('beneficiarios', BeneficiarioController::class);
        Orion::resource('itens', ItemController::class);
        Orion::resource('estoque', EstoqueController::class);
        Orion::resource('donativos', DonativoController::class);
        Orion::resource('entregas', EntregaController::class);
    });

});