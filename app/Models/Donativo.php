<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\BelongsToOrganizacao;

class Donativo extends Model
{
    use HasFactory;
    use BelongsToOrganizacao;

    protected $table = 'donativos';

    protected $fillable = [
        'organizacao_id',
        'doador_id',
        'campanha_id',
        'status',
        'data_promessa',
        'data_recebimento',
        'observacoes',
    ];

    protected $casts = [
        'data_promessa' => 'datetime',
        'data_recebimento' => 'datetime',
    ];

    public function doador()
    {
        return $this->belongsTo(Doador::class);
    }

    public function campanha()
    {
        return $this->belongsTo(Campanha::class);
    }

    public function itens()
    {
        return $this->hasMany(DonativoItem::class);
    }
}
