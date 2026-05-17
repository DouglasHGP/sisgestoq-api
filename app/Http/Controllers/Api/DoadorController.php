<?php

namespace App\Http\Controllers\Api;

use App\Models\Doador;
use App\Http\Requests\Api\DoadorRequest;
use App\Http\Resources\Api\DoadorResource;

class DoadorController extends OrionController
{
    protected $model = Doador::class;
    protected $resource = DoadorResource::class;
}
