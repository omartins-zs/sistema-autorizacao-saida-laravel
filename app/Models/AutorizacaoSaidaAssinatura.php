<?php

namespace App\Models;

use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AutorizacaoSaidaAssinatura extends Model
{
    use Auditable;

    protected $table = 'autorizacao_saida_assinaturas';

    protected $fillable = [
        'autorizacao_saida_id',
        're',
        'nome',
        'data',
        'status'
    ];

    protected $casts = [
        'data' => 'datetime',
        'status' => 'integer'
    ];

    public function autorizacaoSaida(): BelongsTo
    {
        return $this->belongsTo(AutorizacaoSaida::class, 'autorizacao_saida_id', 'id_controle_saida');
    }

    public function getStatusLabelAttribute(): string
    {
        switch ($this->status) {
            case 1:
                return 'Autorizou Saída';
            case 2:
                return 'Liberou Saída';
            case 3:
                return 'Confirmou Retorno';
            default:
                return 'Assinou';
        }
    }
}
