<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\BelongsToOrganizacao;

class Campanha extends Model
{
    use HasFactory;
    use BelongsToOrganizacao;

    protected $table = 'campanhas';

    protected $fillable = [
        'organizacao_id',
        'nome',
        'descricao',
        'data_inicio',
        'data_fim',
        'ativo',
    ];

    protected $casts = [
        'data_inicio' => 'date',
        'data_fim' => 'date',
        'ativo' => 'boolean',
    ];

    protected $appends = [
        'percentual_progresso'
    ];

    /**
     * Relacionamento com os Donativos recebidos nesta campanha
     */
    public function donativos()
    {
        return $this->hasMany(Donativo::class);
    }

    /**
     * Relacionamento com as metas específicas por Item/Categoria
     */
    public function metas()
    {
        return $this->hasMany(CampanhaMeta::class);
    }

    /**
     * ASSESSOR: Mede o sucesso geral da campanha consolidando todas as sub-metas
     */
    public function getPercentualProgressoAttribute(): float
    {
        if (isset($this->attributes['total_objetivo'])) {
            $objetivo = (float) $this->attributes['total_objetivo'];
            $atingido = (float) $this->attributes['total_atingido'] ?? 0;

            return $objetivo <= 0 ? 0.00 : round(($atingido / $objetivo) * 100, 2);
        }

        if ($this->relationLoaded('metas')) {
            $totalObjetivo = $this->metas->sum('quantidade_objetivo');
            $totalAtingido = $this->metas->sum('quantidade_atingida');

            if ($totalObjetivo <= 0) {
                return 0.00;
            }
            return round(($totalAtingido / $totalObjetivo) * 100, 2);
        }

        return 0.00;
    }
}
