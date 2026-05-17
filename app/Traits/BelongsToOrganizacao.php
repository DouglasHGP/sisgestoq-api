<?php

namespace App\Traits;

use App\Models\Organizacao;

trait BelongsToOrganizacao
{
    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIPS
    |--------------------------------------------------------------------------
    */

    public function organizacao()
    {
        return $this->belongsTo(Organizacao::class);
    }
}