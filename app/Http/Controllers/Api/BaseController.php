<?php

namespace App\Http\Controllers\Api;

// Importamos o Controller base do Laravel
use App\Http\Controllers\Controller;
// Importamos a base do Orion
use Orion\Http\Controllers\Controller as OrionController;
use Orion\Http\Requests\Request;
use Illuminate\Database\Eloquent\Builder;

/**
 * Este é o nosso BaseController customizado para a API.
 * Ele estende o OrionController para ganhar os CRUDs automáticos.
 */
abstract class BaseController extends OrionController
{
    /**
     * Aplicamos o Global Scope de Organização aqui também para garantir
     * que a API nunca vaze dados entre instituições.
     */
    protected function buildIndexFetchQuery(Request $request, array $requestedRelations): Builder
    {
        $query = parent::buildIndexFetchQuery($request, $requestedRelations);

        if (auth()->check()) {
            return $query->where('organizacao_id', auth()->user()->organizacao_id);
        }

        return $query;
    }
}
