@extends('admin.layouts.master')

@section('title', 'إعدادات النظام')
@section('page-title', 'إعدادات النظام')

@php
    use App\Models\SystemSetting;
@endphp

@section('content')
<div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg border border-secondary-200 dark:border-secondary-700 overflow-hidden">
    <!-- Tabs Navigation -->
    <div class="border-b border-secondary-200 dark:border-secondary-700 overflow-x-auto">
        <nav class="flex flex-nowrap gap-1 p-2 min-w-max" id="settingsTabs">
            <button class="settings-tab active" data-tab="general">
                <i class="fas fa-cog ml-2"></i> عام
            </button>
            <button class="settings-tab" data-tab="sms">
                <i class="fas fa-sms ml-2"></i> SMS
            </button>
            <button class="settings-tab" data-tab="email">
                <i class="fas fa-envelope ml-2"></i> البريد
            </button>
            <button class="settings-tab" data-tab="payment">
                <i class="fas fa-credit-card ml-2"></i> الدفع
            </button>
            <button class="settings-tab" data-tab="app">
                <i class="fas fa-mobile-alt ml-2"></i> التطبيق
            </button>
            <button class="settings-tab" data-tab="products">
                <i class="fas fa-box ml-2"></i> المنتجات
            </button>
            <button class="settings-tab" data-tab="delivery">
                <i class="fas fa-truck ml-2"></i> التوصيل
            </button>
            <button class="settings-tab" data-tab="notifications">
                <i class="fas fa-bell ml-2"></i> الإشعارات
            </button>
            <button class="settings-tab" data-tab="system">
                <i class="fas fa-database ml-2"></i> النظام
            </button>
        </nav>
    </div>

    <!-- Tab Contents -->
    <div class="p-6">
        <!-- General Settings -->
        <div id="tab-general" class="settings-tab-content active">
            <form action="{{ route('admin.settings.general') }}" method="POST">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-secondary-700 dark:text-secondary-300 mb-2">اسم الموقع</label>
                        <input type="text" name="site_name" class="w-full px-4 py-2.5 border border-secondary-300 dark:border-secondary-600 rounded-xl focus:ring-2 focus:ring-primary-500" value="{{ old('site_name', $generalSettings['site_name']) }}">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-secondary-700 dark:text-secondary-300 mb-2">وصف الموقع</label>
                        <textarea name="site_description" class="w-full px-4 py-2.5 border border-secondary-300 dark:border-secondary-600 rounded-xl focus:ring-2 focus:ring-primary-500" rows="2">{{ old('site_description', $generalSettings['site_description']) }}</textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-secondary-700 dark:text-secondary-300 mb-2">البريد الإلكتروني للإدارة</label>
                        <input type="email" name="admin_email" class="w-full px-4 py-2.5 border border-secondary-300 dark:border-secondary-600 rounded-xl" value="{{ old('admin_email', $generalSettings['admin_email']) }}">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-secondary-700 dark:text-secondary-300 mb-2">رقم الهاتف</label>
                        <input type="text" name="phone" class="w-full px-4 py-2.5 border border-secondary-300 dark:border-secondary-600 rounded-xl" value="{{ old('phone', $generalSettings['phone']) }}">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-secondary-700 dark:text-secondary-300 mb-2">العنوان</label>
                        <textarea name="address" class="w-full px-4 py-2.5 border border-secondary-300 dark:border-secondary-600 rounded-xl" rows="2">{{ old('address', $generalSettings['address']) }}</textarea>
                    </div>
                </div>
                <div class="mt-6 pt-4 border-t border-secondary-200 dark:border-secondary-700">
                    <button type="submit" class="px-6 py-2.5 bg-primary-500 hover:bg-primary-600 text-white rounded-xl transition-all flex items-center gap-2">
                        <i class="fas fa-save"></i> حفظ الإعدادات العامة
                    </button>
                </div>
            </form>
        </div>

        <!-- SMS Settings -->
        <div id="tab-sms" class="settings-tab-content hidden">
            <form action="{{ route('admin.settings.sms') }}" method="POST">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-secondary-700 dark:text-secondary-300 mb-2">مزود خدمة SMS</label>
                        <select name="sms_provider" class="w-full px-4 py-2.5 border border-secondary-300 dark:border-secondary-600 rounded-xl">
                            <option value="twilio" {{ $generalSettings['sms_provider'] == 'twilio' ? 'selected' : '' }}>Twilio</option>
                            <option value="nexmo" {{ $generalSettings['sms_provider'] == 'nexmo' ? 'selected' : '' }}>Nexmo</option>
                            <option value="local" {{ $generalSettings['sms_provider'] == 'local' ? 'selected' : '' }}>محلي</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-secondary-700 dark:text-secondary-300 mb-2">API Key</label>
                        <input type="text" name="sms_api_key" class="w-full px-4 py-2.5 border border-secondary-300 dark:border-secondary-600 rounded-xl" value="{{ old('sms_api_key', $generalSettings['sms_api_key']) }}">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-secondary-700 dark:text-secondary-300 mb-2">API Secret</label>
                        <input type="text" name="sms_api_secret" class="w-full px-4 py-2.5 border border-secondary-300 dark:border-secondary-600 rounded-xl" value="{{ old('sms_api_secret', $generalSettings['sms_api_secret']) }}">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-secondary-700 dark:text-secondary-300 mb-2">رقم المرسل</label>
                        <input type="text" name="sms_from_number" class="w-full px-4 py-2.5 border border-secondary-300 dark:border-secondary-600 rounded-xl" value="{{ old('sms_from_number', $generalSettings['sms_from_number']) }}">
                    </div>
                </div>
                <div class="mt-6 pt-4 border-t border-secondary-200 dark:border-secondary-700">
                    <button type="submit" class="px-6 py-2.5 bg-primary-500 hover:bg-primary-600 text-white rounded-xl transition-all flex items-center gap-2">
                        <i class="fas fa-save"></i> حفظ إعدادات SMS
                    </button>
                </div>
            </form>
        </div>

        <!-- Email Settings -->
        <div id="tab-email" class="settings-tab-content hidden">
            <form action="{{ route('admin.settings.email') }}" method="POST">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-secondary-700 dark:text-secondary-300 mb-2">Mailer</label>
                        <select name="mail_mailer" class="w-full px-4 py-2.5 border border-secondary-300 dark:border-secondary-600 rounded-xl">
                            <option value="smtp" {{ $generalSettings['mail_mailer'] == 'smtp' ? 'selected' : '' }}>SMTP</option>
                            <option value="sendmail" {{ $generalSettings['mail_mailer'] == 'sendmail' ? 'selected' : '' }}>Sendmail</option>
                            <option value="mailgun" {{ $generalSettings['mail_mailer'] == 'mailgun' ? 'selected' : '' }}>Mailgun</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-secondary-700 dark:text-secondary-300 mb-2">SMTP Host</label>
                        <input type="text" name="mail_host" class="w-full px-4 py-2.5 border border-secondary-300 dark:border-secondary-600 rounded-xl" value="{{ old('mail_host', $generalSettings['mail_host']) }}">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-secondary-700 dark:text-secondary-300 mb-2">SMTP Port</label>
                        <input type="number" name="mail_port" class="w-full px-4 py-2.5 border border-secondary-300 dark:border-secondary-600 rounded-xl" value="{{ old('mail_port', $generalSettings['mail_port']) }}">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-secondary-700 dark:text-secondary-300 mb-2">SMTP Username</label>
                        <input type="text" name="mail_username" class="w-full px-4 py-2.5 border border-secondary-300 dark:border-secondary-600 rounded-xl" value="{{ old('mail_username', $generalSettings['mail_username']) }}">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-secondary-700 dark:text-secondary-300 mb-2">SMTP Password</label>
                        <input type="password" name="mail_password" class="w-full px-4 py-2.5 border border-secondary-300 dark:border-secondary-600 rounded-xl" value="{{ old('mail_password', $generalSettings['mail_password']) }}">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-secondary-700 dark:text-secondary-300 mb-2">Encryption</label>
                        <select name="mail_encryption" class="w-full px-4 py-2.5 border border-secondary-300 dark:border-secondary-600 rounded-xl">
                            <option value="tls" {{ $generalSettings['mail_encryption'] == 'tls' ? 'selected' : '' }}>TLS</option>
                            <option value="ssl" {{ $generalSettings['mail_encryption'] == 'ssl' ? 'selected' : '' }}>SSL</option>
                            <option value="" {{ $generalSettings['mail_encryption'] == '' ? 'selected' : '' }}>بدون</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-secondary-700 dark:text-secondary-300 mb-2">From Address</label>
                        <input type="email" name="mail_from_address" class="w-full px-4 py-2.5 border border-secondary-300 dark:border-secondary-600 rounded-xl" value="{{ old('mail_from_address', $generalSettings['mail_from_address']) }}">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-secondary-700 dark:text-secondary-300 mb-2">From Name</label>
                        <input type="text" name="mail_from_name" class="w-full px-4 py-2.5 border border-secondary-300 dark:border-secondary-600 rounded-xl" value="{{ old('mail_from_name', $generalSettings['mail_from_name']) }}">
                    </div>
                </div>
                <div class="mt-6 pt-4 border-t border-secondary-200 dark:border-secondary-700">
                    <button type="submit" class="px-6 py-2.5 bg-primary-500 hover:bg-primary-600 text-white rounded-xl transition-all flex items-center gap-2">
                        <i class="fas fa-save"></i> حفظ إعدادات البريد
                    </button>
                </div>
            </form>
        </div>

        <!-- Payment Settings -->
        <div id="tab-payment" class="settings-tab-content hidden">
            <form action="{{ route('admin.settings.payment') }}" method="POST">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-secondary-700 dark:text-secondary-300 mb-2">العملة</label>
                        <input type="text" name="currency" class="w-full px-4 py-2.5 border border-secondary-300 dark:border-secondary-600 rounded-xl" value="{{ old('currency', $generalSettings['currency']) }}" maxlength="3">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-secondary-700 dark:text-secondary-300 mb-2">رمز العملة</label>
                        <input type="text" name="currency_symbol" class="w-full px-4 py-2.5 border border-secondary-300 dark:border-secondary-600 rounded-xl" value="{{ old('currency_symbol', $generalSettings['currency_symbol']) }}">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-secondary-700 dark:text-secondary-300 mb-2">نسبة الضريبة (%)</label>
                        <input type="number" step="0.01" name="tax_rate" class="w-full px-4 py-2.5 border border-secondary-300 dark:border-secondary-600 rounded-xl" value="{{ old('tax_rate', $generalSettings['tax_rate']) }}">
                    </div>
                    <div class="space-y-3 pt-4">
                        <label class="flex items-center gap-3 cursor-pointer">
                            <input type="checkbox" name="enable_cod" value="1" {{ $generalSettings['enable_cod'] ? 'checked' : '' }} class="w-5 h-5 rounded border-secondary-300 text-primary-500">
                            <span>تفعيل الدفع عند الاستلام</span>
                        </label>
                        <label class="flex items-center gap-3 cursor-pointer">
                            <input type="checkbox" name="enable_credit_card" value="1" {{ $generalSettings['enable_credit_card'] ? 'checked' : '' }} class="w-5 h-5 rounded border-secondary-300 text-primary-500">
                            <span>تفعيل الدفع بالبطاقة</span>
                        </label>
                        <label class="flex items-center gap-3 cursor-pointer">
                            <input type="checkbox" name="enable_bank_transfer" value="1" {{ $generalSettings['enable_bank_transfer'] ? 'checked' : '' }} class="w-5 h-5 rounded border-secondary-300 text-primary-500">
                            <span>تفعيل التحويل البنكي</span>
                        </label>
                    </div>
                </div>
                <div class="mt-6 pt-4 border-t border-secondary-200 dark:border-secondary-700">
                    <button type="submit" class="px-6 py-2.5 bg-primary-500 hover:bg-primary-600 text-white rounded-xl transition-all flex items-center gap-2">
                        <i class="fas fa-save"></i> حفظ إعدادات الدفع
                    </button>
                </div>
            </form>
        </div>

        <!-- App Settings -->
        <div id="tab-app" class="settings-tab-content hidden">
            <form action="{{ route('admin.settings.app') }}" method="POST">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-secondary-700 dark:text-secondary-300 mb-2">الحد الأدنى لإصدار Android</label>
                        <input type="text" name="min_version_android" class="w-full px-4 py-2.5 border border-secondary-300 dark:border-secondary-600 rounded-xl" value="{{ old('min_version_android', $generalSettings['min_version_android']) }}">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-secondary-700 dark:text-secondary-300 mb-2">الحد الأدنى لإصدار iOS</label>
                        <input type="text" name="min_version_ios" class="w-full px-4 py-2.5 border border-secondary-300 dark:border-secondary-600 rounded-xl" value="{{ old('min_version_ios', $generalSettings['min_version_ios']) }}">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-secondary-700 dark:text-secondary-300 mb-2">أحدث إصدار Android</label>
                        <input type="text" name="latest_version_android" class="w-full px-4 py-2.5 border border-secondary-300 dark:border-secondary-600 rounded-xl" value="{{ old('latest_version_android', $generalSettings['latest_version_android']) }}">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-secondary-700 dark:text-secondary-300 mb-2">أحدث إصدار iOS</label>
                        <input type="text" name="latest_version_ios" class="w-full px-4 py-2.5 border border-secondary-300 dark:border-secondary-600 rounded-xl" value="{{ old('latest_version_ios', $generalSettings['latest_version_ios']) }}">
                    </div>
                    <div>
                        <label class="flex items-center gap-3 cursor-pointer">
                            <input type="checkbox" name="force_update" value="1" {{ $generalSettings['force_update'] ? 'checked' : '' }} class="w-5 h-5 rounded border-secondary-300 text-primary-500">
                            <span>إجبار التحديث</span>
                        </label>
                    </div>
                    <div>
                        <label class="flex items-center gap-3 cursor-pointer">
                            <input type="checkbox" name="maintenance_mode" value="1" {{ $generalSettings['maintenance_mode'] ? 'checked' : '' }} class="w-5 h-5 rounded border-secondary-300 text-primary-500">
                            <span>وضع الصيانة</span>
                        </label>
                    </div>
                </div>
                <div class="mt-6 pt-4 border-t border-secondary-200 dark:border-secondary-700">
                    <button type="submit" class="px-6 py-2.5 bg-primary-500 hover:bg-primary-600 text-white rounded-xl transition-all flex items-center gap-2">
                        <i class="fas fa-save"></i> حفظ إعدادات التطبيق
                    </button>
                </div>
            </form>
        </div>

        <!-- Product Prices Settings -->
        <div id="tab-products" class="settings-tab-content hidden">
            <form action="{{ route('admin.settings.product-prices') }}" method="POST">
                @csrf
                <div class="bg-secondary-50 dark:bg-secondary-700/30 rounded-xl p-5 mb-4">
                    <h5 class="font-bold text-secondary-800 dark:text-white mb-3">أسعار المنتجات بالوزن</h5>
                    <p class="text-secondary-500 text-sm mb-4">تحديد أسعار المنتجات التي تُباع بالوزن (مثل البهارات، الحليب، اللحوم)</p>
                    
                    <div id="product-prices-container" class="space-y-3">
                        @php
                            $productPrices = json_decode($generalSettings['product_prices_by_weight'], true) ?: [];
                        @endphp
                        @foreach($productPrices as $index => $product)
                        <div class="product-price-row grid grid-cols-1 sm:grid-cols-4 gap-3 items-center">
                            <input type="text" name="product_prices[{{ $index }}][name]" class="px-4 py-2 border border-secondary-300 rounded-xl" placeholder="اسم المنتج" value="{{ $product['name'] ?? '' }}" required>
                            <input type="number" step="0.01" name="product_prices[{{ $index }}][price_per_kg]" class="px-4 py-2 border border-secondary-300 rounded-xl" placeholder="سعر الكيلو" value="{{ $product['price_per_kg'] ?? '' }}" required>
                            <input type="number" step="0.01" name="product_prices[{{ $index }}][price_per_half_kg]" class="px-4 py-2 border border-secondary-300 rounded-xl" placeholder="سعر نصف الكيلو" value="{{ $product['price_per_half_kg'] ?? '' }}">
                            <button type="button" class="remove-product-price px-4 py-2 bg-rose-100 text-rose-600 rounded-xl hover:bg-rose-500 hover:text-white transition-all">
                                <i class="fas fa-trash"></i> حذف
                            </button>
                        </div>
                        @endforeach
                    </div>
                    <button type="button" id="add-product-price" class="mt-3 px-4 py-2 bg-secondary-200 text-secondary-700 rounded-xl hover:bg-secondary-300 transition-all flex items-center gap-2">
                        <i class="fas fa-plus"></i> إضافة منتج
                    </button>
                </div>
                <div class="mt-6 pt-4 border-t border-secondary-200 dark:border-secondary-700">
                    <button type="submit" class="px-6 py-2.5 bg-primary-500 hover:bg-primary-600 text-white rounded-xl transition-all flex items-center gap-2">
                        <i class="fas fa-save"></i> حفظ أسعار المنتجات
                    </button>
                </div>
            </form>
        </div>

        <!-- Delivery Settings -->
        <div id="tab-delivery" class="settings-tab-content hidden">
            <form action="{{ route('admin.settings.delivery-prices') }}" method="POST">
                @csrf
                <div class="bg-secondary-50 dark:bg-secondary-700/30 rounded-xl p-5">
                    <h5 class="font-bold text-secondary-800 dark:text-white mb-3">أسعار التوصيل</h5>
                    <p class="text-secondary-500 text-sm mb-4">تحديد أسعار التوصيل بناءً على المسافة بالكيلومتر</p>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-secondary-700 dark:text-secondary-300 mb-2">سعر الكيلومتر الواحد (ر.ي)</label>
                            <input type="number" step="0.01" name="delivery_price_per_km" class="w-full px-4 py-2.5 border border-secondary-300 rounded-xl" value="{{ old('delivery_price_per_km', $generalSettings['delivery_price_per_km']) }}" required>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-secondary-700 dark:text-secondary-300 mb-2">رسوم التوصيل الأساسية (ر.ي)</label>
                            <input type="number" step="0.01" name="delivery_base_fee" class="w-full px-4 py-2.5 border border-secondary-300 rounded-xl" value="{{ old('delivery_base_fee', $generalSettings['delivery_base_fee']) }}">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-secondary-700 dark:text-secondary-300 mb-2">حد التوصيل المجاني (ر.ي)</label>
                            <input type="number" step="0.01" name="delivery_free_threshold" class="w-full px-4 py-2.5 border border-secondary-300 rounded-xl" value="{{ old('delivery_free_threshold', $generalSettings['delivery_free_threshold']) }}">
                            <p class="text-secondary-400 text-xs mt-1">إذا تجاوز إجمالي الطلب هذا المبلغ، يكون التوصيل مجانياً</p>
                        </div>
                    </div>
                </div>
                <div class="mt-6 pt-4 border-t border-secondary-200 dark:border-secondary-700">
                    <button type="submit" class="px-6 py-2.5 bg-primary-500 hover:bg-primary-600 text-white rounded-xl transition-all flex items-center gap-2">
                        <i class="fas fa-save"></i> حفظ أسعار التوصيل
                    </button>
                </div>
            </form>
        </div>

        <!-- Notifications Settings -->
        <div id="tab-notifications" class="settings-tab-content hidden">
            <form action="{{ route('admin.settings.notifications') }}" method="POST">
                @csrf
                <div class="space-y-6">
                    <div class="bg-secondary-50 dark:bg-secondary-700/30 rounded-xl p-5">
                        <h5 class="font-bold text-secondary-800 dark:text-white mb-3 flex items-center gap-2">
                            <i class="fas fa-bell text-primary-500"></i>
                            إعدادات الإشعارات
                        </h5>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="flex items-center gap-3 cursor-pointer mb-3">
                                    <input type="checkbox" name="notify_new_order" value="1" {{ SystemSetting::getValue('notify_new_order', true) ? 'checked' : '' }} class="w-5 h-5 rounded border-secondary-300 text-primary-500">
                                    <span>إشعارات الطلبات الجديدة</span>
                                </label>
                                <label class="flex items-center gap-3 cursor-pointer mb-3">
                                    <input type="checkbox" name="notify_order_status" value="1" {{ SystemSetting::getValue('notify_order_status', true) ? 'checked' : '' }} class="w-5 h-5 rounded border-secondary-300 text-primary-500">
                                    <span>إشعارات تغيير حالة الطلب</span>
                                </label>
                                <label class="flex items-center gap-3 cursor-pointer mb-3">
                                    <input type="checkbox" name="notify_new_user" value="1" {{ SystemSetting::getValue('notify_new_user', true) ? 'checked' : '' }} class="w-5 h-5 rounded border-secondary-300 text-primary-500">
                                    <span>إشعارات المستخدمين الجدد</span>
                                </label>
                                <label class="flex items-center gap-3 cursor-pointer">
                                    <input type="checkbox" name="notify_new_store" value="1" {{ SystemSetting::getValue('notify_new_store', true) ? 'checked' : '' }} class="w-5 h-5 rounded border-secondary-300 text-primary-500">
                                    <span>إشعارات المحلات الجديدة</span>
                                </label>
                            </div>
                            <div>
                                <label class="flex items-center gap-3 cursor-pointer mb-3">
                                    <input type="checkbox" name="notify_payment" value="1" {{ SystemSetting::getValue('notify_payment', true) ? 'checked' : '' }} class="w-5 h-5 rounded border-secondary-300 text-primary-500">
                                    <span>إشعارات المدفوعات</span>
                                </label>
                                <label class="flex items-center gap-3 cursor-pointer mb-3">
                                    <input type="checkbox" name="notify_delivery" value="1" {{ SystemSetting::getValue('notify_delivery', true) ? 'checked' : '' }} class="w-5 h-5 rounded border-secondary-300 text-primary-500">
                                    <span>إشعارات التوصيل</span>
                                </label>
                                <label class="flex items-center gap-3 cursor-pointer">
                                    <input type="checkbox" name="notify_low_stock" value="1" {{ SystemSetting::getValue('notify_low_stock', true) ? 'checked' : '' }} class="w-5 h-5 rounded border-secondary-300 text-primary-500">
                                    <span>إشعارات انخفاض المخزون</span>
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="bg-secondary-50 dark:bg-secondary-700/30 rounded-xl p-5">
                        <h5 class="font-bold text-secondary-800 dark:text-white mb-3 flex items-center gap-2">
                            <i class="fas fa-envelope text-primary-500"></i>
                            إعدادات البريد للإشعارات
                        </h5>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-semibold text-secondary-700 mb-2">البريد الإلكتروني للإشعارات</label>
                                <input type="email" name="notification_email" class="w-full px-4 py-2.5 border border-secondary-300 rounded-xl" value="{{ old('notification_email', SystemSetting::getValue('notification_email', config('mail.from.address'))) }}">
                                <p class="text-secondary-400 text-xs mt-1">سيتم إرسال نسخ من الإشعارات الهامة إلى هذا البريد</p>
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-secondary-700 mb-2">إرسال إشعارات البريد</label>
                                <label class="flex items-center gap-3 cursor-pointer mt-2">
                                    <input type="checkbox" name="enable_email_notifications" value="1" {{ SystemSetting::getValue('enable_email_notifications', true) ? 'checked' : '' }} class="w-5 h-5 rounded border-secondary-300 text-primary-500">
                                    <span>تفعيل إرسال الإشعارات عبر البريد الإلكتروني</span>
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="bg-secondary-50 dark:bg-secondary-700/30 rounded-xl p-5">
                        <h5 class="font-bold text-secondary-800 dark:text-white mb-3 flex items-center gap-2">
                            <i class="fas fa-mobile-alt text-primary-500"></i>
                            إعدادات SMS للإشعارات
                        </h5>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-semibold text-secondary-700 mb-2">رقم الهاتف للإشعارات</label>
                                <input type="text" name="notification_phone" class="w-full px-4 py-2.5 border border-secondary-300 rounded-xl" value="{{ old('notification_phone', SystemSetting::getValue('notification_phone')) }}">
                            </div>
                            <div>
                                <label class="flex items-center gap-3 cursor-pointer mt-2">
                                    <input type="checkbox" name="enable_sms_notifications" value="1" {{ SystemSetting::getValue('enable_sms_notifications', false) ? 'checked' : '' }} class="w-5 h-5 rounded border-secondary-300 text-primary-500">
                                    <span>تفعيل إرسال الإشعارات عبر SMS</span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mt-6 pt-4 border-t border-secondary-200 dark:border-secondary-700">
                    <button type="submit" class="px-6 py-2.5 bg-primary-500 hover:bg-primary-600 text-white rounded-xl transition-all flex items-center gap-2">
                        <i class="fas fa-save"></i> حفظ إعدادات الإشعارات
                    </button>
                </div>
            </form>
        </div>

        <!-- System Maintenance -->
        <div id="tab-system" class="settings-tab-content hidden">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Backup Card -->
                <div class="bg-gradient-to-br from-info-500 to-info-600 rounded-2xl p-6 text-white">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
                            <i class="fas fa-database text-xl"></i>
                        </div>
                        <div>
                            <h5 class="font-bold">النسخ الاحتياطي</h5>
                            <p class="text-white/80 text-sm">إنشاء نسخة احتياطية من قاعدة البيانات وجميع الملفات</p>
                        </div>
                    </div>
                    <form action="{{ route('admin.settings.backup') }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full px-4 py-2.5 bg-white/20 hover:bg-white/30 text-white rounded-xl transition-all" onclick="return confirm('هل أنت متأكد من إنشاء نسخة احتياطية؟')">
                            <i class="fas fa-database ml-2"></i> إنشاء نسخة احتياطية
                        </button>
                    </form>
                </div>

                <!-- Clear Cache Card -->
                <div class="bg-gradient-to-br from-amber-500 to-amber-600 rounded-2xl p-6 text-white">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
                            <i class="fas fa-broom text-xl"></i>
                        </div>
                        <div>
                            <h5 class="font-bold">مسح الذاكرة المؤقتة</h5>
                            <p class="text-white/80 text-sm">مسح جميع ملفات الكاش وذاكرة التخزين المؤقت</p>
                        </div>
                    </div>
                    <form action="{{ route('admin.settings.clear-cache') }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full px-4 py-2.5 bg-white/20 hover:bg-white/30 text-white rounded-xl transition-all" onclick="return confirm('هل أنت متأكد من مسح الذاكرة المؤقتة؟')">
                            <i class="fas fa-broom ml-2"></i> مسح الذاكرة المؤقتة
                        </button>
                    </form>
                </div>
            </div>

            <!-- System Info -->
            <div class="mt-6 bg-secondary-50 dark:bg-secondary-700/30 rounded-xl p-6">
                <h5 class="font-bold text-secondary-800 dark:text-white mb-4 flex items-center gap-2">
                    <i class="fas fa-info-circle"></i> معلومات النظام
                </h5>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="flex justify-between py-2 border-b border-secondary-200">
                        <span class="text-secondary-500">إصدار Laravel</span>
                        <span class="font-semibold">{{ app()->version() }}</span>
                    </div>
                    <div class="flex justify-between py-2 border-b border-secondary-200">
                        <span class="text-secondary-500">إصدار PHP</span>
                        <span class="font-semibold">{{ phpversion() }}</span>
                    </div>
                    <div class="flex justify-between py-2 border-b border-secondary-200">
                        <span class="text-secondary-500">قاعدة البيانات</span>
                        <span class="font-semibold">{{ DB::connection()->getDriverName() }} - {{ DB::connection()->getDatabaseName() }}</span>
                    </div>
                    <div class="flex justify-between py-2 border-b border-secondary-200">
                        <span class="text-secondary-500">الوقت الحالي</span>
                        <span class="font-semibold">{{ now()->format('Y-m-d H:i:s') }}</span>
                    </div>
                    <div class="flex justify-between py-2">
                        <span class="text-secondary-500">المنطقة الزمنية</span>
                        <span class="font-semibold">{{ config('app.timezone') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.settings-tab {
    padding: 10px 20px;
    border-radius: 12px;
    font-weight: 500;
    color: #64748b;
    transition: all 0.3s;
    cursor: pointer;
}
.settings-tab:hover {
    background: #f1f5f9;
}
.dark .settings-tab:hover {
    background: #334155;
}
.settings-tab.active {
    background: #6366f1;
    color: white;
}
.settings-tab-content {
    display: none;
}
.settings-tab-content.active {
    display: block;
    animation: fadeIn 0.3s ease-out;
}
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // ======================================
    // Tab switching - حل مشكلة التنقل بين التابات
    // ======================================
    $('.settings-tab').on('click', function() {
        // الحصول على معرف التاب المطلوب
        const tabId = $(this).data('tab');
        
        // إزالة الكلاس active من جميع الأزرار والمحتويات
        $('.settings-tab').removeClass('active');
        $('.settings-tab-content').removeClass('active');
        
        // إضافة الكلاس active للزر الحالي والمحتوى المرتبط به
        $(this).addClass('active');
        $('#tab-' + tabId).addClass('active');
    });
    
    // ======================================
    // Product prices dynamic rows
    // ======================================
    $('#add-product-price').click(function() {
        var index = $('.product-price-row').length;
        var html = `
            <div class="product-price-row grid grid-cols-1 sm:grid-cols-4 gap-3 items-center">
                <input type="text" name="product_prices[${index}][name]" class="px-4 py-2 border border-secondary-300 rounded-xl" placeholder="اسم المنتج" required>
                <input type="number" step="0.01" name="product_prices[${index}][price_per_kg]" class="px-4 py-2 border border-secondary-300 rounded-xl" placeholder="سعر الكيلو" required>
                <input type="number" step="0.01" name="product_prices[${index}][price_per_half_kg]" class="px-4 py-2 border border-secondary-300 rounded-xl" placeholder="سعر نصف الكيلو">
                <button type="button" class="remove-product-price px-4 py-2 bg-rose-100 text-rose-600 rounded-xl hover:bg-rose-500 hover:text-white transition-all">
                    <i class="fas fa-trash"></i> حذف
                </button>
            </div>
        `;
        $('#product-prices-container').append(html);
    });
    
    $(document).on('click', '.remove-product-price', function() {
        $(this).closest('.product-price-row').remove();
    });
    
    // ======================================
    // Fix for product prices dynamic rows indexing on submit
    // ======================================
    $('form').on('submit', function() {
        $('.product-price-row').each(function(index) {
            $(this).find('input[name^="product_prices["]').each(function() {
                var name = $(this).attr('name');
                var newName = name.replace(/product_prices\[\d+\]/, 'product_prices[' + index + ']');
                $(this).attr('name', newName);
            });
        });
    });
});
</script>
@endpush