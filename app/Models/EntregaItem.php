<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EntregaItem extends Model
{
    protected $fillable = ['entrega_id', 'estoque_id', 'item_id', 'quantidade'];

    public function item()
    {
        return $this->belongsTo(Item::class);
    }
}
