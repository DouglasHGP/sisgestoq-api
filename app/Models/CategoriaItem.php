<?php

namespace App\Models;

use App\Traits\BelongsToOrganizacao;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CategoriaItem extends Model
{
    use HasFactory;
    use BelongsToOrganizacao;

    protected $table = 'categoria_itens';

    protected $fillable = [
        'organizacao_id',
        'nome',
        'ativo',
    ];

    protected $casts = [
        'ativo' => 'boolean',
    ];

    public function itens()
    {
        return $this->hasMany(Item::class);
    }
}
