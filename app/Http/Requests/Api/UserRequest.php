<?php

namespace App\Http\Requests\Api;

use Orion\Http\Requests\Request;

class UserRequest extends Request
{
    public function commonRules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'ativo' => 'boolean',
        ];
    }

    public function storeRules(): array
    {
        return [
            'email' => 'required|string|email:rfc,dns|max:255|unique:users,email',
            'password' => 'required|min:6|confirmed'
        ];
    }

    public function updateRules(): array
    {
        return [
            'email' => 'required|string|email:rfc,dns|max:255|unique:users,email,' . $this->route('usuario'),
            'password' => 'nullable|min:6|confirmed'
        ];
    }
}
