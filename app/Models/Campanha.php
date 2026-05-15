<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\BelongsToOrganizacao;

class Campanha extends Model
{
    use BelongsToOrganizacao;

    protected $fillable = [
        'organizacao_id', 'titulo', 'descricao', 'data_inicio', 
        'data_fim', 'meta_objetivo', 'status'
    ];
}