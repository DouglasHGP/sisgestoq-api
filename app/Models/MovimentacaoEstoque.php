<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\BelongsToOrganizacao;

class MovimentacaoEstoque extends Model
{
    use BelongsToOrganizacao;
    protected $table = 'movimentacao_estoque';

    protected $fillable = [
        'organizacao_id',
        'estoque_id',
        'item_id',
        'usuario_id',
        'tipo_movimento',
        'quantidade',
        'origem_tipo',
        'origem_id',
        'data_movimentacao',
        'observacoes'
    ];

    public function estoque()
    {
        return $this->belongsTo(Estoque::class);
    }
    public function item()
    {
        return $this->belongsTo(Item::class);
    }
    public function operador()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }
}
