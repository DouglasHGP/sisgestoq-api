<?php

namespace App\Http\Requests\Api;

use Orion\Http\Requests\Request;

class EntregaRequest extends Request
{
    public function commonRules(): array
    {
        return [
            'beneficiario_id' => 'sometimes|exists:beneficiarios,id',
            'user_id' => 'required|exists:users,id',
            'data_entrega' => 'required|date',
            'foto_comprovante_url' => 'nullable|string',
            'assinatura_base64' => 'nullable|string',
        ];
    }
}
