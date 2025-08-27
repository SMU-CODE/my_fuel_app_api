<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class Verification extends Model
{
    use HasFactory;

    protected $table = 'verifications';

    protected $fillable = [
        'type',
        'identifier',
        'code',
        'token',
        'channel',
        'attempts',
        'verified_at',
        'expires_at',
        'ip_address',
        'user_agent',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'verified_at' => 'datetime',
    ];

    /**
     * Check if the provided code matches and the verification has not expired.
     */
    public function checkCode(string $code): bool
    {
        return $this->code === $code && $this->expires_at->isFuture();
    }

    /**
     * Increment the number of attempts for this verification.
     */
    public function incrementAttempts(): void
    {
        $this->increment('attempts');
    }

    /**
     * Mark the verification as verified and reset attempts.
     */
    public function markAsVerified(): void
    {
        $this->update([
            'verified_at' => Carbon::now(),
            'attempts' => 0,
        ]);
    }

    /**
     * Check if the verification has been successfully verified.
     */
    public function isVerified(): bool
    {
        return !is_null($this->verified_at);
    }
}
