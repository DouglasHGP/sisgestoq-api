<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\BelongsToOrganizacao;

class Item extends Model
{
    use HasFactory;
    use BelongsToOrganizacao;

    protected $table = 'items';

    protected $fillable = [
        'organizacao_id',
        'categoria_item_id',
        'nome',
        'unidade_medida',
        'perecivel',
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
