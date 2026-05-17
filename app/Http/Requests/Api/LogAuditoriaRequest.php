<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class LogAuditoriaRequest extends FormRequest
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
