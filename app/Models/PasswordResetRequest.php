<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User; // إذا كنت ستربط بالمستخدم

class PasswordResetRequest extends Model
{
    use HasFactory;

    protected $table = 'password_reset_requests';
    protected $primaryKey = 'id';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'identifier',
        'type',
        'reset_token',
        'expires_at',
        'used_at',
        'attempts',
        'ip_address',
        'user_agent',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'used_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'attempts' => 'integer',
    ];

    // مثال لعلاقة محتملة مع نموذج المستخدم بناءً على 'identifier' و 'type'
    // يمكنك تفعيلها أو تعديلها حسب منطق تطبيقك
    /*
    public function user()
    {
        if ($this->type === 'email') {
            return $this->belongsTo(User::class, 'identifier', 'email');
        } elseif ($this->type === 'phone') {
            return $this->belongsTo(User::class, 'identifier', 'phone_number');
        }
        return null; // أو رمي استثناء إذا كان النوع غير معروف
    }
    */

    public function scopeExpired($query)
    {
        return $query->where('expires_at', '<', now());
    }

    public function scopeUnused($query)
    {
        return $query->whereNull('used_at');
    }

    public function scopeUsed($query)
    {
        return $query->whereNotNull('used_at');
    }

    public function isValid(): bool
    {
        return is_null($this->used_at) && $this->expires_at->isFuture();
    }
}
