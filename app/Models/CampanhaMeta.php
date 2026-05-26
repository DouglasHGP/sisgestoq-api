<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\BelongsToOrganizacao;

class CampanhaMeta extends Model
{
    use HasFactory;
    use BelongsToOrganizacao;

    protected $table = 'campanha_metas';

    protected $fillable = [
        'organizacao_id',
        'campanha_id',
        'categoria_item_id',
        'item_id',
        'quantidade_objetivo',
        'quantidade_atingida',
    ];

    protected $casts = [
        'quantidade_objetivo' => 'decimal:2',
        'quantidade_atingida' => 'decimal:2',
    ];

    // Expõe o nome e o percentual individual da meta de forma automática
    protected $appends = [
        'nome_alvo',
        'percentual_atingido'
    ];

    public function campanha()
    {
        return $this->belongsTo(Campanha::class);
    }

    public function item()
    {
        return $this->belongsTo(Item::class, 'item_id');
    }

    public function categoria()
    {
        return $this->belongsTo(CategoriaItem::class, 'categoria_item_id');
    }

    /**
     * ASSESSOR: Descobre o nome do objetivo (Seja o Item específico ou a Categoria Geral)
     * Facilitará absurdamente a renderização na tabela de sub-metas do Quasar
     */
    public function getNomeAlvoAttribute(): string
    {
        if ($this->item_id && $this->item) {
            return $this->item->nome;
        }

        if ($this->categoria_item_id && $this->categoria) {
            return "[Categoria] " . $this->categoria->nome;
        }

        return 'Alvo Não Definido';
    }

    /**
     * ASSESSOR: Calcula o progresso específico desta meta individual
     */
    public function getPercentualAtingidoAttribute(): float
    {
        if ($this->quantidade_objetivo <= 0) {
            return 0.00;
        }

        return round(($this->quantidade_atingida / $this->quantidade_objetivo) * 100, 2);
    }
}
