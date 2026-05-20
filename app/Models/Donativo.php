<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\BelongsToOrganizacao;

class Donativo extends Model
{
    use HasFactory;
    use BelongsToOrganizacao;

    protected $table = 'donativos';

    protected $fillable = [
        'organizacao_id',
        'doador_id',
        'campanha_id',
        'status',
        'data_promessa',
        'data_recebimento',
        'observacoes',
    ];

    protected $casts = [
        'data_promessa' => 'datetime',
        'data_recebimento' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();

        static::saved(function ($model) {
            $itensInput = request('itens');

            if (is_array($itensInput)) {
                // Primeiramente, vamos checar se o payload tem a estrutura de cadastro de promessa
                // Se a primeira linha do array tiver 'quantidade', significa que veio da DonativosPage
                if (isset($itensInput[0]) && isset($itensInput[0]['quantidade'])) {

                    // Limpa vínculos antigos para evitar duplicidade
                    $model->itens()->delete();

                    foreach ($itensInput as $item) {
                        $model->itens()->create([
                            'item_id'     => $item['item_id'],
                            'quantidade'  => $item['quantidade'],
                            'validade'    => $item['validade'] ?? null,
                            'observacoes' => $item['observacoes'] ?? null,
                        ]);
                    }
                }
            }
        });
    }

    public function doador()
    {
        return $this->belongsTo(Doador::class);
    }

    public function campanha()
    {
        return $this->belongsTo(Campanha::class);
    }

    public function itens()
    {
        return $this->hasMany(DonativoItem::class);
    }
}
