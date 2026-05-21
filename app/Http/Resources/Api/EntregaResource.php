<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EntregaResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'              => $this->id,
            'beneficiario_id' => $this->beneficiario_id,
            'user_id'         => $this->user_id,
            'beneficiario'    => new BeneficiarioResource($this->whenLoaded('beneficiario')),
            'data_entrega'    => $this->data_entrega,
            'operador'            => new UserResource($this->whenLoaded('operador')),
            'has_comprovacao' => $this->has_comprovacao,
            'status'          => $this->status,
            'observacoes'     => $this->observacoes,
            'itens'           => EntregaItemResource::collection($this->whenLoaded('itens')),
        ];
    }
}
