<?php

namespace App\Http\Controllers\Api;

use App\Models\Campanha;
use App\Http\Requests\Api\CampanhaRequest;
use App\Http\Resources\Api\CampanhaResource;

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
