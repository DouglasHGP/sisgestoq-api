<?php

namespace App\Http\Controllers\Api;

use App\Models\CategoriaItem;
use App\Http\Requests\Api\CategoriaItemRequest;
use App\Http\Resources\Api\CategoriaItemResource;

class CategoriaItemController extends OrionController
{
    /**
     * Fully-qualified model class name
     */
    protected $model = CategoriaItem::class;

    /**
     * Resource class
     */
    protected $resource = CategoriaItemResource::class;

    /**
     * Request class
     */
    protected $request = CategoriaItemRequest::class;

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
            'categoria_item_id',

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
