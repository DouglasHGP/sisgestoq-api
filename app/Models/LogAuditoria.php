<?php

namespace App\Models;

use App\Traits\BelongsToOrganizacao;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LogAuditoria extends Model
{
    use HasFactory;
    use BelongsToOrganizacao;

    protected $table = 'log_auditorias';

    protected $fillable = [
        'organizacao_id',
        'user_id',
        'acao',
        'entidade_tipo',
        'entidade_id',
        'dados_anteriores',
        'dados_novos',
        'ip',
        'user_agent',
        'data_evento',
    ];

    protected $casts = [
        'dados_anteriores' => 'array',
        'dados_novos' => 'array',
        'data_evento' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
