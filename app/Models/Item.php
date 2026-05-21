<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\BelongsToOrganizacao;

class Item extends Model
{
    use HasFactory;
    use BelongsToOrganizacao;

    protected $table = 'itens';

    protected $fillable = [
        'organizacao_id',
        'nome',
        'categoria_item_id',
        'unidade_medida',
        'perecivel',
        'estoque_minimo',
        'ativo',
    ];

    protected $casts = [
        'perecivel' => 'boolean',
        'ativo' => 'boolean',
    ];

    public function categoria()
    {
        return $this->belongsTo(CategoriaItem::class, 'categoria_item_id');
    }

    public function estoque()
    {
        return $this->hasOne(Estoque::class);
    }

    public function donativoItens()
    {
        return $this->hasMany(DonativoItem::class);
    }
}
