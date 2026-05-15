<?php

namespace App\Traits;

use App\Models\Organizacao;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * @mixin Model
 */
trait BelongsToOrganizacao
{
    protected static function bootBelongsToOrganizacao()
    {
        // O Self aqui refere-se à Model que usará a trait
        static::creating(function (Model $model) {
            if (auth()->check()) {
                // Acesse o atributo via array ou propriedade dinâmica
                $model->{'organizacao_id'} = $model->{'organizacao_id'} ?? auth()->user()->organizacao_id;
            }
        });

        static::addGlobalScope('organizacao_id', function (Builder $builder) {
            if (auth()->check()) {
                // Usamos getQuery()->from para evitar ambiguidade em Joins
                $builder->where($builder->getQuery()->from . '.organizacao_id', auth()->user()->organizacao_id);
            }
        });
    }

    public function organizacao()
    {
        return $this->belongsTo(Organizacao::class);
    }
}
