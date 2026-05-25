<?php

namespace App\Http\Controllers\Api;

use App\Models\Estoque;
use App\Http\Requests\Api\EstoqueRequest;
use App\Http\Resources\Api\EstoqueResource;

class EstoqueController extends OrionController
{
    /**
     * Fully-qualified model class name
     */
    protected $model = Estoque::class;

    /**
     * Resource class
     */
    protected $resource = EstoqueResource::class;

    /**
     * Request class
     */
    protected $request = EstoqueRequest::class;

    /**
     * Relations to eager load by default
     */
    protected $with = [
        'organizacao',
        'item',
        'movimentacoes',
    ];

    /**
     * Relations allowed in ?include=
     */
    public function includes(): array
    {
        return [
            'item',
            'movimentacoes',
        ];
    }

    /**
     * Searchable fields
     */
    public function searchableBy(): array
    {
        return ['item.nome'];
    }

    /**
     * Filterable fields
     */
    public function filterableBy(): array
    {
        return [
            'organizacao_id',
            'item_id',
        ];
    }

    /**
     * Sortable fields
     */
    public function sortableBy(): array
    {
        return [
            'id',
            'quantidade_atual',
            'estoque_minimo',
            'created_at',
        ];
    }
}
