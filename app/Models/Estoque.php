<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\BelongsToOrganizacao;

class Estoque extends Model
{
    use HasFactory;
    use BelongsToOrganizacao;

    protected $table = 'estoques';

    protected $fillable = [
        'organizacao_id',
        'item_id',
        'quantidade_atual',
        'estoque_minimo',
    ];

    protected $casts = [
        'quantidade_atual' => 'decimal:2',
        'estoque_minimo' => 'decimal:2',
    ];

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function movimentacoes()
    {
        return $this->hasMany(MovimentacaoEstoque::class);
    }

    public function entregaItens()
    {
        return $this->hasMany(EntregaItem::class);
    }
}
