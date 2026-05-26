<?php

namespace App\Http\Requests\Api;

use Orion\Http\Requests\Request as OrionRequest;

class CampanhaMetaRequest extends OrionRequest
{
    public function commonRules(): array
    {
        return [
            'campanha_id'         => 'required|exists:campanhas,id',

            // O item é obrigatório se a categoria não for enviada
            'item_id'             => 'required_without:categoria_item_id|nullable|exists:itens,id',

            // A categoria é obrigatória se o item não for enviado
            'categoria_item_id'        => 'required_without:item_id|nullable|exists:categoria_itens,id',

            'quantidade_objetivo' => 'required|numeric|min:0.01',
        ];
    }
}
