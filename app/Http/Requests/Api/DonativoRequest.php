<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class DonativoRequest extends FormRequest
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
            'doador_id' => 'required|exists:doadors,id',
            'campanha_id' => 'nullable|exists:campanhas,id',
            'status' => 'required|in:prometido,recebido,cancelado',
            'data_promessa' => 'required|date',
            'data_recebimento' => 'nullable|date|after_or_equal:data_promessa',
        ];
    }
}
