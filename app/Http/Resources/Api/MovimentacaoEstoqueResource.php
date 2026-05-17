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
            'organizacao_id',
            'estoque_id',
            'usuario_id',
            'tipo_movimento',
            'quantidade',
            'origem_tipo',
            'origem_id',
            'data_movimentacao',
            'observacoes',
        ];
    }
}
