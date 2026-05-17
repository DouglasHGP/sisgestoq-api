<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LogAuditoriaResource extends JsonResource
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
            'user_id' => $this->user_id,
            'acao' => $this->acao,
            'entidade_tipo' => $this->entidade_tipo,
            'entidade_id' => $this->entidade_id,
            'dados_anteriores' => $this->dados_anteriores,
            'dados_novos' => $this->dados_novos,
            'ip' => $this->ip,
            'user_agent' => $this->user_agent,
            'data_evento' => $this->data_evento,
        ];
    }
}
