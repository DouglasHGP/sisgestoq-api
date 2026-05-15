<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DonativoResource extends JsonResource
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
            'doador_id' => $this->doador_id,
            'campanha_id' => $this->campanha_id,
            'status' => $this->status,
            'data_promessa' => $this->data_promessa,
            'data_recebimento' => $this->data_recebimento,
            'observacoes' => $this->observacoes
        ];
    }
}
