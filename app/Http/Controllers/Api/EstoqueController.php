<?php

namespace App\Http\Controllers\Api;

use App\Models\Estoque;
use App\Http\Requests\Api\EstoqueRequest;
use App\Http\Resources\Api\EstoqueResource;

class EstoqueController extends OrionController
{
    protected $model = Estoque::class;
    protected $resource = EstoqueResource::class;
}