<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class OnboardingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nome' => [
                'required',
                'string',
                'max:255',
            ],

            'documento' => [
                'required',
                'string',
                'max:30',
                'unique:organizacoes,documento',
            ],

            'usuario' => [
                'required',
                'array',
            ],

            'usuario.name' => [
                'required',
                'string',
                'max:255',
            ],

            'usuario.email' => [
                'required',
                'string',
                'email',
                'max:255',
                'unique:users,email',
            ],

            'usuario.password' => [
                'required',
                'string',
                'min:6',
                'confirmed',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'nome.required' => 'O nome da organização é obrigatório.',

            'documento.required' => 'O documento da organização é obrigatório.',
            'documento.unique' => 'Já existe uma organização cadastrada com este documento.',

            'usuario.required' => 'Os dados do usuário são obrigatórios.',

            'usuario.name.required' => 'O nome do usuário é obrigatório.',

            'usuario.email.required' => 'O e-mail é obrigatório.',
            'usuario.email.email' => 'Informe um e-mail válido.',
            'usuario.email.unique' => 'Este e-mail já está sendo utilizado.',

            'usuario.password.required' => 'A senha é obrigatória.',
            'usuario.password.min' => 'A senha deve possuir no mínimo 6 caracteres.',
            'usuario.password.confirmed' => 'A confirmação da senha não confere.',
        ];
    }
}
