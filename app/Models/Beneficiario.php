<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\BelongsToOrganizacao;

class Beneficiario extends Model
{
    use BelongsToOrganizacao;

    protected $fillable = ['organizacao_id', 'nome', 'documento', 'endereco', 'renda_familiar', 'vulnerabilidades'];

    public function entregas()
    {
        return $this->hasMany(Entrega::class);
    }
}
