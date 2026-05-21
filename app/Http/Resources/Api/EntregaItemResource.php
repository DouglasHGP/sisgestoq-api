<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EntregaItemResource extends JsonResource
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
            'entrega_id' => $this->entrega_id,
            'estoque_id' => $this->estoque_id,
            'quantidade' => $this->quantidade,
            'estoque' => new EstoqueResource($this->whenLoaded('estoque')),
        ];
    }
}
