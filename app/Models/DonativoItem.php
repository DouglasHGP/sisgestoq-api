<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DonativoItem extends Model
{
    // Não precisa da Trait BelongsToOrganizacao pois o Donativo pai já tem
    protected $fillable = ['donativo_id', 'item_id', 'quantidade', 'validade', 'observacoes'];

    public function item()
    {
        return $this->belongsTo(Item::class);
    }
}
