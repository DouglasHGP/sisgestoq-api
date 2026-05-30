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
            'ativo' => 'sometimes|boolean',
        ];
    }
    public function messages(): array
    {
        return [
            'data_fim.after_or_equal' => 'A data de término não pode ser anterior à data de início da campanha.',
            'data_fim.required' => 'A data de término é obrigatória.',
            'data_inicio.required' => 'A data de início é obrigatória.',
            'nome.required' => 'O nome da campanha é obrigatório.',
        ];
    }
}
