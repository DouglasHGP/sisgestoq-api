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
    ];

    /**
     * Searchable fields
     */
    public function searchableBy(): array
    {
        return [
            'titulo',
            'descricao',
            'status', //confirmar se não é ativo
        ];
    }

    /**
     * Filterable fields
     */
    public function filterableBy(): array
    {
        return [
            'organizacao_id',
            'status',
        ];
    }

    /**
     * Sortable fields
     */
    public function sortableBy(): array
    {
        return [
            'id',
            'titulo',
            'data_inicio',
            'data_fim',
            'created_at',
        ];
    }
}
