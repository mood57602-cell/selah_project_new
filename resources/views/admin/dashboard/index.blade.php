@extends('admin.layouts.master')

@section('title', 'لوحة التحكم')
@section('page-title', 'لوحة التحكم')

@section('page-actions')
<div class="flex gap-2">
    <button type="button" class="inline-flex items-center gap-2 px-4 py-2 bg-primary-500 hover:bg-primary-600 text-white rounded-xl transition-all duration-300 shadow-md hover:shadow-lg transform hover:-translate-y-0.5" id="refreshDashboard">
        <i class="fas fa-sync-alt"></i>
        <span class="hidden sm:inline">تحديث</span>
    </button>
    <div class="relative">
        <button type="button" class="inline-flex items-center gap-2 px-4 py-2 border border-primary-500 text-primary-600 hover:bg-primary-50 dark:hover:bg-primary-900/20 rounded-xl transition-all duration-300" id="dateRangeToggle">
            <i class="fas fa-calendar-alt"></i>
            <i class="fas fa-chevron-down text-xs"></i>
        </button>
        <div class="absolute left-0 mt-2 w-48 bg-white dark:bg-secondary-800 rounded-xl shadow-xl border border-secondary-200 dark:border-secondary-700 z-50 hidden" id="dateRangeMenu">
            <div class="p-2">
                <button class="date-range-option w-full text-right px-4 py-2 rounded-lg hover:bg-secondary-100 dark:hover:bg-secondary-700 transition-all" data-range="today">اليوم</button>
                <button class="date-range-option w-full text-right px-4 py-2 rounded-lg hover:bg-secondary-100 dark:hover:bg-secondary-700 transition-all" data-range="week">هذا الأسبوع</button>
                <button class="date-range-option w-full text-right px-4 py-2 rounded-lg hover:bg-secondary-100 dark:hover:bg-secondary-700 transition-all" data-range="month">هذا الشهر</button>
                <button class="date-range-option w-full text-right px-4 py-2 rounded-lg hover:bg-secondary-100 dark:hover:bg-secondary-700 transition-all" data-range="year">هذه السنة</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('content')
<!-- Stats Cards -->
<div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <!-- Total Users Card -->
    <div class="group relative bg-gradient-to-br from-indigo-500 to-indigo-600 rounded-2xl overflow-hidden shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
        <div class="absolute inset-0 bg-black/0 group-hover:bg-black/5 transition-all duration-300"></div>
        <div class="relative p-5">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-white/70 text-sm mb-1">إجمالي المستخدمين</p>
                    <p class="text-3xl font-bold text-white">{{ number_format($stats['total_users']) }}</p>
                </div>
                <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
                    <i class="fas fa-users text-white text-xl"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center gap-1 text-white/70 text-xs">
                <i class="fas fa-arrow-up text-xs"></i>
                <span>+{{ $stats['new_users_today'] ?? 0 }} اليوم</span>
            </div>
        </div>
        <div class="absolute bottom-0 left-0 right-0 h-1 bg-white/20">
            <div class="h-full bg-white/40 rounded-full" style="width: 75%"></div>
        </div>
    </div>

    <!-- Total Stores Card -->
    <div class="group relative bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-2xl overflow-hidden shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
        <div class="absolute inset-0 bg-black/0 group-hover:bg-black/5 transition-all duration-300"></div>
        <div class="relative p-5">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-white/70 text-sm mb-1">إجمالي المحلات</p>
                    <p class="text-3xl font-bold text-white">{{ number_format($stats['total_stores']) }}</p>
                </div>
                <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
                    <i class="fas fa-store text-white text-xl"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center gap-1 text-white/70 text-xs">
                <i class="fas fa-clock text-xs"></i>
                <span>{{ $stats['pending_stores'] }} في انتظار الموافقة</span>
            </div>
        </div>
    </div>

    <!-- Total Orders Card -->
    <div class="group relative bg-gradient-to-br from-amber-500 to-amber-600 rounded-2xl overflow-hidden shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
        <div class="absolute inset-0 bg-black/0 group-hover:bg-black/5 transition-all duration-300"></div>
        <div class="relative p-5">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-white/70 text-sm mb-1">إجمالي الطلبات</p>
                    <p class="text-3xl font-bold text-white">{{ number_format($stats['total_orders']) }}</p>
                </div>
                <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
                    <i class="fas fa-shopping-cart text-white text-xl"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center gap-1 text-white/70 text-xs">
                <i class="fas fa-calendar-day text-xs"></i>
                <span>{{ $stats['orders_today'] ?? 0 }} طلب اليوم</span>
            </div>
        </div>
    </div>

    <!-- Revenue Card -->
    <div class="group relative bg-gradient-to-br from-rose-500 to-rose-600 rounded-2xl overflow-hidden shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
        <div class="absolute inset-0 bg-black/0 group-hover:bg-black/5 transition-all duration-300"></div>
        <div class="relative p-5">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-white/70 text-sm mb-1">إيرادات هذا الشهر</p>
                    <p class="text-2xl font-bold text-white">{{ number_format($stats['revenue_this_month'] ?? 0, 2) }}</p>
                    <p class="text-xs text-white/50">ريال</p>
                </div>
                <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
                    <i class="fas fa-money-bill-wave text-white text-xl"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center gap-1 text-white/70 text-xs">
                <i class="fas fa-chart-line text-xs"></i>
                <span>+{{ $stats['revenue_growth'] ?? 12.5 }}% عن الشهر الماضي</span>
            </div>
        </div>
    </div>
</div>

<!-- Secondary Stats Row -->
<div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-6">
    <div class="bg-white dark:bg-secondary-800 rounded-xl p-4 shadow-md border border-secondary-200 dark:border-secondary-700">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-primary-100 dark:bg-primary-900/30 rounded-lg flex items-center justify-center">
                <i class="fas fa-box text-primary-500"></i>
            </div>
            <div>
                <p class="text-xs text-secondary-500">إجمالي المنتجات</p>
                <p class="text-xl font-bold text-secondary-800 dark:text-white">{{ number_format($stats['total_products'] ?? 0) }}</p>
            </div>
        </div>
    </div>
    <div class="bg-white dark:bg-secondary-800 rounded-xl p-4 shadow-md border border-secondary-200 dark:border-secondary-700">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-emerald-100 dark:bg-emerald-900/30 rounded-lg flex items-center justify-center">
                <i class="fas fa-file-invoice text-emerald-500"></i>
            </div>
            <div>
                <p class="text-xs text-secondary-500">الفواتير المعلقة</p>
                <p class="text-xl font-bold text-amber-600 dark:text-amber-400">{{ number_format($stats['pending_invoices'] ?? 0) }}</p>
            </div>
        </div>
    </div>
    <div class="bg-white dark:bg-secondary-800 rounded-xl p-4 shadow-md border border-secondary-200 dark:border-secondary-700">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-amber-100 dark:bg-amber-900/30 rounded-lg flex items-center justify-center">
                <i class="fas fa-clock text-amber-500"></i>
            </div>
            <div>
                <p class="text-xs text-secondary-500">طلبات قيد الانتظار</p>
                <p class="text-xl font-bold text-amber-600 dark:text-amber-400">{{ $stats['pending_orders_count'] ?? 0 }}</p>
            </div>
        </div>
    </div>
    <div class="bg-white dark:bg-secondary-800 rounded-xl p-4 shadow-md border border-secondary-200 dark:border-secondary-700">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-rose-100 dark:bg-rose-900/30 rounded-lg flex items-center justify-center">
                <i class="fas fa-truck text-rose-500"></i>
            </div>
            <div>
                <p class="text-xs text-secondary-500">توصيلات نشطة</p>
                <p class="text-xl font-bold text-secondary-800 dark:text-white">{{ $activeDeliveries ?? 0 }}</p>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
    <!-- Main Chart -->
    <div class="lg:col-span-2 bg-white dark:bg-secondary-800 rounded-2xl shadow-lg border border-secondary-200 dark:border-secondary-700 overflow-hidden">
        <div class="p-4 border-b border-secondary-200 dark:border-secondary-700 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h5 class="font-bold text-secondary-800 dark:text-white">تحليل الطلبات والمبيعات</h5>
                <span class="text-xs text-secondary-500">آخر 30 يوم</span>
            </div>
            <div class="flex items-center gap-2">
                <div class="flex rounded-xl border border-secondary-200 dark:border-secondary-700 overflow-hidden">
                    <button type="button" class="chart-view-btn px-3 py-1.5 text-sm bg-primary-500 text-white transition-all" data-view="daily">يومي</button>
                    <button type="button" class="chart-view-btn px-3 py-1.5 text-sm text-secondary-600 dark:text-secondary-400 hover:bg-secondary-100 transition-all" data-view="weekly">أسبوعي</button>
                    <button type="button" class="chart-view-btn px-3 py-1.5 text-sm text-secondary-600 dark:text-secondary-400 hover:bg-secondary-100 transition-all" data-view="monthly">شهري</button>
                </div>
                <button class="w-9 h-9 rounded-xl border border-secondary-200 dark:border-secondary-700 text-secondary-500 hover:bg-primary-500 hover:text-white hover:border-primary-500 transition-all" id="exportChart" data-tooltip="تصدير">
                    <i class="fas fa-download text-sm"></i>
                </button>
            </div>
        </div>
        <div class="p-4">
            <div id="mainChart" style="height: 350px;"></div>
        </div>
    </div>

    <!-- Order Status Pie Chart -->
    <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg border border-secondary-200 dark:border-secondary-700 overflow-hidden">
        <div class="p-4 border-b border-secondary-200 dark:border-secondary-700">
            <h5 class="font-bold text-secondary-800 dark:text-white">توزيع الطلبات حسب الحالة</h5>
        </div>
        <div class="p-4">
            <div id="ordersPieChart" style="height: 250px;"></div>
        </div>
        <div class="p-4 border-t border-secondary-200 dark:border-secondary-700 grid grid-cols-2 gap-3">
            <div class="flex items-center justify-between">
                <span class="flex items-center gap-2 text-sm text-secondary-600">
                    <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
                    قيد الانتظار
                </span>
                <span class="font-semibold text-secondary-800 dark:text-white" id="pendingOrdersCount">0</span>
            </div>
            <div class="flex items-center justify-between">
                <span class="flex items-center gap-2 text-sm text-secondary-600">
                    <span class="w-2.5 h-2.5 rounded-full bg-blue-500"></span>
                    قيد المعالجة
                </span>
                <span class="font-semibold text-secondary-800 dark:text-white" id="processingOrdersCount">0</span>
            </div>
            <div class="flex items-center justify-between">
                <span class="flex items-center gap-2 text-sm text-secondary-600">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                    مكتملة
                </span>
                <span class="font-semibold text-secondary-800 dark:text-white" id="completedOrdersCount">0</span>
            </div>
            <div class="flex items-center justify-between">
                <span class="flex items-center gap-2 text-sm text-secondary-600">
                    <span class="w-2.5 h-2.5 rounded-full bg-rose-500"></span>
                    ملغية/مرفوضة
                </span>
                <span class="font-semibold text-secondary-800 dark:text-white" id="cancelledOrdersCount">0</span>
            </div>
        </div>
    </div>
</div>

<!-- Pending Approvals & Recent Orders -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
    <!-- Pending Approvals Card -->
    <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg border border-secondary-200 dark:border-secondary-700 overflow-hidden">
        <div class="p-4 bg-gradient-to-r from-amber-500 to-amber-600">
            <h5 class="font-bold text-white flex items-center gap-2">
                <i class="fas fa-clock"></i>
                طلبات الموافقة المعلقة
            </h5>
        </div>
        <div class="divide-y divide-secondary-100 dark:divide-secondary-700">
            <div class="p-4 flex items-center gap-4 hover:bg-secondary-50 dark:hover:bg-secondary-700/30 transition-all">
                <div class="w-12 h-12 bg-amber-100 dark:bg-amber-900/30 rounded-xl flex items-center justify-center">
                    <i class="fas fa-user-plus text-amber-600 text-lg"></i>
                </div>
                <div class="flex-1">
                    <div class="flex items-center justify-between">
                        <span class="font-medium text-secondary-700 dark:text-secondary-300">مستخدمين جدد</span>
                        <span class="text-xl font-bold text-amber-600">{{ $pendingApprovals['users'] ?? 0 }}</span>
                    </div>
                    <div class="w-full h-1.5 bg-amber-100 dark:bg-amber-900/30 rounded-full mt-2 overflow-hidden">
                        <div class="h-full bg-amber-500 rounded-full transition-all" style="width: {{ ($pendingApprovals['users'] ?? 0) > 0 ? min(100, (($pendingApprovals['users'] ?? 0) / max(array_sum($pendingApprovals), 1)) * 100) : 0 }}%"></div>
                    </div>
                </div>
            </div>
            <div class="p-4 flex items-center gap-4 hover:bg-secondary-50 dark:hover:bg-secondary-700/30 transition-all">
                <div class="w-12 h-12 bg-blue-100 dark:bg-blue-900/30 rounded-xl flex items-center justify-center">
                    <i class="fas fa-store text-blue-600 text-lg"></i>
                </div>
                <div class="flex-1">
                    <div class="flex items-center justify-between">
                        <span class="font-medium text-secondary-700 dark:text-secondary-300">محلات جديدة</span>
                        <span class="text-xl font-bold text-blue-600">{{ $pendingApprovals['stores'] ?? 0 }}</span>
                    </div>
                    <div class="w-full h-1.5 bg-blue-100 dark:bg-blue-900/30 rounded-full mt-2 overflow-hidden">
                        <div class="h-full bg-blue-500 rounded-full transition-all" style="width: {{ ($pendingApprovals['stores'] ?? 0) > 0 ? min(100, (($pendingApprovals['stores'] ?? 0) / max(array_sum($pendingApprovals), 1)) * 100) : 0 }}%"></div>
                    </div>
                </div>
            </div>
            <div class="p-4 flex items-center gap-4 hover:bg-secondary-50 dark:hover:bg-secondary-700/30 transition-all">
                <div class="w-12 h-12 bg-purple-100 dark:bg-purple-900/30 rounded-xl flex items-center justify-center">
                    <i class="fas fa-file-alt text-purple-600 text-lg"></i>
                </div>
                <div class="flex-1">
                    <div class="flex items-center justify-between">
                        <span class="font-medium text-secondary-700 dark:text-secondary-300">مستندات</span>
                        <span class="text-xl font-bold text-purple-600">{{ $pendingApprovals['documents'] ?? 0 }}</span>
                    </div>
                    <div class="w-full h-1.5 bg-purple-100 dark:bg-purple-900/30 rounded-full mt-2 overflow-hidden">
                        <div class="h-full bg-purple-500 rounded-full transition-all" style="width: {{ ($pendingApprovals['documents'] ?? 0) > 0 ? min(100, (($pendingApprovals['documents'] ?? 0) / max(array_sum($pendingApprovals), 1)) * 100) : 0 }}%"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="p-4 bg-secondary-50 dark:bg-secondary-700/30">
            <a href="{{ route('admin.users.index', ['registration_status' => 'قيد_المراجعة']) }}" class="block w-full text-center bg-primary-500 hover:bg-primary-600 text-white py-2.5 rounded-xl transition-all duration-300">
                <i class="fas fa-eye ml-2"></i>
                مراجعة جميع الطلبات
            </a>
        </div>
    </div>

    <!-- Recent Orders Table -->
    <div class="lg:col-span-2 bg-white dark:bg-secondary-800 rounded-2xl shadow-lg border border-secondary-200 dark:border-secondary-700 overflow-hidden">
        <div class="p-4 border-b border-secondary-200 dark:border-secondary-700 flex items-center justify-between">
            <h5 class="font-bold text-secondary-800 dark:text-white">آخر الطلبات</h5>
            <a href="{{ route('admin.orders.index') }}" class="text-primary-600 text-sm hover:underline flex items-center gap-1">
                عرض الكل
                <i class="fas fa-arrow-left text-xs"></i>
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[600px]">
                <thead class="bg-secondary-50 dark:bg-secondary-700/50">
                    <tr class="text-right">
                        <th class="px-4 py-3 text-xs font-semibold text-secondary-500">رقم الطلب</th>
                        <th class="px-4 py-3 text-xs font-semibold text-secondary-500">المتجر</th>
                        <th class="px-4 py-3 text-xs font-semibold text-secondary-500">المبلغ</th>
                        <th class="px-4 py-3 text-xs font-semibold text-secondary-500">الحالة</th>
                        <th class="px-4 py-3 text-xs font-semibold text-secondary-500">التاريخ</th>
                        <th class="px-4 py-3 text-xs font-semibold text-secondary-500"></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentOrders as $order)
                    <tr class="border-b border-secondary-100 dark:border-secondary-700 hover:bg-secondary-50 dark:hover:bg-secondary-700/30 transition-all">
                        <td class="px-4 py-3">
                            <span class="font-semibold text-primary-600">#{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</span>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-2">
                                <div class="w-7 h-7 bg-primary-100 dark:bg-primary-900/30 rounded-lg flex items-center justify-center text-xs font-semibold text-primary-600">
                                    {{ substr($order->grocery->store_name ?? 'م', 0, 1) }}
                                </div>
                                <span class="text-secondary-700 dark:text-secondary-300 text-sm">{{ $order->grocery->store_name ?? 'غير محدد' }}</span>
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <span class="font-semibold text-secondary-800 dark:text-white">{{ number_format($order->total_amount + $order->delivery_fee, 2) }}</span>
                            <span class="text-xs text-secondary-400">ريال</span>
                        </td>
                        <td class="px-4 py-3">
                            @php
                                $statusClasses = [
                                    'قيد_الانتظار' => 'bg-amber-100 text-amber-700 dark:bg-amber-900/30 dark:text-amber-400',
                                    'قيد_المعالجة' => 'bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400',
                                    'مكتمل' => 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400',
                                    'ملغي' => 'bg-rose-100 text-rose-700 dark:bg-rose-900/30 dark:text-rose-400',
                                    'مرفوض' => 'bg-rose-100 text-rose-700 dark:bg-rose-900/30 dark:text-rose-400',
                                ];
                            @endphp
                            <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs {{ $statusClasses[$order->status] ?? 'bg-secondary-100 text-secondary-600' }}">
                                <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                                {{ $order->status }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-secondary-500 text-sm">
                            {{ $order->created_at->format('Y-m-d') }}
                        </td>
                        <td class="px-4 py-3">
                            <a href="{{ route('admin.orders.show', $order->id) }}" class="w-8 h-8 rounded-lg bg-info-100 dark:bg-info-900/30 text-info-600 hover:bg-info-500 hover:text-white flex items-center justify-center transition-all" data-tooltip="عرض التفاصيل">
                                <i class="fas fa-eye text-sm"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-4 py-12 text-center">
                            <div class="text-center">
                                <div class="w-20 h-20 mx-auto bg-secondary-100 dark:bg-secondary-700 rounded-full flex items-center justify-center mb-4">
                                    <i class="fas fa-shopping-cart text-3xl text-secondary-400"></i>
                                </div>
                                <p class="text-secondary-500">لا توجد طلبات حديثة</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Additional Analytics Row -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Top Stores Chart -->
    <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg border border-secondary-200 dark:border-secondary-700 overflow-hidden">
        <div class="p-4 border-b border-secondary-200 dark:border-secondary-700 flex items-center justify-between">
            <h5 class="font-bold text-secondary-800 dark:text-white">أفضل المحلات مبيعاً</h5>
            <button class="w-8 h-8 rounded-lg bg-secondary-100 dark:bg-secondary-700 text-secondary-500 hover:bg-primary-500 hover:text-white transition-all" id="refreshTopStores" data-tooltip="تحديث">
                <i class="fas fa-sync-alt text-sm"></i>
            </button>
        </div>
        <div class="p-4">
            <div id="topStoresChart" style="height: 320px;"></div>
        </div>
    </div>

    <!-- Activity Feed -->
    <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg border border-secondary-200 dark:border-secondary-700 overflow-hidden">
        <div class="p-4 border-b border-secondary-200 dark:border-secondary-700">
            <h5 class="font-bold text-secondary-800 dark:text-white">آخر النشاطات</h5>
        </div>
        <div class="p-4 max-h-96 overflow-y-auto">
            <div id="activityFeed" class="space-y-3">
                <div class="text-center text-secondary-500 py-8">
                    <i class="fas fa-spinner fa-spin text-2xl"></i>
                    <p class="mt-2">جاري التحميل...</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Online Users -->
<div class="mt-6 bg-white dark:bg-secondary-800 rounded-2xl shadow-lg border border-secondary-200 dark:border-secondary-700 p-4">
    <div class="flex items-center justify-between flex-wrap gap-3">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-emerald-100 dark:bg-emerald-900/30 rounded-xl flex items-center justify-center">
                <i class="fas fa-circle text-emerald-500 text-sm animate-pulse"></i>
            </div>
            <div>
                <h5 class="font-bold text-secondary-800 dark:text-white">المستخدمين المتصلين الآن</h5>
                <p class="text-xs text-secondary-500">آخر تحديث: <span id="lastUpdateTime">{{ now()->format('H:i:s') }}</span></p>
            </div>
        </div>
        <div class="text-center">
            <span id="onlineUsersCount" class="text-4xl font-bold text-primary-600 dark:text-primary-400">0</span>
            <span class="text-secondary-500 mr-2">مستخدم</span>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .apexcharts-tooltip {
        background: white !important;
        border: 1px solid #e2e8f0 !important;
        border-radius: 12px !important;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1) !important;
    }
    .dark .apexcharts-tooltip {
        background: #1e293b !important;
        border-color: #334155 !important;
    }
    .apexcharts-tooltip-text {
        color: #1e293b !important;
    }
    .dark .apexcharts-tooltip-text {
        color: #f8fafc !important;
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
$(document).ready(function() {
    'use strict';
    
    // Initialize ApexCharts
    let mainChart, pieChart, topStoresChart;
    
    // Main Chart
    function initMainChart(view = 'daily') {
        $.ajax({
            url: '{{ route("admin.stats.orders") }}',
            data: { view: view },
            success: function(data) {
                const options = {
                    series: [
                        { name: 'الطلبات', type: 'column', data: data.orders },
                        { name: 'الإيرادات', type: 'line', data: data.revenue }
                    ],
                    chart: { height: 350, type: 'line', fontFamily: 'Tajawal, sans-serif', toolbar: { show: false }, animations: { enabled: true, easing: 'easeinout', speed: 800 } },
                    stroke: { width: [0, 3], curve: 'smooth' },
                    colors: ['#6366f1', '#10b981'],
                    dataLabels: { enabled: false },
                    markers: { size: 4, hover: { size: 6 } },
                    plotOptions: { bar: { borderRadius: 8, columnWidth: '50%' } },
                    xaxis: { categories: data.labels, labels: { style: { colors: '#64748b', fontSize: '12px' } } },
                    yaxis: [
                        { title: { text: 'عدد الطلبات', style: { color: '#6366f1' } }, labels: { formatter: (val) => Math.round(val) } },
                        { opposite: true, title: { text: 'الإيرادات (ريال)', style: { color: '#10b981' } }, labels: { formatter: (val) => val.toFixed(0) } }
                    ],
                    grid: { borderColor: '#e2e8f0', strokeDashArray: 5 },
                    tooltip: { theme: 'dark' },
                    legend: { show: true, position: 'top', horizontalAlign: 'right' }
                };
                
                if (mainChart) mainChart.destroy();
                mainChart = new ApexCharts(document.querySelector("#mainChart"), options);
                mainChart.render();
            }
        });
    }
    
    // Pie Chart
    function initPieChart() {
        $.ajax({
            url: '{{ route("admin.stats.order-status") }}',
            success: function(data) {
                const options = {
                    series: data.values,
                    chart: { type: 'donut', height: 250, fontFamily: 'Tajawal, sans-serif', animations: { enabled: true } },
                    colors: ['#f59e0b', '#3b82f6', '#10b981', '#ef4444'],
                    labels: data.labels,
                    plotOptions: { pie: { donut: { size: '65%', labels: { show: true, total: { show: true, label: 'الإجمالي', formatter: () => data.total } } } } },
                    dataLabels: { enabled: false },
                    legend: { show: false },
                    stroke: { width: 0 },
                    tooltip: { theme: 'dark' }
                };
                
                if (pieChart) pieChart.destroy();
                pieChart = new ApexCharts(document.querySelector("#ordersPieChart"), options);
                pieChart.render();
                
                // Update counts
                $('#pendingOrdersCount').text(data.values[0] || 0);
                $('#processingOrdersCount').text(data.values[1] || 0);
                $('#completedOrdersCount').text(data.values[2] || 0);
                $('#cancelledOrdersCount').text((data.values[3] || 0) + (data.values[4] || 0));
            }
        });
    }
    
    // Top Stores Chart
    function initTopStoresChart() {
        $.ajax({
            url: '{{ route("admin.stats.top-stores") }}',
            success: function(data) {
                const options = {
                    series: [{ data: data.values }],
                    chart: { type: 'bar', height: 320, fontFamily: 'Tajawal, sans-serif', toolbar: { show: false }, animations: { enabled: true } },
                    colors: ['#6366f1'],
                    plotOptions: { bar: { borderRadius: 8, horizontal: true, barHeight: '60%' } },
                    dataLabels: { enabled: true, formatter: (val) => val.toFixed(0), offsetX: 20, style: { fontSize: '11px', colors: ['#1e293b'] } },
                    xaxis: { categories: data.labels, labels: { style: { colors: '#64748b', fontSize: '11px' } } },
                    grid: { borderColor: '#e2e8f0', strokeDashArray: 5 },
                    tooltip: { theme: 'dark' }
                };
                
                if (topStoresChart) topStoresChart.destroy();
                topStoresChart = new ApexCharts(document.querySelector("#topStoresChart"), options);
                topStoresChart.render();
            }
        });
    }
    
    // Activity Feed
    function initActivityFeed() {
        $.ajax({
            url: '{{ route("admin.stats.activity") }}',
            success: function(activities) {
                let html = '';
                if (activities.length > 0) {
                    activities.forEach(activity => {
                        html += `
                            <div class="flex gap-3 pb-3 border-b border-secondary-100 dark:border-secondary-700 last:border-0">
                                <div class="w-8 h-8 rounded-lg bg-primary-100 dark:bg-primary-900/30 flex items-center justify-center flex-shrink-0">
                                    <i class="fas ${activity.icon || 'fa-bell'} text-primary-500 text-sm"></i>
                                </div>
                                <div class="flex-1">
                                    <div class="flex items-center justify-between flex-wrap gap-1">
                                        <span class="text-xs text-secondary-400">${activity.time}</span>
                                        <span class="text-xs text-primary-500">${activity.user}</span>
                                    </div>
                                    <p class="text-secondary-700 dark:text-secondary-300 text-sm mt-1">${activity.message}</p>
                                </div>
                            </div>
                        `;
                    });
                } else {
                    html = '<div class="text-center text-secondary-500 py-8"><i class="fas fa-inbox fa-3x opacity-30 mb-3 block"></i><p>لا توجد نشاطات حديثة</p></div>';
                }
                $('#activityFeed').html(html);
            },
            error: function() {
                $('#activityFeed').html('<div class="text-center text-secondary-500 py-8"><i class="fas fa-exclamation-circle fa-3x opacity-30 mb-3 block"></i><p>حدث خطأ في تحميل النشاطات</p></div>');
            }
        });
    }
    
    // Online Users
    function updateOnlineUsers() {
        $.ajax({
            url: '{{ route("admin.stats.online-users") }}',
            success: function(data) {
                $('#onlineUsersCount').text(data.count || 0);
                $('#lastUpdateTime').text(new Date().toLocaleTimeString('ar-YE'));
            }
        });
    }
    
    // Chart view toggle
    $('.chart-view-btn').on('click', function() {
        const view = $(this).data('view');
        $('.chart-view-btn').removeClass('bg-primary-500 text-white').addClass('text-secondary-600');
        $(this).addClass('bg-primary-500 text-white');
        initMainChart(view);
    });
    
    // Refresh Dashboard
    $('#refreshDashboard').on('click', function() {
        const btn = $(this);
        btn.html('<i class="fas fa-spinner fa-spin ml-2"></i> جاري التحديث...');
        setTimeout(() => location.reload(), 1000);
    });
    
    // Date range dropdown
    $('#dateRangeToggle').on('click', function(e) {
        e.stopPropagation();
        $('#dateRangeMenu').toggleClass('hidden');
    });
    $(document).on('click', function(e) {
        if (!$(e.target).closest('#dateRangeToggle').length) {
            $('#dateRangeMenu').addClass('hidden');
        }
    });
    
    // Refresh top stores
    $('#refreshTopStores').on('click', function() {
        const btn = $(this);
        btn.html('<i class="fas fa-spinner fa-spin text-sm"></i>');
        initTopStoresChart();
        setTimeout(() => btn.html('<i class="fas fa-sync-alt text-sm"></i>'), 1000);
    });
    
    // Initialize all
    initMainChart();
    initPieChart();
    initTopStoresChart();
    initActivityFeed();
    updateOnlineUsers();
    
    // Auto refresh every 5 minutes
    setInterval(() => {
        initActivityFeed();
        updateOnlineUsers();
    }, 300000);
});
</script>
@endpush