<?php

namespace App\Http\Controllers\Api;

use App\Models\Donativo;
use App\Http\Requests\Api\DonativoRequest;
use App\Http\Resources\Api\DonativoResource;

class DonativoController extends OrionController
{
    /**
     * Fully-qualified model class name
     */
    protected $model = Donativo::class;

    /**
     * Resource class
     */
    protected $resource = DonativoResource::class;

    /**
     * Request class
     */
    protected $request = DonativoRequest::class;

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
            'doador_id',
            'campanha_id',
            'status',
            'organizacao_id',
            'data_promessa',
            'data_recebimento',
        ];
    }

    /**
     * Filterable fields
     */
    public function filterableBy(): array
    {
        return [
            'doador_id',
            'campanha_id',
            'status',
            'organizacao_id',
            'data_promessa',
            'data_recebimento',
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
