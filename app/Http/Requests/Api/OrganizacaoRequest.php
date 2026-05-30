<?php

namespace App\Http\Requests\Api;

use Orion\Http\Requests\Request;

class OrganizacaoRequest extends Request
{
    /**
     * Regras compartilhadas entre criação e edição
     */
    public function commonRules(): array
    {
        return [
            'nome' => 'required|string|max:255',
            'endereco' => 'nullable|string',
            'telefone' => 'nullable|string',
            'chave_pix' => 'nullable|string',
        ];
    }

    /**
     * Regras exclusivas da criação
     */
    public function storeRules(): array
    {
        return [
            'documento' => 'required|string|max:30|unique:organizacoes,documento',
        ];
    }

    /**
     * Regras exclusivas da edição
     */
    public function updateRules(): array
    {
        return [
            'documento' => 'required|string|max:30|unique:organizacoes,documento,' . $this->route('organizacao'),
        ];
    }
}
