<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\BelongsToOrganizacao;

class Doador extends Model
{
    use BelongsToOrganizacao;

    protected $fillable = ['organizacao_id', 'nome', 'documento', 'telefone', 'email', 'tipo', 'observacoes'];

    public function donativos()
    {
        return $this->hasMany(Donativo::class);
    }
}
