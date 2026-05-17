<?php

namespace App\Http\Controllers\Api;

use App\Models\LogAuditoria;
use App\Http\Requests\Api\LogAuditoriaRequest;
use App\Http\Resources\Api\LogAuditoriaResource;

class LogAuditoriaController extends OrionController
{
    /**
     * Fully-qualified model class name
     */
    protected $model = LogAuditoria::class;

    /**
     * Resource class
     */
    protected $resource = LogAuditoriaResource::class;

    /**
     * Request class
     */
    protected $request = LogAuditoriaRequest::class;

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
            'user_id',
            'acao',
            'entidade_tipo',
            'entidade_id',
            'user_agent',
            'data_evento',
        ];
    }

    /**
     * Filterable fields
     */
    public function filterableBy(): array
    {
        return [
            'organizacao_id',
            'user_id',
            'acao',
            'entidade_tipo',
            'entidade_id',
            'user_agent',
            'data_evento',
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
