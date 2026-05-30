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

    public function messages()
    {
        return [
            'nome.required' => 'O nome do item é obrigatório.',
            'categoria_item_id.required' => 'A categoria do item é obrigatória.',
            'categoria_item_id.exists' => 'A categoria do item informada nao foi encontrada.',
            'unidade_medida.required' => 'A unidade de medida do item é obrigatória.',
            'perecivel.required' => 'O item é perecivel ou nao?',
            'estoque_minimo.required' => 'O estoque minimo do item é obrigatório.',
        ];
    }
}
