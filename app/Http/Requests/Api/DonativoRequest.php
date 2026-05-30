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

    public function messages() {
        return [
            'doador_id.required' => 'O doador é obrigatório.',
            'doador_id.exists' => 'O doador informado nao foi encontrado.',
            'campanha_id.required' => 'A campanha é obrigatória.',
            'campanha_id.exists' => 'A campanha informada nao foi encontrada.',
            'data_promessa.required' => 'A data de promessa é obrigatória.',
            'data_recebimento.after_or_equal' => 'A data de recebimento nao pode ser anterior ao dia de promessa.',
        ];
    }
}
