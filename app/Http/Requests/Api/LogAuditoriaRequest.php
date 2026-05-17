<?php

namespace App\Http\Requests\Api;

use Orion\Http\Requests\Request;

class LogAuditoriaRequest extends Request
{
    public function commonRules(): array
    {
        return [
            'organizacao_id' => [
                'required',
                'exists:organizacoes,id',
            ],

            'user_id' => [
                'nullable',
                'exists:users,id',
            ],

            'acao' => [
                'required',
                'string',
                'max:255',
            ],

            'entidade_tipo' => [
                'required',
                'string',
                'max:255',
            ],

            'entidade_id' => [
                'nullable',
                'integer',
            ],

            'dados_anteriores' => [
                'nullable',
                'array',
            ],

            'dados_novos' => [
                'nullable',
                'array',
            ],

            'ip' => [
                'nullable',
                'ip',
            ],

            'user_agent' => [
                'nullable',
                'string',
            ],

            'data_evento' => [
                'nullable',
                'date',
            ],
        ];
    }
}
