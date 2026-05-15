<?php

namespace App\Http\Controllers\Api;

use App\Models\Item;
use App\Http\Requests\Api\ItemRequest;

class ItemController extends OrionController
{
    protected $model = Item::class;
    protected $request = ItemRequest::class;

    public function resolveModelRouteBinding($keyName = null): string
{
    return 'item';
}
}