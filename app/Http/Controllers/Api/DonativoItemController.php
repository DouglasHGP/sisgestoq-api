<?php

namespace App\Http\Controllers\Api;

use App\Models\DonativoItem;
use App\Http\Requests\Api\DonativoItemRequest;
use App\Http\Resources\Api\DonativoItemResource;

class DonativoItemController extends OrionController
{
    /**
     * Fully-qualified model class name
     */
    protected $model = DonativoItem::class;

    /**
     * Resource class
     */
    protected $resource = DonativoItemResource::class;

    /**
     * Request class
     */
    protected $request = DonativoItemRequest::class;

    /**
     * Relations to eager load by default
     */
    protected $with = [
        'donativo',
        'item',
    ];

    /**
     * Searchable fields
     */
    public function searchableBy(): array
    {
        return [
            'observacoes',
        ];
    }

    /**
     * Filterable fields
     */
    public function filterableBy(): array
    {
        return [
            'donativo_id',
            'item_id',
            'validade',
        ];
    }

    /**
     * Sortable fields
     */
    public function sortableBy(): array
    {
        return [
            'id',
            'validade',
            'quantidade',
            'created_at',
        ];
    }
}
