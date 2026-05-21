<?php

namespace App\Http\Controllers\Api;

use App\Models\Beneficiario;
use App\Http\Requests\Api\BeneficiarioRequest;
use App\Http\Resources\Api\BeneficiarioResource;

class BeneficiarioController extends OrionController
{
    /**
     * Fully-qualified model class name
     */
    protected $model = Beneficiario::class;

    /**
     * Resource class
     */
    protected $resource = BeneficiarioResource::class;

    /**
     * Request class
     */
    protected $request = BeneficiarioRequest::class;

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
            'created_at',
        ];
    }
}
