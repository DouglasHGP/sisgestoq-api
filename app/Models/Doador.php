<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\BelongsToOrganizacao;

class Doador extends Model
{
    use HasFactory;
    use BelongsToOrganizacao;

    protected $table = 'doadores';

    protected $fillable = [
        'organizacao_id',
        'nome',
        'documento',
        'telefone',
        'email',
        'tipo', // candidato a enum
        'observacoes',
    ];

    public function donativos()
    {
        return $this->hasMany(Donativo::class);
    }
}