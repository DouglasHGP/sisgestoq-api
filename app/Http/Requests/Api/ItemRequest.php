<?php

namespace App\Http\Requests\Api;

use Orion\Http\Requests\Request;

class ItemRequest extends Request
{
    public function commonRules(): array
    {
        return [
            'nome' => 'required|string|max:100',
            'categoria' => 'required|string',
            'unidade_medida' => 'required|string|max:10',
        ];
    }
}
