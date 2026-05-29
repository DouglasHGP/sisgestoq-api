<?php

namespace App\Console\Commands;

use App\Models\Organizacao;
use App\Services\OrganizacaoBootstrapService;
use Illuminate\Console\Command;

class BootstrapOrganizacao extends Command
{
    /**
     * php artisan organizacao:bootstrap
     * php artisan organizacao:bootstrap 1
     */
    protected $signature = 'organizacao:bootstrap {organizacaoId?}';

    protected $description = 'Inicializa dados padrão de organizações';

    public function handle(): int
    {
        $organizacaoId = $this->argument('organizacaoId');

        $service = app(OrganizacaoBootstrapService::class);

        if ($organizacaoId) {

            $organizacao = Organizacao::find($organizacaoId);

            if (!$organizacao) {
                $this->error('Organização não encontrada.');
                return self::FAILURE;
            }

            $service->inicializar($organizacao);

            $this->info("Bootstrap executado para organização #{$organizacao->id}");

            return self::SUCCESS;
        }

        $organizacoes = Organizacao::all();

        foreach ($organizacoes as $organizacao) {

            $service->inicializar($organizacao);

            $this->info("Bootstrap executado para organização #{$organizacao->id}");
        }

        $this->info('Bootstrap concluído.');

        return self::SUCCESS;
    }
}
