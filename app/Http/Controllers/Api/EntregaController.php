<?php

namespace App\Http\Controllers\Api;

use App\Models\Entrega;
use App\Http\Requests\Api\EntregaRequest;
use App\Http\Resources\Api\EntregaResource;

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
    ];

    /**
     * Searchable fields
     */
    public function searchableBy(): array
    {
        return [
            'organizacao_id',
            'beneficiario_id',
            'user_id',
            'data_entrega',
            'possui_comprovacao',
            'status',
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
            'data_entrega',
            'possui_comprovacao',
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
            'created_at',
        ];
    }
}
