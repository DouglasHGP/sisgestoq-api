<?php

namespace App\Http\Requests\Api;

use Orion\Http\Requests\Request;
use Override;

class BeneficiarioRequest extends Request
{
    public function commonRules(): array
    {
        return [
            'nome' => 'required|string|max:255',
            'documento' => 'required|string|unique:beneficiarios,documento,' . $this->route('beneficiario'),
            'telefone' => 'nullable|string',
            'endereco' => 'nullable|string',
            'renda_familiar' => 'nullable|numeric',
            'observacoes' => 'nullable|string',
            'ativo' => 'nullable|boolean',
        ];
    }

    public function messages()
    {
        return [
            'nome.required' => 'O nome do beneficiário é obrigatório.',
            'documento.required' => 'O documento do beneficiário é obrigatório.',
            'documento.unique' => 'O documento do beneficiário ja foi cadastrado.',
        ];
    }
}
