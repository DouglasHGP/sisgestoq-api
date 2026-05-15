<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class EntregaRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'beneficiario_id' => 'required|exists:beneficiarios,id',
            'user_id' => 'required|exists:users,id',
            'data_entrega' => 'required|date',
            'foto_comprovante_url' => 'nullable|string',
            'assinatura_base64' => 'nullable|string',
        ];
    }
}
