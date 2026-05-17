<?php

namespace App\Http\Controllers\Api;

use App\Models\Entrega;
use App\Http\Requests\Api\EntregaRequest;
use App\Http\Resources\Api\EntregaResource;

class EntregaController extends OrionController
{
    protected $model = Entrega::class;
    protected $resource = EntregaResource::class;
}