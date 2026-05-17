<?php

namespace App\Http\Controllers\Api;

use App\Models\Doador;
use App\Http\Requests\Api\DoadorRequest;
use App\Http\Resources\Api\DoadorResource;

class DoadorController extends OrionController
{
    /**
     * Fully-qualified model class name
     */
    protected $model = Doador::class;

    /**
     * Resource class
     */
    protected $resource = DoadorResource::class;

    /**
     * Request class
     */
    protected $request = DoadorRequest::class;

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
            'nome',
            'documento',
            'email',
            'telefone',
        ];
    }

    /**
     * Filterable fields
     */
    public function filterableBy(): array
    {
        return [
            'organizacao_id',
            'tipo',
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
            'created_at',
        ];
    }
}
