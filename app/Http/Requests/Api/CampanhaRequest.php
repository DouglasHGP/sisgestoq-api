<?php

namespace App\Http\Requests\Api;

use Orion\Http\Requests\Request;

class CampanhaRequest extends Request
{
    public function commonRules(): array
    {
        return [
            'nome' => 'required|string|max:200',
            'descricao' => 'nullable|string|max:500',
            'data_inicio' => 'required|date',
            'data_fim' => 'required|date|after_or_equal:data_inicio',
            'meta_objetivo' => 'required|numeric',
            'ativo' => 'sometimes|boolean',
        ];
    }
}
