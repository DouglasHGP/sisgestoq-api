<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CategoriaItemRequest extends FormRequest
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

        $categoriaItemId = $this->route('categoria_item')?->id;

        return [
            'organizacao_id' => [
                'required',
                'exists:organizacoes,id',
            ],

            'nome' => [
                'required',
                'string',
                'max:255',

                Rule::unique('categoria_itens')
                    ->where(function ($query) {
                        return $query->where(
                            'organizacao_id',
                            $this->organizacao_id
                        );
                    })
                    ->ignore($categoriaItemId),
            ],

            'ativo' => [
                'sometimes',
                'boolean',
            ],
        ];
    }
}
