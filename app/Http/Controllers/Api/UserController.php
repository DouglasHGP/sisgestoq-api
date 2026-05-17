<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use App\Http\Requests\Api\UserRequest;
use App\Http\Resources\Api\UserResource;

class UserController extends OrionController
{
    /**
     * Fully-qualified model class name
     */
    protected $model = User::class;

    /**
     * Resource class
     */
    protected $resource = UserResource::class;

    /**
     * Request class
     */
    protected $request = UserRequest::class;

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
