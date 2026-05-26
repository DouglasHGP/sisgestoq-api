<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CampanhaMetaResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id'                  => $this->id,
            'campanha_id'         => $this->campanha_id,
            'categoria_item_id'        => $this->categoria_item_id,
            'item_id'             => $this->item_id,
            'quantidade_objetivo' => $this->quantidade_objetivo,
            'quantidade_atingida' => $this->quantidade_atingida,

            // Dados Dinâmicos dos Assessores
            'nome_alvo'           => $this->nome_alvo,
            'percentual_atingido' => $this->percentual_atingido,

            // Relacionamentos protegidos pelo Orion
            'item'                => new ItemResource($this->whenLoaded('item')),
            'categoria'           => new CategoriaItemResource($this->whenLoaded('categoria')),
        ];
    }
}
