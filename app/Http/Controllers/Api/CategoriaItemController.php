<?php

namespace App\Http\Controllers\Api;

use App\Models\CategoriaItem;
use App\Http\Requests\Api\CategoriaItemRequest;
use App\Http\Resources\Api\CategoriaItemResource;

class CategoriaItemController extends OrionController
{
    protected $model = CategoriaItem::class;
    protected $resource = CategoriaItemResource::class;
}
