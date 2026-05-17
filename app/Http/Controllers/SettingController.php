<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SystemSetting;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Auth;

class SettingController extends Controller
{
    /**
     * عرض صفحة الإعدادات
     */
    public function index()
    {
        $settings = SystemSetting::orderBy('group')->orderBy('key')->get();
        $settingsByGroup = $settings->groupBy('group');
        
        // تمرير القيم للـ view
        $generalSettings = [
            'site_name' => SystemSetting::getValue('site_name', config('app.name')),
            'site_description' => SystemSetting::getValue('site_description'),
            'admin_email' => SystemSetting::getValue('admin_email'),
            'phone' => SystemSetting::getValue('phone'),
            'address' => SystemSetting::getValue('address'),
            'sms_provider' => SystemSetting::getValue('sms_provider'),
            'sms_api_key' => SystemSetting::getValue('sms_api_key'),
            'sms_api_secret' => SystemSetting::getValue('sms_api_secret'),
            'sms_from_number' => SystemSetting::getValue('sms_from_number'),
            'mail_mailer' => SystemSetting::getValue('mail_mailer'),
            'mail_host' => SystemSetting::getValue('mail_host'),
            'mail_port' => SystemSetting::getValue('mail_port'),
            'mail_username' => SystemSetting::getValue('mail_username'),
            'mail_password' => SystemSetting::getValue('mail_password'),
            'mail_encryption' => SystemSetting::getValue('mail_encryption'),
            'mail_from_address' => SystemSetting::getValue('mail_from_address'),
            'mail_from_name' => SystemSetting::getValue('mail_from_name'),
            'currency' => SystemSetting::getValue('currency', 'YER'),
            'currency_symbol' => SystemSetting::getValue('currency_symbol', 'ريال'),
            'tax_rate' => SystemSetting::getValue('tax_rate', 0),
            'enable_cod' => SystemSetting::getValue('enable_cod', true),
            'enable_credit_card' => SystemSetting::getValue('enable_credit_card', false),
            'enable_bank_transfer' => SystemSetting::getValue('enable_bank_transfer', false),
            'min_version_android' => SystemSetting::getValue('min_version_android', '1.0.0'),
            'min_version_ios' => SystemSetting::getValue('min_version_ios', '1.0.0'),
            'latest_version_android' => SystemSetting::getValue('latest_version_android', '1.0.0'),
            'latest_version_ios' => SystemSetting::getValue('latest_version_ios', '1.0.0'),
            'force_update' => SystemSetting::getValue('force_update', false),
            'maintenance_mode' => SystemSetting::getValue('maintenance_mode', false),
            'product_prices_by_weight' => SystemSetting::getValue('product_prices_by_weight', '[]'),
            'delivery_price_per_km' => SystemSetting::getValue('delivery_price_per_km', '1.00'),
            'delivery_base_fee' => SystemSetting::getValue('delivery_base_fee', '5.00'),
            'delivery_free_threshold' => SystemSetting::getValue('delivery_free_threshold', '50.00'),
        ];
        
        return view('admin.settings.index', compact('settingsByGroup', 'generalSettings'));
    }

    /**
     * تحديث الإعدادات العامة
     */
    public function updateGeneral(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'site_name' => 'required|string|max:255',
            'site_description' => 'nullable|string',
            'admin_email' => 'nullable|email',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // تحديث الإعدادات
        foreach ($request->except('_token') as $key => $value) {
            SystemSetting::updateOrCreate(
                ['key' => $key],
                ['value' => $value, 'group' => 'general', 'type' => 'نص']
            );
        }

        // مسح ذاكرة التخزين المؤقت
        Cache::forget('system_settings');

        ActivityLog::log(auth()->user(), 'settings_updated', "تم تحديث الإعدادات العامة", 'settings', null, ['group' => 'general']);

        return redirect()->back()->with('success', 'تم تحديث الإعدادات العامة بنجاح');
    }


    /**
     * تحديث إعدادات الإشعارات
     */
    public function updateNotifications(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'notification_email' => 'nullable|email',
            'notification_phone' => 'nullable|string',
            'notify_new_order' => 'boolean',
            'notify_order_status' => 'boolean',
            'notify_new_user' => 'boolean',
            'notify_new_store' => 'boolean',
            'notify_payment' => 'boolean',
            'notify_delivery' => 'boolean',
            'notify_low_stock' => 'boolean',
            'enable_email_notifications' => 'boolean',
            'enable_sms_notifications' => 'boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $settings = [
            'notification_email', 'notification_phone',
            'notify_new_order', 'notify_order_status', 'notify_new_user',
            'notify_new_store', 'notify_payment', 'notify_delivery', 'notify_low_stock',
            'enable_email_notifications', 'enable_sms_notifications'
        ];

        foreach ($settings as $key) {
            $value = $request->has($key) ? ($request->input($key) === '1' ? true : $request->input($key)) : false;
            SystemSetting::updateOrCreate(
                ['key' => $key],
                ['value' => $value, 'group' => 'notifications', 'type' => in_array($key, $settings) && !in_array($key, ['notification_email', 'notification_phone']) ? 'قيمة_منطقية' : 'نص']
            );
        }

        Cache::forget('system_settings');

        ActivityLog::log(auth()->user(), 'settings_updated', "تم تحديث إعدادات الإشعارات", 'settings', null, ['group' => 'notifications']);

        return redirect()->back()->with('success', 'تم تحديث إعدادات الإشعارات بنجاح');
    }

    /**
     * تحديث إعدادات SMS
     */
    public function updateSMS(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'sms_provider' => 'required|in:twilio,nexmo,local',
            'sms_api_key' => 'required_if:sms_provider,twilio,nexmo|string',
            'sms_api_secret' => 'required_if:sms_provider,twilio,nexmo|string',
            'sms_from_number' => 'required_if:sms_provider,twilio,nexmo|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        foreach ($request->except('_token') as $key => $value) {
            SystemSetting::updateOrCreate(
                ['key' => $key],
                ['value' => $value, 'group' => 'sms', 'type' => 'نص']
            );
        }

        Cache::forget('system_settings');

        ActivityLog::log(auth()->user(), 'settings_updated', "تم تحديث إعدادات SMS", 'settings', null, ['group' => 'sms']);

        return redirect()->back()->with('success', 'تم تحديث إعدادات SMS بنجاح');
    }

    /**
     * تحديث إعدادات البريد الإلكتروني
     */
    public function updateEmail(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'mail_mailer' => 'required|in:smtp,sendmail,mailgun',
            'mail_host' => 'required_if:mail_mailer,smtp|string',
            'mail_port' => 'required_if:mail_mailer,smtp|numeric',
            'mail_username' => 'nullable|string',
            'mail_password' => 'nullable|string',
            'mail_encryption' => 'nullable|in:tls,ssl',
            'mail_from_address' => 'required|email',
            'mail_from_name' => 'required|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        foreach ($request->except('_token') as $key => $value) {
            SystemSetting::updateOrCreate(
                ['key' => $key],
                ['value' => $value, 'group' => 'email', 'type' => 'نص']
            );
        }

        Cache::forget('system_settings');

        ActivityLog::log(auth()->user(), 'settings_updated', "تم تحديث إعدادات البريد الإلكتروني", 'settings', null, ['group' => 'email']);

        return redirect()->back()->with('success', 'تم تحديث إعدادات البريد الإلكتروني بنجاح');
    }

    /**
     * تحديث إعدادات الدفع
     */
    public function updatePayment(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'currency' => 'required|string|size:3',
            'currency_symbol' => 'required|string|max:10',
            'tax_rate' => 'required|numeric|min:0|max:100',
            'enable_cod' => 'boolean',
            'enable_credit_card' => 'boolean',
            'enable_bank_transfer' => 'boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        foreach ($request->except('_token') as $key => $value) {
            $type = in_array($key, ['tax_rate']) ? 'رقم' : 'نص';
            SystemSetting::updateOrCreate(
                ['key' => $key],
                ['value' => $value, 'group' => 'payment', 'type' => $type]
            );
        }

        Cache::forget('system_settings');

        ActivityLog::log(auth()->user(), 'settings_updated', "تم تحديث إعدادات الدفع", 'settings', null, ['group' => 'payment']);

        return redirect()->back()->with('success', 'تم تحديث إعدادات الدفع بنجاح');
    }

    /**
     * تحديث إعدادات التطبيق
     */
    public function updateApp(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'min_version_android' => 'required|string',
            'min_version_ios' => 'required|string',
            'latest_version_android' => 'required|string',
            'latest_version_ios' => 'required|string',
            'force_update' => 'boolean',
            'maintenance_mode' => 'boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        foreach ($request->except('_token') as $key => $value) {
            SystemSetting::updateOrCreate(
                ['key' => $key],
                ['value' => $value, 'group' => 'app', 'type' => in_array($key, ['force_update', 'maintenance_mode']) ? 'قيمة_منطقية' : 'نص']
            );
        }

        Cache::forget('system_settings');

        ActivityLog::log(auth()->user(), 'settings_updated', "تم تحديث إعدادات التطبيق", 'settings', null, ['group' => 'app']);

        return redirect()->back()->with('success', 'تم تحديث إعدادات التطبيق بنجاح');
    }

    /**
     * تحديث إعدادات أسعار المنتجات بالوزن
     */
    public function updateProductPrices(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'product_prices' => 'nullable|array',
            'product_prices.*.name' => 'required|string|max:255',
            'product_prices.*.price_per_kg' => 'required|numeric|min:0',
            'product_prices.*.price_per_half_kg' => 'nullable|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $productPrices = $request->input('product_prices', []);
        SystemSetting::updateOrCreate(
            ['key' => 'product_prices_by_weight'],
            ['value' => json_encode($productPrices), 'group' => 'products', 'type' => 'json']
        );

        Cache::forget('system_settings');

        ActivityLog::log(auth()->user(), 'settings_updated', "تم تحديث أسعار المنتجات بالوزن", 'settings', null, ['group' => 'products']);

        return redirect()->back()->with('success', 'تم تحديث أسعار المنتجات بالوزن بنجاح');
    }

    /**
     * تحديث إعدادات أسعار التوصيل
     */
    public function updateDeliveryPrices(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'delivery_price_per_km' => 'required|numeric|min:0',
            'delivery_base_fee' => 'nullable|numeric|min:0',
            'delivery_free_threshold' => 'nullable|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        foreach ($request->except('_token') as $key => $value) {
            SystemSetting::updateOrCreate(
                ['key' => $key],
                ['value' => $value, 'group' => 'delivery', 'type' => 'رقم']
            );
        }

        Cache::forget('system_settings');

        ActivityLog::log(auth()->user(), 'settings_updated', "تم تحديث أسعار التوصيل", 'settings', null, ['group' => 'delivery']);

        return redirect()->back()->with('success', 'تم تحديث أسعار التوصيل بنجاح');
    }

    /**
     * إنشاء نسخة احتياطية
     */
    public function backupDatabase()
    {
        try {
            Artisan::call('backup:run --only-db');
            
            ActivityLog::log(auth()->user(), 'backup_created', "تم إنشاء نسخة احتياطية من قاعدة البيانات", 'system', null);
            
            return redirect()->back()->with('success', 'تم إنشاء نسخة احتياطية بنجاح');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'حدث خطأ أثناء إنشاء النسخة الاحتياطية: ' . $e->getMessage());
        }
    }

    /**
     * مسح ذاكرة التخزين المؤقت
     */
    public function clearCache()
    {
        try {
            Artisan::call('cache:clear');
            Artisan::call('config:clear');
            Artisan::call('view:clear');
            Artisan::call('route:clear');
            
            // مسح ذاكرة التخزين المؤقت للإعدادات
            Cache::forget('system_settings');
            
            ActivityLog::log(auth()->user(), 'cache_cleared', "تم مسح ذاكرة التخزين المؤقت للنظام", 'system', null);
            
            return redirect()->back()->with('success', 'تم مسح ذاكرة التخزين المؤقت بنجاح');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'حدث خطأ أثناء مسح الذاكرة المؤقتة: ' . $e->getMessage());
        }
    }

    /**
     * الحصول على إعداد نظام معين (API)
     */
    public function getSetting($key)
    {
        $value = SystemSetting::getValue($key);
        return response()->json(['key' => $key, 'value' => $value]);
    }

    /**
     * تحديث إعداد نظام معين (API)
     */
    public function updateSetting(Request $request, $key)
    {
        $validator = Validator::make($request->all(), [
            'value' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        SystemSetting::updateOrCreate(
            ['key' => $key],
            ['value' => $request->value, 'group' => 'api', 'type' => 'نص']
        );

        Cache::forget('system_settings');

        return response()->json(['success' => true, 'message' => 'تم تحديث الإعداد بنجاح']);
    }
}