<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BeneficiarioResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nome' => $this->nome,
            'documento' => $this->documento,
            'telefone' => $this->telefone,
            'endereco' => $this->endereco,
            'renda_familiar' => $this->renda_familiar,
            'observacoes' => $this->observacoes,
            'ativo' => $this->ativo,
        ];
    }
}
