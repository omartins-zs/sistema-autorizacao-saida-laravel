<?php

namespace App\Models;

use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Colaborador extends Model
{
    use Auditable;

    protected $table = 'colaboradores';

    protected $fillable = [
        're',
        'nome',
        'email',
        'departamento_id',
        'ativo'
    ];

    protected $casts = [
        'ativo' => 'boolean'
    ];

    public function departamento(): BelongsTo
    {
        return $this->belongsTo(Departamento::class);
    }
}
