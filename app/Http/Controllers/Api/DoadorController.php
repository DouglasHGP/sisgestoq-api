<?php

namespace App\Http\Controllers\Api;

use App\Models\Doador;
use App\Http\Requests\Api\DoadorRequest;

class DoadorController extends OrionController
{
    protected $model = Doador::class;
    protected $request = DoadorRequest::class;

    public function resolveModelRouteBinding($keyName = null): string
    {
        return 'doador';
    }
}
