@extends('admin.layouts.master')

@section('title', 'التقارير والإحصائيات')
@section('page-title', 'التقارير')

@section('content')
<!-- Reports Grid -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
    <!-- Users Report -->
    <a href="{{ route('admin.reports.users') }}" class="group block bg-white dark:bg-secondary-800 rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1 border border-secondary-200 dark:border-secondary-700">
        <div class="p-6 bg-gradient-to-r from-blue-500 to-blue-600">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-2xl font-bold text-white">{{ number_format(\App\Models\User::count()) }}</h3>
                    <p class="text-white/80 text-sm mt-1">إجمالي المستخدمين</p>
                </div>
                <div class="w-14 h-14 bg-white/20 rounded-2xl flex items-center justify-center">
                    <i class="fas fa-users text-2xl text-white"></i>
                </div>
            </div>
        </div>
        <div class="p-4 flex items-center justify-between text-secondary-600 dark:text-secondary-400 group-hover:text-primary-600 transition-colors">
            <span>عرض تقرير المستخدمين</span>
            <i class="fas fa-arrow-left text-sm"></i>
        </div>
    </a>

    <!-- Stores Report -->
    <a href="{{ route('admin.reports.stores') }}" class="group block bg-white dark:bg-secondary-800 rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1 border border-secondary-200 dark:border-secondary-700">
        <div class="p-6 bg-gradient-to-r from-emerald-500 to-emerald-600">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-2xl font-bold text-white">{{ number_format(\App\Models\Store::count()) }}</h3>
                    <p class="text-white/80 text-sm mt-1">إجمالي المحلات</p>
                </div>
                <div class="w-14 h-14 bg-white/20 rounded-2xl flex items-center justify-center">
                    <i class="fas fa-store text-2xl text-white"></i>
                </div>
            </div>
        </div>
        <div class="p-4 flex items-center justify-between text-secondary-600 dark:text-secondary-400 group-hover:text-primary-600 transition-colors">
            <span>عرض تقرير المحلات</span>
            <i class="fas fa-arrow-left text-sm"></i>
        </div>
    </a>

    <!-- Orders Report -->
    <a href="{{ route('admin.reports.orders') }}" class="group block bg-white dark:bg-secondary-800 rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1 border border-secondary-200 dark:border-secondary-700">
        <div class="p-6 bg-gradient-to-r from-amber-500 to-amber-600">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-2xl font-bold text-white">{{ number_format(\App\Models\Order::count()) }}</h3>
                    <p class="text-white/80 text-sm mt-1">إجمالي الطلبات</p>
                </div>
                <div class="w-14 h-14 bg-white/20 rounded-2xl flex items-center justify-center">
                    <i class="fas fa-shopping-cart text-2xl text-white"></i>
                </div>
            </div>
        </div>
        <div class="p-4 flex items-center justify-between text-secondary-600 dark:text-secondary-400 group-hover:text-primary-600 transition-colors">
            <span>عرض تقرير الطلبات</span>
            <i class="fas fa-arrow-left text-sm"></i>
        </div>
    </a>

    <!-- Financial Report -->
    <a href="{{ route('admin.reports.financial') }}" class="group block bg-white dark:bg-secondary-800 rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1 border border-secondary-200 dark:border-secondary-700">
        <div class="p-6 bg-gradient-to-r from-rose-500 to-rose-600">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-xl font-bold text-white">{{ number_format(\App\Models\Invoice::sum('total_amount'), 0) }}</h3>
                    <p class="text-white/80 text-sm mt-1">إجمالي المبيعات (ريال)</p>
                </div>
                <div class="w-14 h-14 bg-white/20 rounded-2xl flex items-center justify-center">
                    <i class="fas fa-money-bill-wave text-2xl text-white"></i>
                </div>
            </div>
        </div>
        <div class="p-4 flex items-center justify-between text-secondary-600 dark:text-secondary-400 group-hover:text-primary-600 transition-colors">
            <span>عرض التقرير المالي</span>
            <i class="fas fa-arrow-left text-sm"></i>
        </div>
    </a>

    <!-- Products Report -->
    <a href="{{ route('admin.reports.products') }}" class="group block bg-white dark:bg-secondary-800 rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1 border border-secondary-200 dark:border-secondary-700">
        <div class="p-6 bg-gradient-to-r from-purple-500 to-purple-600">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-2xl font-bold text-white">{{ number_format(\App\Models\Product::count()) }}</h3>
                    <p class="text-white/80 text-sm mt-1">إجمالي المنتجات</p>
                </div>
                <div class="w-14 h-14 bg-white/20 rounded-2xl flex items-center justify-center">
                    <i class="fas fa-box text-2xl text-white"></i>
                </div>
            </div>
        </div>
        <div class="p-4 flex items-center justify-between text-secondary-600 dark:text-secondary-400 group-hover:text-primary-600 transition-colors">
            <span>عرض تقرير المنتجات</span>
            <i class="fas fa-arrow-left text-sm"></i>
        </div>
    </a>

    <!-- Delivery Report -->
    <a href="{{ route('admin.reports.delivery') }}" class="group block bg-white dark:bg-secondary-800 rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1 border border-secondary-200 dark:border-secondary-700">
        <div class="p-6 bg-gradient-to-r from-teal-500 to-teal-600">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-2xl font-bold text-white">{{ number_format(\App\Models\Delivery::count()) }}</h3>
                    <p class="text-white/80 text-sm mt-1">إجمالي التوصيلات</p>
                </div>
                <div class="w-14 h-14 bg-white/20 rounded-2xl flex items-center justify-center">
                    <i class="fas fa-truck text-2xl text-white"></i>
                </div>
            </div>
        </div>
        <div class="p-4 flex items-center justify-between text-secondary-600 dark:text-secondary-400 group-hover:text-primary-600 transition-colors">
            <span>عرض تقرير التوصيل</span>
            <i class="fas fa-arrow-left text-sm"></i>
        </div>
    </a>
</div>

<!-- Quick Stats Cards -->
<div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
    <div class="bg-gradient-to-br from-blue-100 to-blue-200 dark:from-blue-900/30 dark:to-blue-800/20 rounded-xl p-4 text-center">
        <div class="w-10 h-10 bg-blue-500 rounded-xl flex items-center justify-center mx-auto mb-2">
            <i class="fas fa-user-check text-white text-sm"></i>
        </div>
        <div class="text-2xl font-bold text-blue-700 dark:text-blue-300">{{ number_format(\App\Models\User::where('is_active', true)->count()) }}</div>
        <div class="text-xs text-blue-600 dark:text-blue-400">مستخدمين نشطين</div>
    </div>
    
    <div class="bg-gradient-to-br from-emerald-100 to-emerald-200 dark:from-emerald-900/30 dark:to-emerald-800/20 rounded-xl p-4 text-center">
        <div class="w-10 h-10 bg-emerald-500 rounded-xl flex items-center justify-center mx-auto mb-2">
            <i class="fas fa-store text-white text-sm"></i>
        </div>
        <div class="text-2xl font-bold text-emerald-700 dark:text-emerald-300">{{ number_format(\App\Models\Store::where('is_approved', true)->count()) }}</div>
        <div class="text-xs text-emerald-600 dark:text-emerald-400">محلات نشطة</div>
    </div>
    
    <div class="bg-gradient-to-br from-amber-100 to-amber-200 dark:from-amber-900/30 dark:to-amber-800/20 rounded-xl p-4 text-center">
        <div class="w-10 h-10 bg-amber-500 rounded-xl flex items-center justify-center mx-auto mb-2">
            <i class="fas fa-shopping-cart text-white text-sm"></i>
        </div>
        <div class="text-2xl font-bold text-amber-700 dark:text-amber-300">{{ number_format(\App\Models\Order::whereDate('created_at', today())->count()) }}</div>
        <div class="text-xs text-amber-600 dark:text-amber-400">طلبات اليوم</div>
    </div>
    
    <div class="bg-gradient-to-br from-rose-100 to-rose-200 dark:from-rose-900/30 dark:to-rose-800/20 rounded-xl p-4 text-center">
        <div class="w-10 h-10 bg-rose-500 rounded-xl flex items-center justify-center mx-auto mb-2">
            <i class="fas fa-money-bill text-white text-sm"></i>
        </div>
        <div class="text-xl font-bold text-rose-700 dark:text-rose-300">{{ number_format(\App\Models\Invoice::whereDate('created_at', today())->sum('total_amount'), 0) }}</div>
        <div class="text-xs text-rose-600 dark:text-rose-400">مبيعات اليوم (ريال)</div>
    </div>
</div>
@endsection