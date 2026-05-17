@extends('admin.layouts.master')

@section('title', 'إدارة المستخدمين')
@section('page-title', 'المستخدمين')

@section('page-actions')
<div class="flex items-center gap-2 flex-wrap">
    <a href="{{ route('admin.users.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-primary-500 hover:bg-primary-600 text-white rounded-xl transition-all duration-300 shadow-md hover:shadow-lg transform hover:-translate-y-0.5">
        <i class="fas fa-plus-circle"></i>
        <span class="hidden sm:inline">إضافة مستخدم جديد</span>
    </a>
    
    <div class="relative">
        <button type="button" class="inline-flex items-center gap-2 px-4 py-2.5 border border-primary-500 text-primary-600 hover:bg-primary-50 dark:hover:bg-primary-900/20 rounded-xl transition-all duration-300" id="exportDropdownBtn">
            <i class="fas fa-download"></i>
            <i class="fas fa-chevron-down text-xs"></i>
        </button>
        <div class="absolute left-0 mt-2 w-64 bg-white dark:bg-secondary-800 rounded-xl shadow-xl border border-secondary-200 dark:border-secondary-700 z-50 hidden" id="exportDropdownMenu">
            <div class="p-3 border-b border-secondary-200 dark:border-secondary-700">
                <h6 class="font-semibold text-secondary-700 dark:text-secondary-300">تصدير البيانات</h6>
            </div>
            <div class="p-2">
                <button onclick="exportUsers('excel')" class="flex items-center gap-3 w-full px-3 py-2 rounded-lg hover:bg-secondary-50 dark:hover:bg-secondary-700 transition-all">
                    <div class="w-10 h-10 bg-emerald-50 dark:bg-emerald-900/20 rounded-lg flex items-center justify-center">
                        <i class="fas fa-file-excel text-emerald-500 text-lg"></i>
                    </div>
                    <div class="flex-1 text-right">
                        <span class="block text-secondary-700 dark:text-secondary-300">تصدير Excel</span>
                        <small class="text-secondary-400 text-xs">ملف جدولي متكامل</small>
                    </div>
                </button>
                <button onclick="exportUsers('pdf')" class="flex items-center gap-3 w-full px-3 py-2 rounded-lg hover:bg-secondary-50 dark:hover:bg-secondary-700 transition-all">
                    <div class="w-10 h-10 bg-rose-50 dark:bg-rose-900/20 rounded-lg flex items-center justify-center">
                        <i class="fas fa-file-pdf text-rose-500 text-lg"></i>
                    </div>
                    <div class="flex-1 text-right">
                        <span class="block text-secondary-700 dark:text-secondary-300">تصدير PDF</span>
                        <small class="text-secondary-400 text-xs">تقرير جاهز للطباعة</small>
                    </div>
                </button>
                <div class="border-t border-secondary-200 dark:border-secondary-700 my-2"></div>
                <button onclick="window.print()" class="flex items-center gap-3 w-full px-3 py-2 rounded-lg hover:bg-secondary-50 dark:hover:bg-secondary-700 transition-all">
                    <div class="w-10 h-10 bg-sky-50 dark:bg-sky-900/20 rounded-lg flex items-center justify-center">
                        <i class="fas fa-print text-sky-500 text-lg"></i>
                    </div>
                    <div class="flex-1 text-right">
                        <span class="block text-secondary-700 dark:text-secondary-300">طباعة</span>
                        <small class="text-secondary-400 text-xs">نسخة ورقية</small>
                    </div>
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('content')
<!-- Stats Cards -->
<div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="relative rounded-2xl overflow-hidden bg-gradient-to-br from-indigo-500 to-indigo-700">
        <div class="relative p-4">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-white/70 text-xs">إجمالي المستخدمين</p>
                    <p class="text-2xl font-bold text-white">{{ number_format($stats['total']) }}</p>
                </div>
                <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">
                    <i class="fas fa-users text-white text-lg"></i>
                </div>
            </div>
            <div class="mt-3 flex items-center gap-1 text-white/70 text-xs">
                <i class="fas fa-arrow-up text-xs"></i>
                <span>+{{ $stats['new_this_month'] ?? 0 }} هذا الشهر</span>
            </div>
        </div>
    </div>
    
    <div class="relative rounded-2xl overflow-hidden bg-gradient-to-br from-amber-500 to-amber-700">
        <div class="relative p-4">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-white/70 text-xs">بانتظار المراجعة</p>
                    <p class="text-2xl font-bold text-white">{{ number_format($stats['pending']) }}</p>
                </div>
                <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">
                    <i class="fas fa-clock text-white text-lg"></i>
                </div>
            </div>
            @if($stats['pending'] > 0)
            <div class="mt-3">
                <a href="{{ route('admin.users.index', ['registration_status' => 'قيد_المراجعة']) }}" class="text-white/80 text-xs hover:text-white flex items-center gap-1">
                    مراجعة الآن
                    <i class="fas fa-arrow-left text-xs"></i>
                </a>
            </div>
            @endif
        </div>
    </div>
    
    <div class="relative rounded-2xl overflow-hidden bg-gradient-to-br from-emerald-500 to-emerald-700">
        <div class="relative p-4">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-white/70 text-xs">المستخدمين النشطين</p>
                    <p class="text-2xl font-bold text-white">{{ number_format($stats['active']) }}</p>
                </div>
                <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">
                    <i class="fas fa-check-circle text-white text-lg"></i>
                </div>
            </div>
            <div class="mt-3">
                <div class="w-full h-1.5 bg-white/20 rounded-full overflow-hidden">
                    <div class="h-full bg-white rounded-full transition-all" style="width: {{ $stats['total'] > 0 ? ($stats['active'] / $stats['total'] * 100) : 0 }}%"></div>
                </div>
                <span class="text-white/60 text-xs mt-1 inline-block">{{ number_format($stats['active'] / max($stats['total'], 1) * 100, 1) }}% من الإجمالي</span>
            </div>
        </div>
    </div>
    
    <div class="relative rounded-2xl overflow-hidden bg-gradient-to-br from-rose-500 to-rose-700">
        <div class="relative p-4">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-white/70 text-xs">المستخدمين غير النشطين</p>
                    <p class="text-2xl font-bold text-white">{{ number_format($stats['inactive']) }}</p>
                </div>
                <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">
                    <i class="fas fa-ban text-white text-lg"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Filter Card -->
<div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg border border-secondary-200 dark:border-secondary-700 mb-6 overflow-hidden">
    <div class="p-4 bg-secondary-50 dark:bg-secondary-700/50 border-b border-secondary-200 dark:border-secondary-700 flex items-center justify-between cursor-pointer" data-toggle="collapse" data-target="#filterCollapse">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-primary-100 dark:bg-primary-900/30 rounded-xl flex items-center justify-center">
                <i class="fas fa-sliders-h text-primary-500"></i>
            </div>
            <div>
                <h5 class="font-bold text-secondary-800 dark:text-white">فلتر البحث المتقدم</h5>
                <small class="text-secondary-500">{{ $users->total() }} مستخدم متاح</small>
            </div>
        </div>
        <div class="flex items-center gap-3">
            <span class="px-3 py-1 bg-primary-500 text-white text-sm rounded-full">{{ $users->total() }}</span>
            <i class="fas fa-chevron-up text-secondary-500"></i>
        </div>
    </div>
    
    <div class="collapse show p-4 border-t border-secondary-200 dark:border-secondary-700" id="filterCollapse">
        <form method="GET" action="{{ route('admin.users.index') }}" id="filterForm">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
                <div>
                    <label class="block text-sm text-secondary-600 dark:text-secondary-400 mb-1">الدور</label>
                    <select name="role" class="w-full px-3 py-2 border border-secondary-300 dark:border-secondary-600 rounded-lg focus:ring-2 focus:ring-primary-500 bg-white dark:bg-secondary-800">
                        <option value="">كل الأدوار</option>
                        <option value="مدير" {{ request('role') == 'مدير' ? 'selected' : '' }}>مدير</option>
                        <option value="دعم" {{ request('role') == 'دعم' ? 'selected' : '' }}>دعم</option>
                        <option value="مالك_محل" {{ request('role') == 'مالك_محل' ? 'selected' : '' }}>مالك محل</option>
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm text-secondary-600 dark:text-secondary-400 mb-1">حالة التسجيل</label>
                    <select name="registration_status" class="w-full px-3 py-2 border border-secondary-300 dark:border-secondary-600 rounded-lg focus:ring-2 focus:ring-primary-500">
                        <option value="">الكل</option>
                        <option value="بانتظار_الوثائق" {{ request('registration_status') == 'بانتظار_الوثائق' ? 'selected' : '' }}>بانتظار الوثائق</option>
                        <option value="قيد_المراجعة" {{ request('registration_status') == 'قيد_المراجعة' ? 'selected' : '' }}>قيد المراجعة</option>
                        <option value="موافق" {{ request('registration_status') == 'موافق' ? 'selected' : '' }}>موافق</option>
                        <option value="مرفوض" {{ request('registration_status') == 'مرفوض' ? 'selected' : '' }}>مرفوض</option>
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm text-secondary-600 dark:text-secondary-400 mb-1">الحالة</label>
                    <select name="is_active" class="w-full px-3 py-2 border border-secondary-300 dark:border-secondary-600 rounded-lg">
                        <option value="">الكل</option>
                        <option value="1" {{ request('is_active') == '1' ? 'selected' : '' }}>نشط</option>
                        <option value="0" {{ request('is_active') == '0' ? 'selected' : '' }}>غير نشط</option>
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm text-secondary-600 dark:text-secondary-400 mb-1">ترتيب حسب</label>
                    <select name="sort" class="w-full px-3 py-2 border border-secondary-300 dark:border-secondary-600 rounded-lg">
                        <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>الأحدث</option>
                        <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>الأقدم</option>
                        <option value="name_asc" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>الاسم (أ-ي)</option>
                        <option value="name_desc" {{ request('sort') == 'name_desc' ? 'selected' : '' }}>الاسم (ي-أ)</option>
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm text-secondary-600 dark:text-secondary-400 mb-1">عرض</label>
                    <select name="per_page" class="w-full px-3 py-2 border border-secondary-300 dark:border-secondary-600 rounded-lg">
                        <option value="15" {{ request('per_page') == 15 ? 'selected' : '' }}>15</option>
                        <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25</option>
                        <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                        <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100</option>
                    </select>
                </div>
            </div>
            
            <div class="mt-4">
                <div class="flex flex-col sm:flex-row gap-3">
                    <div class="flex-1 relative">
                        <i class="fas fa-search absolute right-3 top-1/2 -translate-y-1/2 text-secondary-400"></i>
                        <input type="text" name="search" class="w-full pr-10 pl-4 py-2 border border-secondary-300 dark:border-secondary-600 rounded-lg focus:ring-2 focus:ring-primary-500" placeholder="ابحث باسم المستخدم، رقم الهاتف، أو البريد الإلكتروني..." value="{{ request('search') }}">
                    </div>
                    <div class="flex gap-2">
                        <button type="submit" class="px-5 py-2 bg-primary-500 hover:bg-primary-600 text-white rounded-lg transition-all flex items-center gap-2">
                            <i class="fas fa-search"></i> بحث
                        </button>
                        <a href="{{ route('admin.users.index') }}" class="px-5 py-2 bg-secondary-200 dark:bg-secondary-700 text-secondary-700 dark:text-secondary-300 rounded-lg hover:bg-secondary-300 transition-all">
                            <i class="fas fa-redo-alt"></i>
                        </a>
                        <button type="button" id="saveSearch" class="px-5 py-2 border border-primary-500 text-primary-600 hover:bg-primary-50 dark:hover:bg-primary-900/20 rounded-lg transition-all" data-tooltip="حفظ معايير البحث">
                            <i class="fas fa-bookmark"></i>
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Quick Filters -->
            <div class="flex flex-wrap items-center gap-2 mt-4 pt-4 border-t border-secondary-200 dark:border-secondary-700">
                <span class="text-sm text-secondary-500 ml-2">فلاتر سريعة:</span>
                <a href="{{ route('admin.users.index', ['role' => 'مدير']) }}" class="quick-filter inline-flex items-center gap-1 px-3 py-1.5 bg-secondary-100 dark:bg-secondary-700 rounded-full text-sm hover:bg-primary-500 hover:text-white transition-all {{ request('role') == 'مدير' ? 'bg-primary-500 text-white' : '' }}">
                    <i class="fas fa-crown"></i> المدراء
                </a>
                <a href="{{ route('admin.users.index', ['role' => 'دعم']) }}" class="quick-filter inline-flex items-center gap-1 px-3 py-1.5 bg-secondary-100 dark:bg-secondary-700 rounded-full text-sm hover:bg-primary-500 hover:text-white transition-all {{ request('role') == 'دعم' ? 'bg-primary-500 text-white' : '' }}">
                    <i class="fas fa-headset"></i> فريق الدعم
                </a>
                <a href="{{ route('admin.users.index', ['role' => 'مالك_محل']) }}" class="quick-filter inline-flex items-center gap-1 px-3 py-1.5 bg-secondary-100 dark:bg-secondary-700 rounded-full text-sm hover:bg-primary-500 hover:text-white transition-all {{ request('role') == 'مالك_محل' ? 'bg-primary-500 text-white' : '' }}">
                    <i class="fas fa-store"></i> أصحاب المحلات
                </a>
                <a href="{{ route('admin.users.index', ['registration_status' => 'قيد_المراجعة']) }}" class="quick-filter inline-flex items-center gap-1 px-3 py-1.5 bg-secondary-100 dark:bg-secondary-700 rounded-full text-sm hover:bg-primary-500 hover:text-white transition-all {{ request('registration_status') == 'قيد_المراجعة' ? 'bg-primary-500 text-white' : '' }}">
                    <i class="fas fa-clock"></i> قيد المراجعة
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Users Table -->
<div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg border border-secondary-200 dark:border-secondary-700 overflow-hidden">
    <div class="p-4 bg-secondary-50 dark:bg-secondary-700/50 border-b border-secondary-200 dark:border-secondary-700 flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-primary-100 dark:bg-primary-900/30 rounded-xl flex items-center justify-center">
                <i class="fas fa-users text-primary-500"></i>
            </div>
            <div>
                <h5 class="font-bold text-secondary-800 dark:text-white">قائمة المستخدمين</h5>
                <small class="text-secondary-500">
                    <i class="fas fa-database ml-1"></i>
                    عرض {{ $users->firstItem() }} - {{ $users->lastItem() }} من {{ $users->total() }} مستخدم
                </small>
            </div>
        </div>
        
        <!-- Bulk Actions -->
        <div class="bulk-actions hidden items-center gap-3 bg-white dark:bg-secondary-800 rounded-full px-3 py-1 shadow-lg">
            <div class="bulk-info flex items-center gap-2">
                <i class="fas fa-check-circle text-primary-500"></i>
                <span class="selected-count text-sm font-semibold text-primary-600">0</span>
                <span class="text-secondary-500 text-sm">مستخدم مختار</span>
            </div>
            <div class="bulk-buttons flex gap-1">
                <button class="bulk-btn w-8 h-8 rounded-lg bg-rose-100 text-rose-600 hover:bg-rose-500 hover:text-white transition-all" onclick="bulkDelete()" title="حذف">
                    <i class="fas fa-trash-alt text-sm"></i>
                </button>
                <button class="bulk-btn w-8 h-8 rounded-lg bg-emerald-100 text-emerald-600 hover:bg-emerald-500 hover:text-white transition-all" onclick="bulkActivate()" title="تفعيل">
                    <i class="fas fa-check-circle text-sm"></i>
                </button>
                <button class="bulk-close w-8 h-8 rounded-lg bg-secondary-100 text-secondary-600 hover:bg-secondary-500 hover:text-white transition-all" onclick="clearSelection()" title="إلغاء">
                    <i class="fas fa-times text-sm"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Table -->
    <div class="overflow-x-auto">
        <table class="w-full min-w-[900px]">
            <thead class="bg-secondary-50 dark:bg-secondary-700/50 border-b border-secondary-200 dark:border-secondary-700">
                <tr class="text-right">
                    <th class="px-4 py-3 w-12">
                        <input type="checkbox" id="selectAll" class="w-4 h-4 rounded border-secondary-300 text-primary-500 focus:ring-primary-500">
                    </th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">#</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">المستخدم</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500 hidden md:table-cell">معلومات الاتصال</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">الدور</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500 hidden lg:table-cell">حالة التسجيل</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">الحالة</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                <tr data-user-id="{{ $user->id }}" class="border-b border-secondary-100 dark:border-secondary-700 hover:bg-secondary-50 dark:hover:bg-secondary-700/30 transition-all">
                    <td class="px-4 py-3">
                        <input type="checkbox" class="select-item w-4 h-4 rounded border-secondary-300 text-primary-500 focus:ring-primary-500" value="{{ $user->id }}">
                    </td>
                    <td class="px-4 py-3 text-secondary-600 dark:text-secondary-400">{{ $loop->iteration + ($users->currentPage() - 1) * $users->perPage() }}</td>
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl flex items-center justify-center text-white text-sm font-bold relative" style="background: linear-gradient(135deg, {{ rand_color() }}, {{ rand_color() }})">
                                {{ strtoupper(substr($user->first_name, 0, 1)) }}
                                @if($user->is_online ?? false)
                                    <span class="absolute -bottom-0.5 -right-0.5 w-3 h-3 bg-emerald-500 rounded-full border-2 border-white dark:border-secondary-800"></span>
                                @endif
                            </div>
                            <div>
                                <div class="font-semibold text-secondary-800 dark:text-white">{{ $user->full_name }}</div>
                                <div class="text-xs text-secondary-500">{{ $user->email ?? 'لا يوجد بريد' }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-4 py-3 hidden md:table-cell">
                        <div class="space-y-1">
                            <div class="flex items-center gap-2 text-sm" dir="ltr">
                                <i class="fas fa-phone-alt text-secondary-400 w-4"></i>
                                <span>{{ $user->phone }}</span>
                            </div>
                        </div>
                    </td>
                    <td class="px-4 py-3">
                        @switch($user->role)
                            @case('مدير')
                                <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs bg-rose-100 text-rose-700">
                                    <i class="fas fa-crown text-xs"></i> مدير
                                </span>
                                @break
                            @case('دعم')
                                <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs bg-sky-100 text-sky-700">
                                    <i class="fas fa-headset text-xs"></i> دعم
                                </span>
                                @break
                            @case('مالك_محل')
                                <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs bg-emerald-100 text-emerald-700">
                                    <i class="fas fa-store text-xs"></i> مالك محل
                                </span>
                                @break
                        @endswitch
                    </td>
                    <td class="px-4 py-3 hidden lg:table-cell">
                        @switch($user->registration_status)
                            @case('بانتظار_الوثائق')
                                <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs bg-secondary-100 text-secondary-600">
                                    <i class="fas fa-file-alt"></i> بانتظار الوثائق
                                </span>
                                @break
                            @case('قيد_المراجعة')
                                <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs bg-amber-100 text-amber-700">
                                    <i class="fas fa-clock"></i> قيد المراجعة
                                </span>
                                @break
                            @case('موافق')
                                <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs bg-emerald-100 text-emerald-700">
                                    <i class="fas fa-check-circle"></i> موافق
                                </span>
                                @break
                        @endswitch
                    </td>
                    <td class="px-4 py-3">
                        @if($user->is_active)
                            <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs bg-emerald-100 text-emerald-700">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> نشط
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs bg-rose-100 text-rose-700">
                                <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span> غير نشط
                            </span>
                        @endif
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex gap-1 flex-wrap">
                            <a href="{{ route('admin.users.show', $user->id) }}" class="w-8 h-8 rounded-lg bg-info-100 dark:bg-info-900/30 text-info-600 hover:bg-info-500 hover:text-white flex items-center justify-center transition-all" title="عرض التفاصيل">
                                <i class="fas fa-eye text-sm"></i>
                            </a>
                            <a href="{{ route('admin.users.edit', $user->id) }}" class="w-8 h-8 rounded-lg bg-amber-100 dark:bg-amber-900/30 text-amber-600 hover:bg-amber-500 hover:text-white flex items-center justify-center transition-all" title="تعديل">
                                <i class="fas fa-edit text-sm"></i>
                            </a>
                            @if($user->registration_status == 'قيد_المراجعة')
                                <button onclick="approveUser({{ $user->id }})" class="w-8 h-8 rounded-lg bg-emerald-100 dark:bg-emerald-900/30 text-emerald-600 hover:bg-emerald-500 hover:text-white transition-all" title="موافقة">
                                    <i class="fas fa-check text-sm"></i>
                                </button>
                                <button onclick="rejectUser({{ $user->id }})" class="w-8 h-8 rounded-lg bg-rose-100 dark:bg-rose-900/30 text-rose-600 hover:bg-rose-500 hover:text-white transition-all" title="رفض">
                                    <i class="fas fa-times text-sm"></i>
                                </button>
                            @endif
                            <button onclick="toggleStatus({{ $user->id }})" class="w-8 h-8 rounded-lg {{ $user->is_active ? 'bg-secondary-100 text-secondary-600 hover:bg-secondary-500' : 'bg-emerald-100 text-emerald-600 hover:bg-emerald-500' }} hover:text-white transition-all" title="{{ $user->is_active ? 'تعطيل' : 'تفعيل' }}">
                                <i class="fas {{ $user->is_active ? 'fa-ban' : 'fa-check-circle' }} text-sm"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-4 py-12 text-center">
                        <div class="text-center">
                            <div class="w-20 h-20 mx-auto bg-secondary-100 dark:bg-secondary-700 rounded-full flex items-center justify-center mb-4">
                                <i class="fas fa-users-slash text-3xl text-secondary-400"></i>
                            </div>
                            <h5 class="text-secondary-800 dark:text-white font-bold">لا يوجد مستخدمين</h5>
                            <p class="text-secondary-500 text-sm mt-1">لم يتم العثور على أي مستخدمين مطابقة لمعايير البحث</p>
                            <a href="{{ route('admin.users.create') }}" class="inline-flex items-center gap-2 mt-4 px-5 py-2 bg-primary-500 hover:bg-primary-600 text-white rounded-lg transition-all">
                                <i class="fas fa-plus-circle"></i> إضافة مستخدم جديد
                            </a>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    @if($users->hasPages())
    <div class="p-4 border-t border-secondary-200 dark:border-secondary-700 flex flex-wrap items-center justify-between gap-3">
        <div class="text-sm text-secondary-500">
            <i class="fas fa-chart-bar ml-2"></i>
            عرض {{ $users->firstItem() }} - {{ $users->lastItem() }} من {{ $users->total() }} نتيجة
        </div>
        <div>
            {{ $users->appends(request()->query())->links('pagination::tailwind') }}
        </div>
    </div>
    @endif
</div>

<!-- Hidden Forms -->
<form id="approve-form" method="POST" class="hidden">
    @csrf
</form>
<form id="toggle-status-form" method="POST" class="hidden">
    @csrf
</form>
<form id="delete-form" method="POST" class="hidden">
    @csrf
    @method('DELETE')
</form>

<!-- Reject Modal -->
<div id="rejectModal" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 hidden">
    <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-xl w-full max-w-md mx-4">
        <div class="p-4 border-b border-secondary-200 dark:border-secondary-700 flex items-center justify-between">
            <h5 class="font-bold text-secondary-800 dark:text-white">رفض المستخدم</h5>
            <button onclick="closeRejectModal()" class="text-secondary-400 hover:text-secondary-600">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="p-4">
            <textarea id="rejectReason" class="w-full px-3 py-2 border border-secondary-300 dark:border-secondary-600 rounded-lg" rows="4" placeholder="الرجاء إدخال سبب الرفض"></textarea>
        </div>
        <div class="p-4 border-t border-secondary-200 dark:border-secondary-700 flex justify-end gap-3">
            <button onclick="closeRejectModal()" class="px-4 py-2 bg-secondary-200 rounded-lg">إلغاء</button>
            <button id="confirmRejectBtn" class="px-4 py-2 bg-rose-500 hover:bg-rose-600 text-white rounded-lg">تأكيد الرفض</button>
        </div>
    </div>
</div>

<script>
let currentUserId = null;
let selectedItems = [];

$(document).ready(function() {
    // Export dropdown
    $('#exportDropdownBtn').on('click', function(e) {
        e.stopPropagation();
        $('#exportDropdownMenu').toggleClass('hidden');
    });
    $(document).on('click', function() {
        $('#exportDropdownMenu').addClass('hidden');
    });
    
    // Filter collapse
    $('[data-toggle="collapse"]').on('click', function() {
        $('#filterCollapse').slideToggle();
        $(this).find('.fa-chevron-up, .fa-chevron-down').toggleClass('fa-chevron-up fa-chevron-down');
    });
    
    // Select All
    $('#selectAll').on('change', function() {
        $('.select-item').prop('checked', $(this).is(':checked'));
        updateSelectedItems();
    });
    
    $('.select-item').on('change', function() {
        updateSelectedItems();
    });
    
    function updateSelectedItems() {
        selectedItems = $('.select-item:checked').map(function() { return $(this).val(); }).get();
        if (selectedItems.length > 0) {
            $('.bulk-actions').fadeIn(300);
            $('.selected-count').text(selectedItems.length);
        } else {
            $('.bulk-actions').fadeOut(300);
        }
        $('#selectAll').prop('checked', $('.select-item:checked').length === $('.select-item').length);
    }
    
    window.clearSelection = function() {
        selectedItems = [];
        $('.select-item').prop('checked', false);
        $('#selectAll').prop('checked', false);
        $('.bulk-actions').fadeOut(300);
    };
    
    // Save search
    $('#saveSearch').on('click', function() {
        const params = $('#filterForm').serialize();
        localStorage.setItem('savedUsersSearch', params);
        Swal.fire({ title: 'تم حفظ معايير البحث', icon: 'success', timer: 2000, showConfirmButton: false });
    });
});

function approveUser(userId) {
    confirmDialog('تأكيد الموافقة', 'هل أنت متأكد من الموافقة على هذا المستخدم؟').then((result) => {
        if (result.isConfirmed) {
            $('#approve-form').attr('action', '/admin/users/' + userId + '/approve').submit();
        }
    });
}

function rejectUser(userId) {
    currentUserId = userId;
    $('#rejectModal').removeClass('hidden');
}

function closeRejectModal() {
    $('#rejectModal').addClass('hidden');
    $('#rejectReason').val('');
}

$('#confirmRejectBtn').on('click', function() {
    const reason = $('#rejectReason').val();
    if (!reason) {
        Swal.fire({ title: 'تنبيه', text: 'الرجاء إدخال سبب الرفض', icon: 'warning' });
        return;
    }
    $('#rejection_reason').val(reason);
    $('#reject-form').attr('action', '/admin/users/' + currentUserId + '/reject').submit();
});

function toggleStatus(userId) {
    confirmDialog('تأكيد تغيير الحالة', 'هل أنت متأكد من تغيير حالة هذا المستخدم؟').then((result) => {
        if (result.isConfirmed) {
            $('#toggle-status-form').attr('action', '/admin/users/' + userId + '/toggle-status').submit();
        }
    });
}

function exportUsers(format) {
    const params = $('#filterForm').serialize();
    window.location.href = '{{ route("admin.users.export") }}?format=' + format + '&' + params;
}

function bulkDelete() { alert('سيتم حذف ' + selectedItems.length + ' مستخدم'); }
function bulkActivate() { alert('سيتم تفعيل ' + selectedItems.length + ' مستخدم'); }

function rand_color() {
    const colors = ['#6366f1', '#8b5cf6', '#ec4899', '#f43f5e', '#f97316', '#f59e0b', '#10b981', '#06b6d4', '#3b82f6'];
    return colors[Math.floor(Math.random() * colors.length)];
}
</script>
@endsection