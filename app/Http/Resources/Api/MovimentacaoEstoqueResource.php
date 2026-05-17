<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MovimentacaoEstoqueResource extends JsonResource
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
            'estoque_id' => $this->estoque_id,
            'usuario_id' => $this->usuario_id,
            'tipo_movimento' => $this->tipo_movimento,
            'quantidade' => $this->quantidade,
            'origem_tipo' => $this->origem_tipo,
            'origem_id' => $this->origem_id,
            'data_movimentacao' => $this->data_movimentacao,
            'observacoes' => $this->observacoes,
        ];
    }
}
