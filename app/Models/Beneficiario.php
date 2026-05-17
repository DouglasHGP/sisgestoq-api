<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\BelongsToOrganizacao;

class Beneficiario extends Model
{
    use HasFactory;
    use BelongsToOrganizacao;

    protected $table = 'beneficiarios';

    protected $fillable = [
        'organizacao_id',
        'nome',
        'documento',
        'endereco',
        'renda_familiar',
        'vulnerabilidades',
    ];

    protected $casts = [
        'renda_familiar' => 'decimal:2',
    ];

    public function entregas()
    {
        return $this->hasMany(Entrega::class);
    }
}
