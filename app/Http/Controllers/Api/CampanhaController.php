<?php

namespace App\Http\Controllers\Api;

use App\Models\Campanha;
use App\Http\Requests\Api\CampanhaRequest;
use App\Http\Resources\Api\CampanhaResource;

class CampanhaController extends OrionController
{
    protected $model = Campanha::class;
    protected $request = CampanhaRequest::class;
    protected $resource = CampanhaResource::class;
}