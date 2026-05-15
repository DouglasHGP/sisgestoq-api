<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Organizacao extends Model
{
    protected $table = 'organizacoes';
    protected $fillable = ['nome', 'documento', 'ativo'];

    public function usuarios()
    {
        return $this->hasMany(User::class);
    }
}
