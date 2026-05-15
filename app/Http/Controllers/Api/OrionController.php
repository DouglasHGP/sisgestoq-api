<?php

namespace App\Http\Controllers\Api;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Orion\Http\Controllers\Controller;

abstract class OrionController extends Controller
{
    protected function buildIndexFetchQuery(
        Request $request,
        array $requestedRelations
    ): Builder {
        $query = parent::buildIndexFetchQuery(
            $request,
            $requestedRelations
        );

        if (method_exists($query->getModel(), 'scopeDaOrganizacao')) {
            $query->daOrganizacao();
        }

        return $query;
    }
}
