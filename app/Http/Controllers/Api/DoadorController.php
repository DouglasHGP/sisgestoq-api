<?php

namespace App\Http\Controllers\Api;

use App\Models\Doador;
use App\Http\Requests\Api\DoadorRequest;

class DoadorController extends BaseController
{
    protected $model = Doador::class;
    protected $request = DoadorRequest::class;
}