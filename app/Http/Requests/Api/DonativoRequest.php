<?php

namespace App\Http\Requests\Api;

use Orion\Http\Requests\Request;

class DonativoRequest extends Request
{
    public function commonRules(): array
    {
        return [
            'doador_id' => 'required|exists:doadores,id',
            'campanha_id' => 'nullable|exists:campanhas,id',
            'observacoes' => 'nullable|string',
            'status' => 'required|in:prometido,recebido,cancelado',
            'data_promessa' => 'required|date',
            'data_recebimento' => 'nullable|date|after_or_equal:data_promessa',
        ];
    }
}
