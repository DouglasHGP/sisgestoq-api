<?php

namespace App\Http\Controllers\Api;

use App\Models\Item;
use App\Http\Requests\Api\ItemRequest;
use App\Http\Resources\Api\ItemResource;

class ItemController extends OrionController
{
    protected $model = Item::class;
    protected $resource = ItemResource::class;
}