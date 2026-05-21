<?php

namespace App\Http\Requests\Api;

use Orion\Http\Requests\Request;

class ItemRequest extends Request
{
    public function commonRules(): array
    {
        return [
            'nome' => 'required|string|max:100',
            'categoria_item_id' => 'required|integer|exists:categoria_itens,id',
            'unidade_medida' => 'required|string|max:10',
            'perecivel' => 'required|boolean',
            'estoque_minimo' => 'required|numeric|min:0',
            'ativo' => 'sometimes|boolean',
        ];
    }
}
