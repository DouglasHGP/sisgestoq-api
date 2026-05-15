<?php

namespace App\Http\Controllers\Api;

use App\Models\Entrega;
use App\Http\Requests\Api\EntregaRequest;

class EntregaController extends OrionController
{
    protected $model = Entrega::class;
    protected $request = EntregaRequest::class;

    public function includes(): array
    {
        return ['itens', 'beneficiario', 'operador', 'itens.item'];
    }
}