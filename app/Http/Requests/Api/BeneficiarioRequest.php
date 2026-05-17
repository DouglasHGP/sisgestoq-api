<?php

namespace App\Http\Requests\Api;

use Orion\Http\Requests\Request;

class BeneficiarioRequest extends Request
{
    public function commonRules(): array
    {
        return [
            'nome' => 'required|string|max:255',
            'documento' => 'required|string|unique:beneficiarios,documento,' . $this->route('beneficiario'),
        ];
    }
}
