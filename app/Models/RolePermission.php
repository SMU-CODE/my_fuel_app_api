<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RolePermission extends Model
{
    protected $table = 'role_permissions';
    public $timestamps = false; //TODO

    protected $fillable = [
        'role_id',
        'permission',
        'description',
        'priority_level',
    ];

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }
}
