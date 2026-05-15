<?php

namespace App\Models;

use App\Traits\BelongsToOrganizacao;
use Illuminate\Database\Eloquent\Model;

class EntregaItem extends Model
{
    use BelongsToOrganizacao;

    protected $fillable = ['entrega_id', 'estoque_id', 'item_id', 'quantidade'];

    public function item()
    {
        return $this->belongsTo(Item::class);
    }
}
