@extends('admin.layouts.master')

@section('title', 'تفاصيل موظف الدعم')
@section('page-title', 'تفاصيل موظف الدعم')

@section('page-actions')
<div class="flex gap-2">
    <a href="{{ route('admin.support-teams.edit', $team->id) }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-amber-500 hover:bg-amber-600 text-white rounded-xl transition-all duration-300">
        <i class="fas fa-edit"></i>
        تعديل
    </a>
    <a href="{{ route('admin.support-teams.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-secondary-200 dark:bg-secondary-700 text-secondary-700 dark:text-secondary-300 rounded-xl hover:bg-secondary-300 transition-all duration-300">
        <i class="fas fa-arrow-right"></i>
        العودة للقائمة
    </a>
</div>
@endsection

@section('content')
<div class="max-w-5xl mx-auto">
    <!-- Profile Header -->
    <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg overflow-hidden mb-6">
        <div class="h-32 bg-gradient-to-r from-primary-500 to-primary-600 relative">
            <div class="absolute -bottom-12 right-6">
                <div class="w-24 h-24 rounded-2xl flex items-center justify-center text-3xl font-bold text-white shadow-lg" style="background: linear-gradient(135deg, {{ rand_color() }}, {{ rand_color() }})">
                    {{ strtoupper(substr(optional($team->user)->full_name ?? 'U', 0, 1)) }}
                    @if(optional($team->user)->is_online ?? false)
                        <span class="absolute bottom-1 right-1 w-3 h-3 bg-emerald-500 rounded-full border-2 border-white"></span>
                    @endif
                </div>
            </div>
        </div>
        <div class="pt-16 pb-6 px-6">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h3 class="text-2xl font-bold text-secondary-800 dark:text-white">{{ optional($team->user)->full_name }}</h3>
                    <div class="flex flex-wrap gap-2 mt-2">
                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-sm bg-primary-100 text-primary-700">
                            <i class="fas fa-headset"></i> موظف دعم
                        </span>
                        @if(optional($team->user)->is_active)
                            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-sm bg-emerald-100 text-emerald-700">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> نشط
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-sm bg-rose-100 text-rose-700">
                                <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span> غير نشط
                            </span>
                        @endif
                    </div>
                </div>
            </div>
            <div class="flex flex-wrap gap-4 mt-4 text-sm text-secondary-500">
                <span><i class="fas fa-calendar-alt ml-1"></i> آخر نشاط: {{ optional($team->user)->updated_at ? $team->user->updated_at->diffForHumans() : '—' }}</span>
                <span><i class="fas fa-calendar-plus ml-1"></i> تاريخ الإنضمام: {{ optional($team->user)->created_at ? $team->user->created_at->format('Y/m/d') : '—' }}</span>
                @if($team->area)
                    <span><i class="fas fa-map-marker-alt ml-1"></i> المنطقة: {{ $team->area->name }}</span>
                @endif
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left Column - Personal Info -->
        <div class="lg:col-span-1 space-y-6">
            <!-- Contact Info Card -->
            <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg border border-secondary-200 dark:border-secondary-700 overflow-hidden">
                <div class="p-4 bg-gradient-to-r from-info-500 to-info-600">
                    <h5 class="font-bold text-white flex items-center gap-2">
                        <i class="fas fa-address-card"></i>
                        معلومات الاتصال
                    </h5>
                </div>
                <div class="p-5 space-y-4">
                    <div class="flex items-center gap-3 pb-3 border-b border-secondary-100">
                        <i class="fas fa-phone-alt text-primary-500 w-5"></i>
                        <div class="flex-1">
                            <p class="text-xs text-secondary-500">رقم الهاتف</p>
                            <p class="font-semibold text-secondary-800" dir="ltr">{{ optional($team->user)->phone }}</p>
                        </div>
                    </div>
                    @if(optional($team->user)->email)
                    <div class="flex items-center gap-3 pb-3 border-b border-secondary-100">
                        <i class="fas fa-envelope text-primary-500 w-5"></i>
                        <div class="flex-1">
                            <p class="text-xs text-secondary-500">البريد الإلكتروني</p>
                            <p class="font-semibold text-secondary-800">{{ $team->user->email }}</p>
                        </div>
                    </div>
                    @endif
                    <div class="flex items-center gap-3">
                        <i class="fas fa-map-marker-alt text-primary-500 w-5"></i>
                        <div class="flex-1">
                            <p class="text-xs text-secondary-500">العنوان</p>
                            <p class="font-semibold text-secondary-800">{{ optional($team->user)->address ?? '—' }}</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Identity Info Card -->
            <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg border border-secondary-200 dark:border-secondary-700 overflow-hidden">
                <div class="p-4 bg-gradient-to-r from-primary-500 to-primary-600">
                    <h5 class="font-bold text-white flex items-center gap-2">
                        <i class="fas fa-id-card"></i>
                        معلومات الهوية
                    </h5>
                </div>
                <div class="p-5 space-y-4">
                    <div class="flex justify-between items-center pb-3 border-b border-secondary-100">
                        <span class="text-secondary-500">نوع الهوية</span>
                        <span class="text-secondary-800">{{ optional($team->user)->id_card_type }}</span>
                    </div>
                    <div class="flex justify-between items-center pb-3 border-b border-secondary-100">
                        <span class="text-secondary-500">رقم الهوية</span>
                        <span class="text-secondary-800">{{ optional($team->user)->id_number }}</span>
                    </div>
                    <div class="flex justify-between items-center pb-3 border-b border-secondary-100">
                        <span class="text-secondary-500">تاريخ الإصدار</span>
                        <span class="text-secondary-800">{{ optional($team->user)->issue_date?->format('Y-m-d') }}</span>
                    </div>
                    <div class="flex justify-between items-center pb-3 border-b border-secondary-100">
                        <span class="text-secondary-500">تاريخ الانتهاء</span>
                        <span class="text-secondary-800">{{ optional($team->user)->expiry_date?->format('Y-m-d') }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-secondary-500">مكان الإصدار</span>
                        <span class="text-secondary-800">{{ optional($team->user)->place_of_issue }}</span>
                    </div>
                </div>
            </div>
            
            <!-- Personal Details Card -->
            <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg border border-secondary-200 dark:border-secondary-700 overflow-hidden">
                <div class="p-4 bg-gradient-to-r from-emerald-500 to-emerald-600">
                    <h5 class="font-bold text-white flex items-center gap-2">
                        <i class="fas fa-user"></i>
                        البيانات الشخصية
                    </h5>
                </div>
                <div class="p-5 space-y-4">
                    <div class="flex justify-between items-center pb-3 border-b border-secondary-100">
                        <span class="text-secondary-500">الجنس</span>
                        <span class="text-secondary-800">{{ optional($team->user)->gender }}</span>
                    </div>
                    <div class="flex justify-between items-center pb-3 border-b border-secondary-100">
                        <span class="text-secondary-500">تاريخ الميلاد</span>
                        <span class="text-secondary-800">{{ optional($team->user)->birth_date?->format('Y-m-d') }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-secondary-500">الجنسية</span>
                        <span class="text-secondary-800">{{ optional($team->user)->nationality }}</span>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Right Column - Activities & Orders -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Activity Timeline -->
            <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg border border-secondary-200 dark:border-secondary-700 overflow-hidden">
                <div class="p-4 bg-gradient-to-r from-amber-500 to-amber-600">
                    <h5 class="font-bold text-white flex items-center gap-2">
                        <i class="fas fa-history"></i>
                        آخر النشاطات
                    </h5>
                </div>
                <div class="p-5 max-h-96 overflow-y-auto">
                    @forelse($activities ?? [] as $activity)
                    <div class="flex gap-3 pb-4 mb-3 border-b border-secondary-100 last:border-0">
                        <div class="w-2 h-2 rounded-full bg-primary-500 mt-2"></div>
                        <div class="flex-1">
                            <div class="flex flex-wrap justify-between gap-2">
                                <span class="font-semibold text-secondary-800">{{ $activity['action'] }}</span>
                                <span class="text-xs text-secondary-400">{{ $activity['time'] }}</span>
                            </div>
                            <div class="text-sm text-secondary-600 mt-1">{{ $activity['description'] ?? '' }}</div>
                            <div class="text-xs text-primary-500 mt-1">بواسطة {{ $activity['user'] }}</div>
                        </div>
                    </div>
                    @empty
                    <div class="text-center text-secondary-500 py-8">
                        <i class="fas fa-inbox fa-3x opacity-30 mb-3 block"></i>
                        لا توجد نشاطات بعد
                    </div>
                    @endforelse
                </div>
            </div>
            
            <!-- Assigned Orders -->
            <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg border border-secondary-200 dark:border-secondary-700 overflow-hidden">
                <div class="p-4 bg-gradient-to-r from-blue-500 to-blue-600">
                    <h5 class="font-bold text-white flex items-center gap-2">
                        <i class="fas fa-tasks"></i>
                        الطلبات المعينة
                    </h5>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-secondary-50 dark:bg-secondary-700/50">
                            <tr class="text-right">
                                <th class="px-4 py-3 text-xs font-semibold text-secondary-500">رقم الطلب</th>
                                <th class="px-4 py-3 text-xs font-semibold text-secondary-500">المتجر</th>
                                <th class="px-4 py-3 text-xs font-semibold text-secondary-500">المبلغ</th>
                                <th class="px-4 py-3 text-xs font-semibold text-secondary-500">الحالة</th>
                                <th class="px-4 py-3 text-xs font-semibold text-secondary-500">التاريخ</th>
                                <th class="px-4 py-3 text-xs font-semibold text-secondary-500">الإجراء</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($assignedOrders ?? [] as $order)
                            <tr class="border-b border-secondary-100 hover:bg-secondary-50 transition-all">
                                <td class="px-4 py-3">
                                    <span class="font-semibold text-primary-600">#{{ $order->id }}</span>
                                <td>
                                <td class="px-4 py-3">{{ $order->grocery->store_name ?? '—' }}</td>
                                <td class="px-4 py-3">{{ number_format($order->total_amount + $order->delivery_fee, 2) }} ريال</td>
                                <td class="px-4 py-3">
                                    <span class="inline-flex px-2 py-0.5 rounded-full text-xs 
                                        @if($order->status == 'مكتمل') bg-emerald-100 text-emerald-700
                                        @elseif($order->status == 'ملغي') bg-rose-100 text-rose-700
                                        @else bg-amber-100 text-amber-700 @endif">
                                        {{ $order->status }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-secondary-500 text-sm">{{ $order->created_at->format('Y-m-d') }}</td>
                                <td class="px-4 py-3">
                                    <a href="{{ route('admin.orders.show', $order->id) }}" class="text-info-600 hover:text-info-700">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="px-4 py-8 text-center text-secondary-500">
                                    <i class="fas fa-shopping-cart fa-3x opacity-30 mb-3 block"></i>
                                    لا توجد طلبات معينة
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            
            <!-- Approved Orders -->
            <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg border border-secondary-200 dark:border-secondary-700 overflow-hidden">
                <div class="p-4 bg-gradient-to-r from-emerald-500 to-emerald-600">
                    <h5 class="font-bold text-white flex items-center gap-2">
                        <i class="fas fa-check-circle"></i>
                        الطلبات المعتمدة
                    </h5>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-secondary-50 dark:bg-secondary-700/50">
                            <tr class="text-right">
                                <th class="px-4 py-3 text-xs font-semibold text-secondary-500">رقم الطلب</th>
                                <th class="px-4 py-3 text-xs font-semibold text-secondary-500">المتجر</th>
                                <th class="px-4 py-3 text-xs font-semibold text-secondary-500">المبلغ</th>
                                <th class="px-4 py-3 text-xs font-semibold text-secondary-500">تاريخ الموافقة</th>
                                <th class="px-4 py-3 text-xs font-semibold text-secondary-500">الإجراء</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($approvedOrders ?? [] as $order)
                            <tr class="border-b border-secondary-100 hover:bg-secondary-50 transition-all">
                                <td class="px-4 py-3">
                                    <span class="font-semibold text-primary-600">#{{ $order->id }}</span>
                                </td>
                                <td class="px-4 py-3">{{ $order->grocery->store_name ?? '—' }}</td>
                                <td class="px-4 py-3">{{ number_format($order->total_amount + $order->delivery_fee, 2) }} ريال</td>
                                <td class="px-4 py-3 text-secondary-500 text-sm">{{ optional($order->support_approved_at)->format('Y-m-d') ?? $order->updated_at->format('Y-m-d') }}</td>
                                <td class="px-4 py-3">
                                    <a href="{{ route('admin.orders.show', $order->id) }}" class="text-info-600 hover:text-info-700">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="px-4 py-8 text-center text-secondary-500">
                                    <i class="fas fa-check-circle fa-3x opacity-30 mb-3 block"></i>
                                    لا توجد طلبات معتمدة
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            
            <!-- Admin Activity Logs -->
            @if(isset($activityLogs) && $activityLogs && $activityLogs->count())
            <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg border border-secondary-200 dark:border-secondary-700 overflow-hidden">
                <div class="p-4 bg-gradient-to-r from-purple-500 to-purple-600">
                    <h5 class="font-bold text-white flex items-center gap-2">
                        <i class="fas fa-clipboard-list"></i>
                        سجل الأنشطة (للمدير)
                    </h5>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[600px]">
                        <thead class="bg-secondary-50 dark:bg-secondary-700/50">
                            <tr class="text-right">
                                <th class="px-4 py-3 text-xs font-semibold text-secondary-500">#</th>
                                <th class="px-4 py-3 text-xs font-semibold text-secondary-500">المستخدم</th>
                                <th class="px-4 py-3 text-xs font-semibold text-secondary-500">الإجراء</th>
                                <th class="px-4 py-3 text-xs font-semibold text-secondary-500">الهدف</th>
                                <th class="px-4 py-3 text-xs font-semibold text-secondary-500">الوصف</th>
                                <th class="px-4 py-3 text-xs font-semibold text-secondary-500">التاريخ</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($activityLogs as $log)
                            <tr class="border-b border-secondary-100 hover:bg-secondary-50 transition-all">
                                <td class="px-4 py-3 text-secondary-600">{{ $loop->iteration }}</td>
                                <td class="px-4 py-3 text-secondary-800">{{ $log->actor_role ? ($log->actor_role . ' #' . ($log->actor_id ?? '')) : 'نظام' }}</td>
                                <td class="px-4 py-3 text-secondary-600">{{ $log->action }}</td>
                                <td class="px-4 py-3 text-secondary-600">{{ $log->subject_type }} #{{ $log->subject_id }}</td>
                                <td class="px-4 py-3 text-secondary-500">{{ Str::limit($log->description ?? json_encode($log->meta ?? []), 60) }}</td>
                                <td class="px-4 py-3 text-secondary-500 text-sm">{{ $log->created_at->format('Y/m/d H:i') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if($activityLogs->hasPages())
                <div class="p-4 border-t border-secondary-200">
                    {{ $activityLogs->links() }}
                </div>
                @endif
            </div>
            @endif
        </div>
    </div>
</div>

<script>
function rand_color() {
    const colors = ['#6366f1', '#8b5cf6', '#ec4899', '#f43f5e', '#f97316', '#f59e0b', '#10b981', '#06b6d4', '#3b82f6'];
    return colors[Math.floor(Math.random() * colors.length)];
}
</script>
@endsection