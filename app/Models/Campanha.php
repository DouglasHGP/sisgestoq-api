<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\BelongsToOrganizacao;

class Campanha extends Model
{
    use HasFactory;
    use BelongsToOrganizacao;

    protected $table = 'campanhas';

    protected $fillable = [
        'organizacao_id',
        'titulo',
        'descricao',
        'data_inicio',
        'data_fim',
        'meta_objetivo',
        'ativo',
    ];

    protected $casts = [
        'data_inicio' => 'date',
        'data_fim' => 'date',
        'meta_objetivo' => 'decimal:2',
        'ativo' => 'boolean',
    ];

    public function donativos()
    {
        return $this->hasMany(Donativo::class);
    }
}
