<?php

namespace App\Http\Controllers\Api;

use App\Models\EntregaItem;
use App\Http\Requests\Api\EntregaItemRequest;
use App\Http\Resources\Api\EntregaItemResource;

class EntregaItemController extends OrionController
{
    /**
     * Fully-qualified model class name
     */
    protected $model = EntregaItem::class;

    /**
     * Resource class
     */
    protected $resource = EntregaItemResource::class;

    /**
     * Request class
     */
    protected $request = EntregaItemRequest::class;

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
            'entrega_id',
            'estoque_id',
        ];
    }

    /**
     * Filterable fields
     */
    public function filterableBy(): array
    {
        return [
            'entrega_id',
            'estoque_id',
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
