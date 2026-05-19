<?php

namespace App\Http\Controllers\Api;

use App\Models\MovimentacaoEstoque;
use App\Http\Requests\Api\MovimentacaoEstoqueRequest;
use App\Http\Resources\Api\MovimentacaoEstoqueResource;

class MovimentacaoEstoqueController extends OrionController
{
    /**
     * Fully-qualified model class name
     */
    protected $model = MovimentacaoEstoque::class;

    /**
     * Resource class
     */
    protected $resource = MovimentacaoEstoqueResource::class;

    /**
     * Request class
     */
    protected $request = MovimentacaoEstoqueRequest::class;

    /**
     * Relations to eager load by default
     */
    protected $with = [
        'organizacao',
        'estoque',
        'operador',
    ];

    /**
     * Searchable fields
     */
    public function searchableBy(): array
    {
        return [
            'tipo_movimento',
            'origem_tipo',
            'observacoes',
        ];
    }

    /**
     * Filterable fields
     */
    public function filterableBy(): array
    {
        return [
            'organizacao_id',
            'estoque_id',
            'usuario_id',
            'tipo_movimento',
            'origem_tipo',
            'origem_id',
            'data_movimentacao',
        ];
    }

    /**
     * Sortable fields
     */
    public function sortableBy(): array
    {
        return [
            'id',
            'quantidade',
            'data_movimentacao',
            'created_at',
        ];
    }
}
