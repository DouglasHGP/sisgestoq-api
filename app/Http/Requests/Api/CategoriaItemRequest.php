<?php

namespace App\Http\Requests\Api;

use Illuminate\Validation\Rule;
use Orion\Http\Requests\Request;

class CategoriaItemRequest extends Request
{
    public function commonRules(): array
    {

        $categoriaItemId = $this->route('categoria_item')?->id;

        return [
            'organizacao_id' => [
                'required',
                'exists:organizacoes,id',
            ],

            'nome' => [
                'required',
                'string',
                'max:255',

                Rule::unique('categoria_itens')
                    ->where(function ($query) {
                        return $query->where(
                            'organizacao_id',
                            $this->organizacao_id
                        );
                    })
                    ->ignore($categoriaItemId),
            ],

            'ativo' => [
                'sometimes',
                'boolean',
            ],
        ];
    }
}
