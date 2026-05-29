<?php

namespace App\Http\Requests\Api;

use Orion\Http\Requests\Request;

class OrganizacaoRequest extends Request
{
    /**
     * Regras aplicadas de forma comum tanto na criação quanto na edição
     */
    public function commonRules(): array
    {
        return [
            'nome' => 'required|string|max:255',
            'telefone' => 'nullable|string|max:20',
        ];
    }

    /**
     * Regras aplicadas EXCLUSIVAMENTE no momento da criação (Store)
     * Perfeito para o nosso Onboarding, pois o usuário só é enviado na criação!
     */
    public function storeRules(): array
    {
        return [
            // O documento (CNPJ/Registro) precisa ser único na criação
            'documento' => 'required|string|unique:organizacoes,documento',
            'usuario' => 'required|array',
            'usuario.name' => 'required|string|max:255',
            'usuario.email' => 'required|email|unique:users,email',
            'usuario.password' => 'required|string|min:6|confirmed', // Exige password_confirmation
        ];
    }

    /**
     * Regras aplicadas EXCLUSIVAMENTE na edição (Update)
     */
    public function updateRules(): array
    {
        return [
            // Na edição, permite o documento atual ignorando a si mesmo na regra unique
            'documento' => 'required|string|unique:organizacoes,documento,' . $this->route('organizacao'),
        ];
    }
}
