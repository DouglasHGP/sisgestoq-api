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
    OrganizacaoController,
    UserController,
    OnboardingController
};
use App\Http\Controllers\Api\Public\PortalController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth:sanctum'])->get('/user', function (Request $request) {
    return $request->user()->load('organizacao');
});

/*
|--------------------------------------------------------------------------
| Rotas Públicas
|--------------------------------------------------------------------------
*/
Route::get('public/portal-dados', [PortalController::class, 'dadosIniciais']);
Route::post('/onboarding', [OnboardingController::class, 'store'])->withoutMiddleware([\Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful::class,]);
/*
|--------------------------------------------------------------------------
| Rotas Protegidas
|--------------------------------------------------------------------------
*/

Route::middleware(['auth:sanctum'])->group(function () {

    Route::get('dashboard', [DashboardController::class, 'index']);

    Route::get('donativos/pendentes', [CheckinDonativoController::class, 'pendentes']);

    Route::get('donativos/{id}/itens-prometidos', [CheckinDonativoController::class, 'itensPrometidos']);

    Route::post('donativos/{id}/checkin', [CheckinDonativoController::class, 'checkin']);

    Route::post('donativos/checkin-imediato', [CheckinDonativoController::class, 'checkinImediato']);

    Route::post('/entregas/processamento', [EntregaProcessamentoController::class, 'store']);

    Route::group(['as' => 'api.'], function () {

        Orion::resource('organizacoes', OrganizacaoController::class);

        Orion::resource('usuarios', UserController::class);

        Route::post('campanhas/{id}/clonar', [CampanhaController::class, 'clonar']);

        Orion::resource('campanhas', CampanhaController::class);

        Orion::resource('campanha-metas', CampanhaMetaController::class);

        Orion::resource('doadores', DoadorController::class);

        Orion::resource('beneficiarios', BeneficiarioController::class);

        Orion::resource('categoria-itens', CategoriaItemController::class);

        Orion::resource('itens', ItemController::class);

        Orion::resource('estoque', EstoqueController::class);

        Orion::resource('donativos', DonativoController::class);

        Orion::resource('entregas', EntregaController::class);
    });
});
