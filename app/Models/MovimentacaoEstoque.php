<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\BelongsToOrganizacao;

class MovimentacaoEstoque extends Model
{
    use HasFactory;
    use BelongsToOrganizacao;

    protected $table = 'movimentacao_estoques';

    protected $fillable = [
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

    protected $casts = [
        'quantidade' => 'decimal:2',
        'data_movimentacao' => 'datetime',
    ];

    public function estoque()
    {
        return $this->belongsTo(Estoque::class);
    }

    public function operador()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }
}
