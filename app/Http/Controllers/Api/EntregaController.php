<?php

namespace App\Http\Controllers\Api;

use App\Models\Entrega;
use App\Http\Requests\Api\EntregaRequest;
use App\Http\Resources\Api\EntregaResource;

class EntregaController extends OrionController
{
    protected $model = Entrega::class;
    protected $request = EntregaResource::class;

    public function includes(): array
    {
        return ['itens', 'beneficiario', 'operador', 'itens.item'];
    }
}