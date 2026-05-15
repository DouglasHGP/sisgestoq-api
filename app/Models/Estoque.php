<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\BelongsToOrganizacao;

class Estoque extends Model
{
    use BelongsToOrganizacao;

    protected $fillable = ['organizacao_id', 'item_id', 'quantidade_atual', 'estoque_minimo'];

    public function item()
    {
        return $this->belongsTo(Item::class);
    }
}
