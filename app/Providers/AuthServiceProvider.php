<?php

namespace App\Providers;

use App\Models\Beneficiario;
use App\Models\Campanha;
use App\Models\CategoriaItem;
use App\Models\Doador;
use App\Models\Donativo;
use App\Models\DonativoItem;
use App\Models\Entrega;
use App\Models\EntregaItem;
use App\Models\Estoque;
use App\Models\Item;
use App\Models\LogAuditoria;
use App\Models\MovimentacaoEstoque;
use App\Models\Organizacao;
use App\Models\User;
use App\Policies\BeneficiarioPolicy;
use App\Policies\CampanhaPolicy;
use App\Policies\CategoriaItemPolicy;
use App\Policies\DoadorPolicy;
use App\Policies\DonativoItemPolicy;
use App\Policies\DonativoPolicy;
use App\Policies\EntregaItemPolicy;
use App\Policies\EntregaPolicy;
use App\Policies\EstoquePolicy;
use App\Policies\ItemPolicy;
use App\Policies\LogAuditoriaPolicy;
use App\Policies\MovimentacaoEstoquePolicy;
use App\Policies\OrganizacaoPolicy;
use App\Policies\UserPolicy;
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
        Beneficiario::class => BeneficiarioPolicy::class,
        Campanha::class => CampanhaPolicy::class,
        CategoriaItem::class => CategoriaItemPolicy::class,
        Doador::class => DoadorPolicy::class,
        DonativoItem::class => DonativoItemPolicy::class,
        Donativo::class => DonativoPolicy::class,
        EntregaItem::class => EntregaItemPolicy::class,
        Entrega::class => EntregaPolicy::class,
        Estoque::class => EstoquePolicy::class,
        Item::class => ItemPolicy::class,
        LogAuditoria::class => LogAuditoriaPolicy::class,
        MovimentacaoEstoque::class => MovimentacaoEstoquePolicy::class,
        Organizacao::class => OrganizacaoPolicy::class,
        User::class => UserPolicy::class,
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
