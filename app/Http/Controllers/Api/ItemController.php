<?php

namespace App\Http\Controllers\Api;

use App\Models\Item;
use App\Http\Requests\Api\ItemRequest;
use App\Http\Resources\Api\ItemResource;

class ItemController extends OrionController
{
    /**
     * Fully-qualified model class name
     */
    protected $model = Item::class;

    /**
     * Resource class
     */
    protected $resource = ItemResource::class;

    /**
     * Request class
     */
    protected $request = ItemRequest::class;

    /**
     * Relations to eager load by default
     */
    protected $with = [
        'organizacao',
        'categoria',
        'estoque',
    ];

    /**
     * Relations allowed in ?include=
     */
    public function includes(): array
    {
        return [
            'categoria',
        ];
    }

    /**
     * Searchable fields
     */
    public function searchableBy(): array
    {
        return [
            'nome',
            'unidade_medida',
        ];
    }

    /**
     * Filterable fields
     */
    public function filterableBy(): array
    {
        return [
            'organizacao_id',
            'categoria_item_id',
            'perecivel',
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
