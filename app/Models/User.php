<?php

namespace App\Models;

use App\Models\Permission;
use App\Models\Role;
use App\Models\UserPermission;
use App\Models\Station;
use App\Models\UserVehicle;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Collection;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\SoftDeletes;

class User extends Authenticatable implements FilamentUser
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;

    protected $table = 'users';
    protected $primaryKey = 'id';
    public $incrementing = true;

    protected $fillable = [
        'name',
        'phone_number',
        'email',
        'password',
        'is_active',
        'last_login',
        'role_id',
        'email_verified_at',
        'image',
        'station_id',
        'account_expires_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_active' => 'boolean',
        'last_login' => 'datetime',
        'account_expires_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

  public function canAccessPanel(Panel $panel): bool
{
    // التحقق الأساسي من الحساب
    if (!$this->is_active || $this->isExpired()) {
        return false;
    }

    // تحقق من الصلاحيات حسب نوع البانل
    return match($panel->getId()) {
        'admin' => $this->hasRole('admin'),
        'manager' => $this->hasAnyRole(['admin', 'manager']),
        default => false,
    };
}

    public function can($ability, $arguments = [])
    {
        return $this->hasPermission($ability);
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'role_id', 'id');
    }

    public function station(): BelongsTo
    {
        return $this->belongsTo(Station::class, 'station_id', 'id');
    }

    public function userPermissions(): HasMany
    {
        return $this->hasMany(UserPermission::class, 'user_id', 'id');
    }

    public function getAllPermissions(): Collection
    {
        if (!$this->relationLoaded('role') || ($this->role && !$this->role->relationLoaded('permissions'))) {
            $this->load('role.permissions');
        }

        $rolePermissions = $this->role
            ? $this->role->permissions->pluck('permission')
            : collect();

        if (!$this->relationLoaded('userPermissions')) {
            $this->load('userPermissions');
        }

        $userSpecificPermissions = $this->userPermissions->pluck('permission');

        return $rolePermissions->merge($userSpecificPermissions)->unique();
    }

    public function hasPermission(string $permission): bool
    {
        return $this->getAllPermissions()->contains($permission);
    }

    public function hasAnyPermission(array $permissions): bool
    {
        return $this->getAllPermissions()->intersect($permissions)->isNotEmpty();
    }

    public function hasAllPermissions(array $permissions): bool
    {
        return $this->getAllPermissions()->intersect($permissions)->count() === count($permissions);
    }

    public function hasRole(string $roleKey): bool
    {
        $this->loadMissing('role');
        return $this->role && $this->role->key === $roleKey;
    }

    public function userVehicles(): HasMany
    {
        return $this->hasMany(UserVehicle::class, 'user_id', 'id');
    }

    public function isActive(): bool
    {
        return $this->is_active;
    }

    public function isExpired(): bool
    {
        return $this->account_expires_at && now()->greaterThan($this->account_expires_at);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeInactive($query)
    {
        return $query->where('is_active', false);
    }

    public function scopeNotExpired($query)
    {
        return $query->where(function ($q) {
            $q->whereNull('account_expires_at')
                ->orWhere('account_expires_at', '>', now());
        });
    }

    public function permissions(): BelongsToMany
    {
        return $this->belongsToMany(Permission::class, 'user_permissions', 'user_id', 'permission', 'id', 'name');
    }
}
