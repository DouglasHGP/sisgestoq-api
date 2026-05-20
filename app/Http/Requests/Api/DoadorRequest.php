<?php

namespace App\Http\Requests\Api;

use Orion\Http\Requests\Request;

class DoadorRequest extends Request
{
    public function commonRules(): array
    {
        return [
            'nome' => 'required|string|max:255',
            'documento' => 'nullable|string|max:20',
            'email' => 'nullable|email',
            'tipo' => 'required|in:PF,PJ',
            'telefone' => 'nullable|string',
        ];
    }
}
