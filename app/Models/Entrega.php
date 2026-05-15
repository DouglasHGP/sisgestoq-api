<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\BelongsToOrganizacao;

class Entrega extends Model
{
    use BelongsToOrganizacao;

    protected $fillable = [
        'organizacao_id',
        'beneficiario_id',
        'user_id',
        'data_entrega',
        'foto_comprovante_url',
        'assinatura_base64',
        'observacoes'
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
