<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\BelongsToOrganizacao;

class Item extends Model
{
    use BelongsToOrganizacao;

    protected $fillable = ['organizacao_id', 'nome', 'categoria', 'unidade_medida', 'perecivel', 'ativo'];

    public function estoque()
    {
        return $this->hasOne(Estoque::class);
    }
}
