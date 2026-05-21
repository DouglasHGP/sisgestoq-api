<?php

namespace App\Http\Controllers\Api;

use App\Models\Entrega;
use App\Http\Requests\Api\EntregaRequest;
use App\Http\Resources\Api\EntregaResource;
use Orion\Http\Controllers\Controller as OrionController;

class EntregaController extends OrionController
{
    /**
     * Fully-qualified model class name
     */
    protected $model = Entrega::class;

    /**
     * Resource class
     */
    protected $resource = EntregaResource::class;

    /**
     * Request class
     */
    protected $request = EntregaRequest::class;

    /**
     * Relations to eager load by default
     */
    protected $with = [
        'organizacao',
        'beneficiario',
        'operador',
        'itens',
    ];

    /**
     * Relations allowed in ?include=
     */
    public function includes(): array
    {
        return [
            'beneficiario',
            'operador',
            'itens',
            'itens.estoque',
            'itens.estoque.item',
        ];
    }


    /**
     * Searchable fields
     */
    public function searchableBy(): array
    {
        return [
            'status',
            'observacoes',
            'beneficiario.nome', // Facilita a busca global digitando o nome do beneficiário
        ];
    }

    /**
     * Filterable fields
     */
    public function filterableBy(): array
    {
        return [
            'organizacao_id',
            'beneficiario_id',
            'user_id',
            'has_comprovacao',
            'status', // vai ser retirado, pois has_comprovacao já faz isso
            'data_entrega',
        ];
    }

    /**
     * Sortable fields
     */
    public function sortableBy(): array
    {
        return [
            'id',
            'data_entrega',
            'created_at',
        ];
    }
}
