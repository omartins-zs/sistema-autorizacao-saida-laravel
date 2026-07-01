<?php

namespace App\Models;

use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Auditable, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        're',
        'password',
        'role',
        'departamento_id',
        'ativo'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'ativo' => 'boolean'
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isPortaria(): bool
    {
        return $this->role === 'portaria' || $this->role === 'admin';
    }

    public function isRH(): bool
    {
        return $this->role === 'rh' || $this->role === 'admin';
    }

    public function isSupervisor(): bool
    {
        return $this->role === 'supervisor' || $this->role === 'admin';
    }

    public function isComum(): bool
    {
        return $this->role === 'comum';
    }

    public function departamento(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Departamento::class);
    }
}
