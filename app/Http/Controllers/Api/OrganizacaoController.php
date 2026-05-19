<?php

namespace App\Http\Controllers\Api;

use App\Models\Organizacao;
use App\Http\Requests\Api\OrganizacaoRequest;
use App\Http\Resources\Api\OrganizacaoResource;

class OrganizacaoController extends OrionController
{
    /**
     * Fully-qualified model class name
     */
    protected $model = Organizacao::class;

    /**
     * Resource class
     */
    protected $resource = OrganizacaoResource::class;

    /**
     * Request class
     */
    protected $request = OrganizacaoRequest::class;

    /**
     * Relations to eager load by default
     */
    protected $with = [
        'usuarios',
    ];

    /**
     * Searchable fields
     */
    public function searchableBy(): array
    {
        return [
            'nome',
            'documento',
        ];
    }

    /**
     * Filterable fields
     */
    public function filterableBy(): array
    {
        return [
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
            'created_at',
        ];
    }
}
