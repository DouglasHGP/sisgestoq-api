<?php

namespace App\Http\Controllers\Api;

use App\Models\Item;
use App\Http\Requests\Api\ItemRequest;
use App\Http\Resources\Api\ItemResource;

class ItemController extends OrionController
{
    protected $model = Item::class;
    protected $request = ItemResource::class;

    public function resolveModelRouteBinding($keyName = null): string
{
    return 'item';
}
}