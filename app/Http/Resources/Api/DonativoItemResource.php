<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DonativoItemResource extends JsonResource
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
            'donativo_id' => $this->donativo_id,
            'item_id' => $this->item_id,
            'quantidade' => $this->quantidade,
            'validade' => $this->validade,
            'observacoes' => $this->observacoes,
        ];
    }
}
