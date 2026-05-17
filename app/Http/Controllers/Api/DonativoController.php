<?php

namespace App\Http\Controllers\Api;

use App\Models\Donativo;
use App\Http\Requests\Api\DonativoRequest;
use App\Http\Resources\Api\DonativoResource;

class DonativoController extends OrionController
{
    protected $model = Donativo::class;
    protected $resource = DonativoResource::class;
}