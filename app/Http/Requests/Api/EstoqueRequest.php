<?php

namespace App\Http\Requests\Api;

use Orion\Http\Requests\Request;

class EstoqueRequest extends Request
{
    public function commonRules(): array
    {
        return [
            'item_id' => 'required|exists:itens,id',
            'quantidade_atual' => 'required|numeric|min:0',
            'estoque_minimo' => 'nullable|numeric|min:0',
        ];
    }
}
