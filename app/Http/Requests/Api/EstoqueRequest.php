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
        ];
    }

    public function messages() {
        return [
            'item_id.required' => 'O item é obrigatório.',
            'item_id.exists' => 'O item informado nao foi encontrado.',
            'quantidade_atual.required' => 'A quantidade atual é obrigatória.',
        ];
    }
}
