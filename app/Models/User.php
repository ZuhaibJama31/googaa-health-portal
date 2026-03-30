<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'role',
        'phone', 'date_of_birth', 'gender',
        'address', 'emergency_contact',
        'medical_notes', 'profile_photo',
        'is_active',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'date_of_birth'     => 'date',
        'is_active'         => 'boolean',
        'password'          => 'hashed',
    ];

    // ── Role helpers ──────────────────────────────────────────

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isClient(): bool
    {
        return $this->role === 'client';
    }

    // ── Relationships ─────────────────────────────────────────

    public function appointments()
    {
        return $this->hasMany(Appointment::class, 'client_id');
    }

    public function programs()
    {
        return $this->belongsToMany(Program::class, 'client_programs')
                    ->withPivot('status', 'start_date', 'progress_pct')
                    ->withTimestamps();
    }

    public function healthMetrics()
    {
        return $this->hasMany(HealthMetric::class, 'client_id')->latest();
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class, 'client_id');
    }

    // ── Scopes ───────────────────────────────────────────────

    public function scopeClients($query)
    {
        return $query->where('role', 'client');
    }

    public function scopeAdmins($query)
    {
        return $query->where('role', 'admin');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // ── Computed ──────────────────────────────────────────────

    public function getInitialsAttribute(): string
    {
        $parts = explode(' ', trim($this->name));
        $initials = strtoupper(substr($parts[0], 0, 1));
        if (isset($parts[1])) $initials .= strtoupper(substr($parts[1], 0, 1));
        return $initials;
    }

    public function getAgeAttribute(): ?int
    {
        return $this->date_of_birth ? $this->date_of_birth->age : null;
    }

    public function staffProfile()
{
    return $this->hasOne(\App\Models\StaffProfile::class);
}
}

