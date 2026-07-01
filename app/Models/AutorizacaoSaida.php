<?php

namespace App\Models;

use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AutorizacaoSaida extends Model
{
    use Auditable;

    protected $table = 'autorizacao_saidas';
    protected $primaryKey = 'id_controle_saida';

    protected $fillable = [
        're',
        'nome',
        'departamento_id',
        'departamento_codigo',
        're_autorizador',
        'nome_autorizador',
        'tipo_saida',
        'saida_retorno',
        'obs',
        'hora_saida',
        'hora_retorno',
        'status',
        'user_id'
    ];

    protected $casts = [
        'hora_saida' => 'datetime',
        'hora_retorno' => 'datetime',
        'tipo_saida' => 'integer',
        'saida_retorno' => 'integer',
        'status' => 'integer',
    ];

    public function departamento(): BelongsTo
    {
        return $this->belongsTo(Departamento::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function assinaturas(): HasMany
    {
        return $this->hasMany(AutorizacaoSaidaAssinatura::class, 'autorizacao_saida_id', 'id_controle_saida');
    }

    // Helper para verificar status em texto
    public function getStatusLabelAttribute(): string
    {
        if ($this->hora_saida === null) {
            return 'Aguardando Saída';
        }

        switch ($this->status) {
            case 0:
                return 'Em Saída';
            case 1:
                return 'Retornou';
            case 2:
                return 'Sem Retorno';
            default:
                return 'Desconhecido';
        }
    }
}
