<?php

namespace App\Http\Controllers\Api;

use App\Models\Estoque;
use App\Http\Requests\Api\EstoqueRequest;

class EstoqueController extends OrionController
{
    protected $model = Estoque::class;
    protected $request = EstoqueRequest::class;
}