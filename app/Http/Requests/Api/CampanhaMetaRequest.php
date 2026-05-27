<?php

namespace App\Http\Requests\Api;

use Orion\Http\Requests\Request as OrionRequest;

class CampanhaMetaRequest extends OrionRequest
{
    public function commonRules(): array
    {
        return [
            'campanha_id'         => 'required|exists:campanhas,id',
            'item_id'             => 'required_without:categoria_item_id|nullable|exists:itens,id',
            'categoria_item_id'        => 'required_without:item_id|nullable|exists:categoria_itens,id',
            'quantidade_objetivo' => 'required|numeric|min:0.01',
        ];
    }

        public function messages(): array
        {
            return [
                'item_id.required_without' => 'O campo item_id é obrigatório quando categoria_item_id não for fornecido.',
                'categoria_item_id.required_without' => 'O campo categoria_item_id é obrigatório quando item_id não for fornecido.',
                'quantidade_objetivo.numeric' => 'O campo quantidade obrigatório, deve ser numérico maior que zero.',
            ];
        }
}
