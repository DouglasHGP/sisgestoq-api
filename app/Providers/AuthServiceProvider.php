<?php

namespace App\Providers;

use App\Models\Beneficiario;
use App\Models\Campanha;
use App\Models\Doador;
use App\Models\Donativo;
use App\Models\Entrega;
use App\Models\Estoque;
use App\Models\Item;
use App\Policies\BeneficiarioPolicy;
use App\Policies\CampanhaPolicy;
use App\Policies\DoadorPolicy;
use App\Policies\DonativoPolicy;
use App\Policies\EntregaPolicy;
use App\Policies\EstoquePolicy;
use App\Policies\ItemPolicy;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        Campanha::class => CampanhaPolicy::class,
        Beneficiario::class => BeneficiarioPolicy::class,
        Doador::class => DoadorPolicy::class,
        Donativo::class => DonativoPolicy::class,
        Entrega::class => EntregaPolicy::class,
        Estoque::class => EstoquePolicy::class,
        Item::class => ItemPolicy::class
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();

        ResetPassword::createUrlUsing(function (object $notifiable, string $token) {
            return config('app.frontend_url')."/password-reset/$token?email={$notifiable->getEmailForPasswordReset()}";
        });

        //
    }
}
