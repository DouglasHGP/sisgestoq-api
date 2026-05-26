<?php

namespace App\Http\Controllers\Api;

use App\Models\Campanha;
use App\Http\Requests\Api\CampanhaRequest;
use App\Http\Resources\Api\CampanhaResource;
use Illuminate\Database\Eloquent\Builder; // 🌟 IMPORTANTE: Adicionado para a IDE reconhecer o Builder
use Orion\Http\Requests\Request; // 🌟 IMPORTANTE: Adicionado para o type-hint do Request do Orion bater certinho

class CampanhaController extends OrionController
{
    /**
     * Fully-qualified model class name
     */
    protected $model = Campanha::class;

    /**
     * Resource class
     */
    protected $resource = CampanhaResource::class;

    /**
     * Request class
     */
    protected $request = CampanhaRequest::class;

    /**
     * Relations to eager load by default
     */
    protected $with = [
        'organizacao',
        'metas',
    ];

    /**
     * Relations allowed in ?include=
     */
    public function includes(): array
    {
        return [
            'metas',
        ];
    }

    /**
     * Modifica a query de listagem padrão (Index)
     */
    protected function runIndexFetchQuery(Request $request, Builder $query, int $paginationLimit): \Illuminate\Contracts\Pagination\LengthAwarePaginator
    {
        $query->withSum('metas as total_objetivo', 'quantidade_objetivo')
            ->withSum('metas as total_atingido', 'quantidade_atingida');

        return parent::runIndexFetchQuery($request, $query, $paginationLimit);
    }

    /**
     * Garante o mesmo comportamento na busca textual do search do Orion
     */
    protected function runSearchFetchQuery(Request $request, Builder $query, int $paginationLimit): \Illuminate\Contracts\Pagination\LengthAwarePaginator
    {
        $query->withSum('metas as total_objetivo', 'quantidade_objetivo')
            ->withSum('metas as total_atingido', 'quantidade_atingida');

        return parent::runSearchFetchQuery($request, $query, $paginationLimit);
    }

    /**
     * Searchable fields
     */
    public function searchableBy(): array
    {
        return [
            'nome',
            'descricao',
            'ativo',
        ];
    }

    /**
     * Filterable fields
     */
    public function filterableBy(): array
    {
        return [
            'organizacao_id',
            'ativo',
        ];
    }

    /**
     * Sortable fields
     */
    public function sortableBy(): array
    {
        return [
            'id',
            'nome',
            'data_inicio',
            'data_fim',
            'created_at',
        ];
    }
}
