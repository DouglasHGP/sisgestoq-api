<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\BelongsToOrganizacao;

class Entrega extends Model
{
    use HasFactory;
    use BelongsToOrganizacao;

    protected $table = 'entregas';

    protected $fillable = [
        'organizacao_id',
        'beneficiario_id',
        'user_id',
        'data_entrega',
        'possui_comprovacao',
        'status',
        'observacoes',
    ];

    protected $casts = [
        'data_entrega' => 'datetime',
        'possui_comprovacao' => 'boolean',
    ];

    public function beneficiario()
    {
        return $this->belongsTo(Beneficiario::class);
    }

    public function operador()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function itens()
    {
        return $this->hasMany(EntregaItem::class);
    }
}