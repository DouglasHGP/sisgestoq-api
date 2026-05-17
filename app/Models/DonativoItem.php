<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DonativoItem extends Model
{
    use HasFactory;

    protected $table = 'donativo_itens';

    protected $fillable = [
        'donativo_id',
        'item_id',
        'quantidade',
        'validade',
        'observacoes',
    ];

    protected $casts = [
        'quantidade' => 'decimal:2',
        'validade' => 'date',
    ];

    public function donativo()
    {
        return $this->belongsTo(Donativo::class);
    }

    public function item()
    {
        return $this->belongsTo(Item::class);
    }
}
