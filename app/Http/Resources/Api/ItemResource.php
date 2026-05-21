<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ItemResource extends JsonResource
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
            'categoria_item_id' => $this->categoria_item_id,
            'categoria' => new CategoriaItemResource($this->whenLoaded('categoria')),
            'unidade_medida' => $this->unidade_medida,
            'perecivel' => $this->perecivel,
            'estoque_minimo' => $this->estoque_minimo,
            'ativo' => $this->ativo,
        ];
    }
}
