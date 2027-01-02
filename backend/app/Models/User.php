<?php

namespace App\Models;

use App\Enums\Role;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    // role dan division_id sengaja tidak fillable: hanya diisi server
    protected $fillable = ['name', 'email', 'password'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => Role::class,
        ];
    }

    public function division(): BelongsTo
    {
        return $this->belongsTo(Division::class, 'division_id', 'code');
    }

    public function items(): HasMany
    {
        return $this->hasMany(Item::class, 'created_by');
    }

    public function changeRequests(): HasMany
    {
        return $this->hasMany(ChangeRequest::class, 'requested_by');
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === Role::SuperAdmin;
    }

    public function isAdmin(): bool
    {
        return $this->role === Role::Admin;
    }

    public function isUser(): bool
    {
        return $this->role === Role::User;
    }

    // Membandingkan kode divisi, contoh: 'TI-001'
    public function inDivision(?string $divisionCode): bool
    {
        return $this->division_id !== null
            && $divisionCode !== null
            && $this->division_id === $divisionCode;
    }

    // Super Admin terakhir tidak boleh dihapus atau diturunkan perannya
    public function isLastSuperAdmin(): bool
    {
        return $this->isSuperAdmin()
            && ! static::query()
                ->where('role', Role::SuperAdmin->value)
                ->where('id', '!=', $this->id)
                ->exists();
    }
}
