<?php

namespace App\Models\Traits;

use App\Models\Organizacao;
use Illuminate\Database\Eloquent\Builder;

trait BelongsToOrganizacao
{
    protected static function bootBelongsToOrganizacao()
    {
        static::creating(function ($model) {
            if (auth()->check()) {
                $model->organizacao_id = auth()->user()->organizacao_id;
            }
        });

        static::addGlobalScope('organizacao_id', function (Builder $builder) {
            if (auth()->check()) {
                $builder->where('organizacao_id', auth()->user()->organizacao_id);
            }
        });
    }

    public function organizacao()
    {
        return $this->belongsTo(Organizacao::class);
    }
}
