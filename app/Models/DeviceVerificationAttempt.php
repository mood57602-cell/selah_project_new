<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class DeviceVerificationAttempt extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'device_id',
        'device_name',
        'verification_code',
        'ip_address',
        'attempts',
        'max_attempts',
        'status',
        'expires_at',
        'verified_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'expires_at' => 'datetime',
        'verified_at' => 'datetime',
        'attempts' => 'integer',
        'max_attempts' => 'integer',
    ];

    /**
     * العلاقة مع المستخدم
     * (Many to One)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope للطلبات المعلقة
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending')
                     ->where('expires_at', '>', now());
    }

    /**
     * Scope للطلبات منتهية الصلاحية
     */
    public function scopeExpired($query)
    {
        return $query->where('expires_at', '<=', now());
    }

    /**
     * التحقق من صلاحية الرمز
     */
    public function isValid(): bool
    {
        return $this->status === 'pending' 
               && Carbon::parse($this->expires_at)->isFuture()
               && $this->attempts < $this->max_attempts;
    }

    /**
     * زيادة عدد المحاولات
     */
    public function incrementAttempts(): void
    {
        $this->increment('attempts');
        
        if ($this->attempts >= $this->max_attempts) {
            $this->update(['status' => 'blocked']);
        }
    }

    /**
     * إنشاء رمز تحقق جديد
     */
    public static function generateCode(): string
    {
        return str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
    }

    /**
     * إنشاء محاولة تحقق جديدة
     */
    public static function createAttempt($userId, $deviceId, $deviceName = null, $ip = null): self
    {
        // إلغاء المحاولات السابقة المعلقة
        self::where('user_id', $userId)
            ->where('device_id', $deviceId)
            ->where('status', 'pending')
            ->update(['status' => 'expired']);

        return self::create([
            'user_id' => $userId,
            'device_id' => $deviceId,
            'device_name' => $deviceName,
            'verification_code' => self::generateCode(),
            'ip_address' => $ip,
            'expires_at' => now()->addMinutes(5),
            'status' => 'pending'
        ]);
    }
}