<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use  HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'first_name', 'father_name', 'grandfather_name', 'last_name',
        'gender', 'birth_date', 'nationality', 'phone', 'email', 'password',
        'address', 'id_card_type', 'id_number', 'issue_date', 'expiry_date',
        'place_of_issue', 'location_latitude', 'location_longitude',
        'role', 'owner_type', 'area_id', 'device_id',
        'registration_status', 'is_active'
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'birth_date' => 'date',
        'issue_date' => 'date',
        'expiry_date' => 'date',
        'is_active' => 'boolean',
    ];

    protected $appends = ['full_name'];

    public function getFullNameAttribute()
    {
        return trim("{$this->first_name} {$this->father_name} {$this->grandfather_name} {$this->last_name}");
    }

    // ========== العلاقات ==========

    public function area()
    {
        return $this->belongsTo(Area::class);
    }

    public function stores()
    {
        return $this->hasMany(Store::class);
    }

    public function uploadedDocuments()
    {
        return $this->hasMany(UserUploadedDocument::class);
    }

    public function devices()
    {
        return $this->hasMany(UserDevice::class);
    }

    public function supportTeam()
    {
        return $this->hasOne(SupportTeam::class);
    }

    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }

    public function orders()
    {
        return $this->hasManyThrough(Order::class, Store::class, 'user_id', 'store_id');
    }

    public function reviewsGiven()
    {
        return $this->hasMany(Review::class, 'reviewer_id');
    }

    public function reviewsReceived()
    {
        return $this->hasMany(Review::class, 'reviewee_id');
    }

    public function favorites()
    {
        return $this->hasMany(Favorite::class);
    }

    public function searchHistories()
    {
        return $this->hasMany(SearchHistory::class);
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    public function deliveries()
    {
        return $this->hasMany(Delivery::class, 'assigned_to');
    }

    // ========== طرق المساعدة ==========

    public function isAdmin()
    {
        return $this->role === 'مدير';
    }

    public function isSupport()
    {
        return $this->role === 'دعم';
    }

    public function isStoreOwner()
    {
        return $this->role === 'مالك_محل';
    }

    public function isApproved()
    {
        return $this->registration_status === 'موافق' && $this->is_active;
    }

    public function isCurrentDeviceApproved($deviceId)
    {
        return $this->devices()
            ->where('device_id', $deviceId)
            ->where('is_approved', true)
            ->exists();
    }

    public function requestDeviceApproval($deviceId, $deviceName = null)
    {
        return $this->devices()->updateOrCreate(
            ['device_id' => $deviceId],
            [
                'device_name' => $deviceName,
                'is_approved' => false,
                'last_login_at' => now(),
            ]
        );
    }


    /**
     * الحصول على محاولات التحقق الخاصة بالمستخدم
     */
    public function phoneVerifications()
    {
        return $this->hasMany(PhoneVerification::class, 'phone', 'phone');
    }

    /**
     * التحقق مما إذا كان رقم الهاتف موثقاً
     */
    public function isPhoneVerified(): bool
    {
        return !is_null($this->phone_verified_at);
    }


/**
     * العلاقة مع محاولات التحقق
     * (One to Many)
     */
    public function deviceVerificationAttempts()
    {
        return $this->hasMany(DeviceVerificationAttempt::class);
    }

    /**
     * الحصول على الأجهزة الموثوقة
     */
    public function trustedDevices()
    {
        return $this->devices()->where('is_approved', true);
    }

    /**
     * التحقق مما إذا كان الجهاز موثوقاً
     */
    public function isTrustedDevice($deviceId)
    {
        return $this->devices()
                    ->where('device_id', $deviceId)
                    ->where('is_approved', true)
                    ->exists();
    }

    /**
     * جلب صلاحيات موظف الدعم من ملف تخزين (storage/app/support-permissions/{user_id}.json)
     * يُستخدم لتخزين صلاحيات بدون تعديل قاعدة البيانات.
     */
    public function getSupportPermissions(): array
    {
        $path = storage_path('app/support-permissions/' . $this->id . '.json');
        if (! file_exists($path)) {
            return [];
        }

        $content = @file_get_contents($path);
        if (! $content) return [];

        $data = @json_decode($content, true);
        if (! is_array($data)) return [];

        return $data;
    }

    public function hasSupportPermission(string $key): bool
    {
        if ($this->isAdmin()) return true;
        if (! $this->isSupport()) return false;

        $perms = $this->getSupportPermissions();
        return ! empty($perms[$key]);
    }


}