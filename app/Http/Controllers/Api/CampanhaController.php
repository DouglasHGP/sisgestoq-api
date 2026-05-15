<?php

namespace App\Http\Controllers\Api;

use App\Models\Campanha;
use App\Http\Requests\Api\CampanhaRequest;

class CampanhaController extends BaseController
{
    protected $model = Campanha::class;
    protected $request = CampanhaRequest::class;
}