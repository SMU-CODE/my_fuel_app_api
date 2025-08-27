<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

class Role extends Model
{
    use HasFactory;

    protected $table = 'roles';

    protected $fillable = [
        'key',
        'name',
        'description',
    ];


    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];


    public function permissions(): BelongsToMany
    {
        return $this->belongsToMany(
            Permission::class,
            'role_permissions',
            'role_id',
            'permission'
        );
    }


    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'role_id');
    }


    public function hasPermission(string $permissionKey): bool
    {
        // Ensure permissions are loaded to avoid N+1 queries if checking multiple times
        if (!$this->relationLoaded('permissions')) {
            $this->load('permissions');
        }
        return $this->permissions->contains('permission', $permissionKey);
    }


    public function getAllPermissions(): Collection
    {
        if (!$this->relationLoaded('permissions')) {
            $this->load('permissions');
        }
        return $this->permissions->pluck('permission');
    }
}
