<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SharedAccess extends Model
{
    protected $fillable = [
        'user_id', 'email', 'name', 'token', 'role',
        'proyecto_ids', 'active', 'last_access_at', 'expires_at',
    ];

    protected $casts = [
        'proyecto_ids' => 'array',
        'active' => 'boolean',
        'last_access_at' => 'datetime',
        'expires_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function proyectos()
    {
        return Proyecto::whereIn('id', $this->proyecto_ids ?? [])->get();
    }

    public function isExpired(): bool
    {
        return $this->expires_at && $this->expires_at->isPast();
    }

    public function isValid(): bool
    {
        return $this->active && !$this->isExpired();
    }

    public function hasAccessTo(int $proyectoId): bool
    {
        return in_array($proyectoId, $this->proyecto_ids ?? []);
    }

    public function canEdit(): bool
    {
        return $this->role === 'edit';
    }
}
