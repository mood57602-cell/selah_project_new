<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PasswordResetVerification extends Model
{
    use HasFactory;

    protected $fillable = [
        'phone',
        'code',
        'attempts',
        'max_attempts',
        'total_codes_sent',
        'max_total_codes',
        'status',
        'expires_at',
        'verified_at',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'verified_at' => 'datetime',
        'attempts' => 'integer',
        'max_attempts' => 'integer',
        'total_codes_sent' => 'integer',
        'max_total_codes' => 'integer',
    ];

    /**
     * التحقق مما إذا كان الكود منتهي الصلاحية
     */
    public function isExpired(): bool
    {
        return $this->expires_at->isPast();
    }

    /**
     * التحقق مما إذا كان الكود لا يزال صالحاً للاستخدام
     */
    public function isValid(): bool
    {
        return $this->status === 'pending' && !$this->isExpired();
    }

    /**
     * التحقق مما إذا تم تجاوز عدد المحاولات
     */
    public function isMaxAttemptsReached(): bool
    {
        return $this->attempts >= $this->max_attempts;
    }

    /**
     * زيادة عدد المحاولات
     */
    public function incrementAttempts(): void
    {
        $this->increment('attempts');
        
        if ($this->isMaxAttemptsReached()) {
            $this->update(['status' => 'expired']);
        }
    }

    /**
     * التحقق مما إذا كان الهاتف محظور
     */
    public static function isPhoneBlocked(string $phone): bool
    {
        return self::where('phone', $phone)
            ->where('status', 'blocked')
            ->exists();
    }

    /**
     * الحصول على عدد الأكواد الكلية المرسلة لهذا الهاتف
     */
    public static function getTotalCodesSent(string $phone): int
    {
        $lastCode = self::where('phone', $phone)
            ->orderBy('id', 'desc')
            ->first();

        return $lastCode ? $lastCode->total_codes_sent : 0;
    }
}