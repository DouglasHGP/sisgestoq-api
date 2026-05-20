<?php

namespace App\Traits;

use App\Models\Organizacao;
use Illuminate\Database\Eloquent\Builder;

/**
 * @mixin \Illuminate\Database\Eloquent\Model
 * @method static void creating($callback)
 * @method static void addGlobalScope($scope, $implementation = null)
 */
trait BelongsToOrganizacao
{
    /**
     * O Laravel executa automaticamente este método no boot do Model
     * seguindo o padrão de nomenclatura: boot[NomeDaTrait]
     */
    protected static function bootBelongsToOrganizacao()
    {
        // 1. Injeta automaticamente a organizacao_id do usuário logado ao criar o registro
        static::creating(function ($model) {
            if (auth()->check() && !$model->organizacao_id) {
                $model->organizacao_id = auth()->user()->organizacao_id;
            }
        });

        // 2. Escopo Global: Isola as consultas para que o tenant veja apenas os seus próprios dados
        static::addGlobalScope('tenant', function (Builder $builder) {
            if (auth()->check()) {
                $builder->where($builder->getModel()->getTable() . '.organizacao_id', auth()->user()->organizacao_id);
            }
        });
    }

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
