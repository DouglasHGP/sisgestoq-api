<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EntregaItem extends Model
{
    use HasFactory;

    protected $table = 'entrega_itens';

    protected $fillable = [
        'entrega_id',
        'estoque_id',
        'quantidade',
    ];

    protected $casts = [
        'quantidade' => 'decimal:2',
    ];

    public function entrega()
    {
        return $this->belongsTo(Entrega::class);
    }

    public function estoque()
    {
        return $this->belongsTo(Estoque::class);
    }
}
