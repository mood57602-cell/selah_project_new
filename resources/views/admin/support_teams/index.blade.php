@extends('admin.layouts.master')

@section('title', 'فريق الدعم')
@section('page-title', 'فريق الدعم الفني')

@section('page-actions')
<div class="flex items-center gap-2 flex-wrap">
    <a href="{{ route('admin.support-teams.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-primary-500 hover:bg-primary-600 text-white rounded-xl transition-all duration-300 shadow-md hover:shadow-lg transform hover:-translate-y-0.5">
        <i class="fas fa-plus-circle"></i>
        <span class="hidden sm:inline">إضافة موظف دعم</span>
    </a>
    <div class="relative">
        <button type="button" class="inline-flex items-center gap-2 px-3 py-2.5 border border-primary-500 text-primary-600 hover:bg-primary-50 dark:hover:bg-primary-900/20 rounded-xl transition-all duration-300" id="exportDropdownBtn">
            <i class="fas fa-download"></i>
            <i class="fas fa-chevron-down text-xs"></i>
        </button>
        <div class="absolute left-0 mt-2 w-64 bg-white dark:bg-secondary-800 rounded-xl shadow-xl border border-secondary-200 dark:border-secondary-700 z-50 hidden" id="exportDropdownMenu">
            <div class="p-3 border-b border-secondary-200 dark:border-secondary-700">
                <h6 class="font-semibold text-secondary-700 dark:text-secondary-300">تصدير البيانات</h6>
            </div>
            <div class="p-2">
                <button onclick="exportTeams('excel')" class="flex items-center gap-3 w-full px-3 py-2 rounded-lg hover:bg-secondary-50 dark:hover:bg-secondary-700 transition-all">
                    <div class="w-10 h-10 bg-emerald-50 dark:bg-emerald-900/20 rounded-lg flex items-center justify-center">
                        <i class="fas fa-file-excel text-emerald-500 text-lg"></i>
                    </div>
                    <div class="flex-1 text-right">
                        <span class="block text-secondary-700 dark:text-secondary-300">تصدير Excel</span>
                        <small class="text-secondary-400 text-xs">ملف جدولي متكامل</small>
                    </div>
                </button>
                <button onclick="exportTeams('pdf')" class="flex items-center gap-3 w-full px-3 py-2 rounded-lg hover:bg-secondary-50 dark:hover:bg-secondary-700 transition-all">
                    <div class="w-10 h-10 bg-rose-50 dark:bg-rose-900/20 rounded-lg flex items-center justify-center">
                        <i class="fas fa-file-pdf text-rose-500 text-lg"></i>
                    </div>
                    <div class="flex-1 text-right">
                        <span class="block text-secondary-700 dark:text-secondary-300">تصدير PDF</span>
                        <small class="text-secondary-400 text-xs">تقرير جاهز للطباعة</small>
                    </div>
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('content')
<!-- Stats Cards - تصميم محسن ومتجاوب -->
<div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <!-- Total Support Teams -->
    <div class="group relative rounded-2xl overflow-hidden bg-gradient-to-br from-primary-500 to-primary-700 shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
        <div class="absolute inset-0 bg-black/0 group-hover:bg-black/5 transition-all duration-300"></div>
        <div class="relative p-5">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-white/70 text-sm mb-1">إجمالي فريق الدعم</p>
                    <p class="text-3xl font-bold text-white">{{ number_format($teams->total()) }}</p>
                </div>
                <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
                    <i class="fas fa-headset text-white text-xl"></i>
                </div>
            </div>
            <div class="mt-3 flex items-center gap-1 text-white/70 text-xs">
                <i class="fas fa-users"></i>
                <span>{{ number_format($teams->count()) }} في هذه الصفحة</span>
            </div>
        </div>
    </div>

    <!-- Active -->
    <div class="group relative rounded-2xl overflow-hidden bg-gradient-to-br from-emerald-500 to-emerald-700 shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
        <div class="absolute inset-0 bg-black/0 group-hover:bg-black/5 transition-all duration-300"></div>
        <div class="relative p-5">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-white/70 text-sm mb-1">النشطين</p>
                    <p class="text-3xl font-bold text-white">{{ number_format($activeCount) }}</p>
                </div>
                <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
                    <i class="fas fa-check-circle text-white text-xl"></i>
                </div>
            </div>
            <div class="mt-3">
                <div class="w-full h-1.5 bg-white/20 rounded-full overflow-hidden">
                    <div class="h-full bg-white rounded-full transition-all" style="width: {{ $teams->total() > 0 ? ($activeCount / $teams->total() * 100) : 0 }}%"></div>
                </div>
                <span class="text-white/60 text-xs mt-1 inline-block">{{ number_format($teams->total() > 0 ? ($activeCount / $teams->total() * 100) : 0, 1) }}% من الإجمالي</span>
            </div>
        </div>
    </div>

    <!-- Inactive -->
    <div class="group relative rounded-2xl overflow-hidden bg-gradient-to-br from-amber-500 to-amber-700 shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
        <div class="absolute inset-0 bg-black/0 group-hover:bg-black/5 transition-all duration-300"></div>
        <div class="relative p-5">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-white/70 text-sm mb-1">غير النشطين</p>
                    <p class="text-3xl font-bold text-white">{{ number_format($inactiveCount) }}</p>
                </div>
                <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
                    <i class="fas fa-user-clock text-white text-xl"></i>
                </div>
            </div>
            <div class="mt-3">
                <span class="text-white/60 text-xs">{{ number_format($teams->total() > 0 ? ($inactiveCount / $teams->total() * 100) : 0, 1) }}% من الإجمالي</span>
            </div>
        </div>
    </div>

    <!-- Areas Covered -->
    <div class="group relative rounded-2xl overflow-hidden bg-gradient-to-br from-info-500 to-info-700 shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
        <div class="absolute inset-0 bg-black/0 group-hover:bg-black/5 transition-all duration-300"></div>
        <div class="relative p-5">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-white/70 text-sm mb-1">المناطق المغطاة</p>
                    <p class="text-3xl font-bold text-white">{{ number_format($areasCount) }}</p>
                </div>
                <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
                    <i class="fas fa-map-marker-alt text-white text-xl"></i>
                </div>
            </div>
            <div class="mt-3">
                <span class="text-white/60 text-xs">منطقة مختلفة</span>
            </div>
        </div>
    </div>
</div>

<!-- Filter Card - تصميم محسن -->
<div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg border border-secondary-200 dark:border-secondary-700 mb-6 overflow-hidden">
    <div class="p-4 bg-secondary-50 dark:bg-secondary-700/50 border-b border-secondary-200 dark:border-secondary-700 flex items-center justify-between cursor-pointer" data-toggle="collapse" data-target="#filterCollapse">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-primary-100 dark:bg-primary-900/30 rounded-xl flex items-center justify-center">
                <i class="fas fa-sliders-h text-primary-500"></i>
            </div>
            <div>
                <h5 class="font-bold text-secondary-800 dark:text-white">فلترة الموظفين</h5>
                <small class="text-secondary-500">{{ $teams->total() }} موظف متاح</small>
            </div>
        </div>
        <div class="flex items-center gap-3">
            <span class="px-3 py-1 bg-primary-500 text-white text-sm rounded-full">{{ $teams->total() }}</span>
            <i class="fas fa-chevron-up text-secondary-500 transition-transform duration-200"></i>
        </div>
    </div>
    
    <div class="collapse show p-4 border-t border-secondary-200 dark:border-secondary-700" id="filterCollapse">
        <form method="GET" action="{{ route('admin.support-teams.index') }}" id="filterForm">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-secondary-700 dark:text-secondary-300 mb-2">بحث</label>
                    <div class="relative">
                        <i class="fas fa-search absolute right-3 top-1/2 -translate-y-1/2 text-secondary-400"></i>
                        <input type="text" name="search" class="w-full pr-10 pl-4 py-2.5 border border-secondary-300 dark:border-secondary-600 rounded-xl focus:ring-2 focus:ring-primary-500" placeholder="اسم، بريد، هاتف..." value="{{ request('search') }}">
                    </div>
                </div>
                
                <div>
                    <label class="block text-sm font-semibold text-secondary-700 dark:text-secondary-300 mb-2">المنطقة</label>
                    <select name="area_id" class="w-full px-4 py-2.5 border border-secondary-300 dark:border-secondary-600 rounded-xl focus:ring-2 focus:ring-primary-500">
                        <option value="">كل المناطق</option>
                        @foreach($areas as $area)
                            <option value="{{ $area->id }}" {{ request('area_id') == $area->id ? 'selected' : '' }}>{{ $area->name }}</option>
                        @endforeach
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm font-semibold text-secondary-700 dark:text-secondary-300 mb-2">الحالة</label>
                    <select name="status" class="w-full px-4 py-2.5 border border-secondary-300 dark:border-secondary-600 rounded-xl focus:ring-2 focus:ring-primary-500">
                        <option value="">الكل</option>
                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>نشط</option>
                        <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>معطل</option>
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm font-semibold text-secondary-700 dark:text-secondary-300 mb-2">ترتيب حسب</label>
                    <select name="sort" class="w-full px-4 py-2.5 border border-secondary-300 dark:border-secondary-600 rounded-xl focus:ring-2 focus:ring-primary-500">
                        <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>الأحدث</option>
                        <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>الأقدم</option>
                        <option value="name_asc" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>الاسم (أ-ي)</option>
                        <option value="name_desc" {{ request('sort') == 'name_desc' ? 'selected' : '' }}>الاسم (ي-أ)</option>
                    </select>
                </div>
            </div>
            
            <div class="flex flex-wrap gap-3 mt-4">
                <button type="submit" class="px-5 py-2.5 bg-primary-500 hover:bg-primary-600 text-white rounded-xl transition-all flex items-center gap-2">
                    <i class="fas fa-search"></i> بحث
                </button>
                <a href="{{ route('admin.support-teams.index') }}" class="px-5 py-2.5 bg-secondary-200 dark:bg-secondary-700 text-secondary-700 dark:text-secondary-300 rounded-xl hover:bg-secondary-300 transition-all flex items-center gap-2">
                    <i class="fas fa-redo-alt"></i> إعادة تعيين
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Teams Table - تصميم محسن مع عرض Grid للشاشات الصغيرة -->
<div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg border border-secondary-200 dark:border-secondary-700 overflow-hidden">
    <!-- View Toggle -->
    <div class="p-4 bg-secondary-50 dark:bg-secondary-700/50 border-b border-secondary-200 dark:border-secondary-700 flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-primary-100 dark:bg-primary-900/30 rounded-xl flex items-center justify-center">
                <i class="fas fa-headset text-primary-500"></i>
            </div>
            <div>
                <h5 class="font-bold text-secondary-800 dark:text-white">قائمة فريق الدعم</h5>
                <small class="text-secondary-500">إجمالي {{ $teams->total() }} موظف دعم</small>
            </div>
        </div>
        <div class="view-options flex bg-secondary-200 dark:bg-secondary-700 rounded-lg p-1">
            <button class="view-option w-9 h-9 rounded-lg flex items-center justify-center transition-all active bg-primary-500 text-white" data-view="list" data-tooltip="عرض كقائمة">
                <i class="fas fa-list text-sm"></i>
            </button>
            <button class="view-option w-9 h-9 rounded-lg flex items-center justify-center transition-all text-secondary-600 hover:bg-secondary-300" data-view="grid" data-tooltip="عرض كبطاقات">
                <i class="fas fa-th-large text-sm"></i>
            </button>
        </div>
    </div>

    <!-- List View - محسن للشاشات الصغيرة -->
    <div class="view-list active overflow-x-auto">
        <div class="min-w-[800px]">
            <table class="w-full">
                <thead class="bg-secondary-50 dark:bg-secondary-700/50 border-b border-secondary-200 dark:border-secondary-700">
                    <tr class="text-right">
                        <th class="px-4 py-3 text-xs font-semibold text-secondary-500">#</th>
                        <th class="px-4 py-3 text-xs font-semibold text-secondary-500">الاسم</th>
                        <th class="px-4 py-3 text-xs font-semibold text-secondary-500 hidden md:table-cell">معلومات الاتصال</th>
                        <th class="px-4 py-3 text-xs font-semibold text-secondary-500 hidden lg:table-cell">المنطقة</th>
                        <th class="px-4 py-3 text-xs font-semibold text-secondary-500">الحالة</th>
                        <th class="px-4 py-3 text-xs font-semibold text-secondary-500 hidden xl:table-cell">آخر نشاط</th>
                        <th class="px-4 py-3 text-xs font-semibold text-secondary-500">الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($teams as $team)
                    <tr class="border-b border-secondary-100 dark:border-secondary-700 hover:bg-secondary-50 dark:hover:bg-secondary-700/30 transition-all">
                        <td class="px-4 py-3 text-secondary-600">{{ $loop->iteration + ($teams->currentPage() - 1) * $teams->perPage() }}</td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl flex items-center justify-center text-white text-sm font-bold relative flex-shrink-0" style="background: linear-gradient(135deg, {{ rand_color() }}, {{ rand_color() }})">
                                    {{ strtoupper(substr(optional($team->user)->full_name ?? 'U', 0, 1)) }}
                                    @if(optional($team->user)->is_online ?? false)
                                        <span class="absolute -bottom-0.5 -right-0.5 w-3 h-3 bg-emerald-500 rounded-full border-2 border-white dark:border-secondary-800"></span>
                                    @endif
                                </div>
                                <div>
                                    <div class="font-semibold text-secondary-800 dark:text-white">{{ optional($team->user)->full_name ?? '—' }}</div>
                                    <div class="text-xs text-secondary-500">موظف دعم</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3 hidden md:table-cell">
                            <div class="space-y-1">
                                @if(optional($team->user)->email)
                                    <div class="flex items-center gap-2 text-sm">
                                        <i class="fas fa-envelope text-secondary-400 w-4"></i>
                                        <span class="truncate max-w-[150px]">{{ $team->user->email }}</span>
                                    </div>
                                @endif
                                @if(optional($team->user)->phone)
                                    <div class="flex items-center gap-2 text-sm" dir="ltr">
                                        <i class="fas fa-phone text-secondary-400 w-4"></i>
                                        <span>{{ $team->user->phone }}</span>
                                    </div>
                                @endif
                            </div>
                        </td>
                        <td class="px-4 py-3 hidden lg:table-cell">
                            @if(optional($team->area)->name)
                                <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs bg-info-100 text-info-700 dark:bg-info-900/30 dark:text-info-400">
                                    <i class="fas fa-map-marker-alt"></i> {{ $team->area->name }}
                                </span>
                            @else
                                <span class="text-secondary-400">—</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            @if(optional($team->user)->is_active)
                                <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> نشط
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs bg-rose-100 text-rose-700 dark:bg-rose-900/30 dark:text-rose-400">
                                    <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span> معطل
                                </span>
                            @endif
                        </td>
                        <td class="px-4 py-3 hidden xl:table-cell">
                            @if(optional($team->user)->last_activity)
                                <div class="text-secondary-600 text-sm">{{ $team->user->last_activity->format('Y/m/d') }}</div>
                                <div class="text-xs text-secondary-400">{{ $team->user->last_activity->diffForHumans() }}</div>
                            @else
                                <span class="text-secondary-400">—</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex gap-1 flex-wrap">
                                <a href="{{ route('admin.support-teams.show', $team->id) }}" class="w-8 h-8 rounded-lg bg-info-100 dark:bg-info-900/30 text-info-600 hover:bg-info-500 hover:text-white flex items-center justify-center transition-all" title="عرض">
                                    <i class="fas fa-eye text-sm"></i>
                                </a>
                                <a href="{{ route('admin.support-teams.edit', $team->id) }}" class="w-8 h-8 rounded-lg bg-amber-100 dark:bg-amber-900/30 text-amber-600 hover:bg-amber-500 hover:text-white transition-all" title="تعديل">
                                    <i class="fas fa-edit text-sm"></i>
                                </a>
                                <button onclick="toggleTeamStatus({{ $team->id }})" class="w-8 h-8 rounded-lg {{ optional($team->user)->is_active ? 'bg-secondary-100 text-secondary-600 hover:bg-secondary-500' : 'bg-emerald-100 text-emerald-600 hover:bg-emerald-500' }} hover:text-white transition-all" title="{{ optional($team->user)->is_active ? 'تعطيل' : 'تفعيل' }}">
                                    <i class="fas {{ optional($team->user)->is_active ? 'fa-ban' : 'fa-check-circle' }} text-sm"></i>
                                </button>
                                <button onclick="deleteTeam({{ $team->id }})" class="w-8 h-8 rounded-lg bg-rose-100 dark:bg-rose-900/30 text-rose-600 hover:bg-rose-500 hover:text-white transition-all" title="حذف">
                                    <i class="fas fa-trash text-sm"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-4 py-12 text-center">
                            <div class="text-center">
                                <div class="w-20 h-20 mx-auto bg-secondary-100 dark:bg-secondary-700 rounded-full flex items-center justify-center mb-4">
                                    <i class="fas fa-headset text-3xl text-secondary-400"></i>
                                </div>
                                <h5 class="text-secondary-800 dark:text-white font-bold">لا يوجد أعضاء في فريق الدعم</h5>
                                <p class="text-secondary-500 text-sm mt-1">قم بإضافة أول موظف دعم الآن</p>
                                <a href="{{ route('admin.support-teams.create') }}" class="inline-flex items-center gap-2 mt-4 px-5 py-2 bg-primary-500 hover:bg-primary-600 text-white rounded-lg transition-all">
                                    <i class="fas fa-plus-circle"></i> إضافة موظف دعم
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Grid View - عرض بطاقات محسن للشاشات الصغيرة -->
    <div class="view-grid hidden p-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
            @forelse($teams as $team)
            <div class="bg-white dark:bg-secondary-800 rounded-xl border border-secondary-200 dark:border-secondary-700 overflow-hidden hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
                <div class="h-24 flex items-center justify-center relative" style="background: linear-gradient(135deg, {{ rand_color() }}, {{ rand_color() }})">
                    <div class="w-16 h-16 rounded-full bg-white dark:bg-secondary-800 flex items-center justify-center text-2xl font-bold shadow-lg transform translate-y-8" style="color: {{ rand_color() }}">
                        {{ strtoupper(substr(optional($team->user)->full_name ?? 'U', 0, 1)) }}
                        @if(optional($team->user)->is_online ?? false)
                            <span class="absolute bottom-2 right-1/2 translate-x-1/2 w-3 h-3 bg-emerald-500 rounded-full border-2 border-white"></span>
                        @endif
                    </div>
                </div>
                <div class="p-4 pt-12 text-center">
                    <h6 class="font-bold text-secondary-800 dark:text-white">{{ optional($team->user)->full_name ?? '—' }}</h6>
                    <span class="text-xs text-secondary-500">موظف دعم</span>
                    
                    <div class="mt-3 space-y-1 text-sm text-right">
                        @if(optional($team->user)->email)
                            <div class="flex items-center gap-2">
                                <i class="fas fa-envelope text-secondary-400 w-4"></i>
                                <span class="truncate">{{ $team->user->email }}</span>
                            </div>
                        @endif
                        @if(optional($team->user)->phone)
                            <div class="flex items-center gap-2" dir="ltr">
                                <i class="fas fa-phone text-secondary-400 w-4"></i>
                                <span>{{ $team->user->phone }}</span>
                            </div>
                        @endif
                        @if(optional($team->area)->name)
                            <div class="flex items-center gap-2">
                                <i class="fas fa-map-marker-alt text-secondary-400 w-4"></i>
                                <span>{{ $team->area->name }}</span>
                            </div>
                        @endif
                    </div>
                    
                    <div class="flex justify-between items-center mt-3 pt-3 border-t border-secondary-100">
                        @if(optional($team->user)->is_active)
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400">
                                <span class="w-1 h-1 rounded-full bg-emerald-500"></span> نشط
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs bg-rose-100 text-rose-700 dark:bg-rose-900/30 dark:text-rose-400">
                                <span class="w-1 h-1 rounded-full bg-rose-500"></span> معطل
                            </span>
                        @endif
                        @if(optional($team->user)->last_activity)
                            <small class="text-secondary-400">{{ $team->user->last_activity->diffForHumans() }}</small>
                        @endif
                    </div>
                    
                    <div class="flex gap-1 justify-center mt-3 pt-3 border-t border-secondary-100">
                        <a href="{{ route('admin.support-teams.show', $team->id) }}" class="w-8 h-8 rounded-lg bg-info-100 text-info-600 hover:bg-info-500 hover:text-white transition-all" title="عرض">
                            <i class="fas fa-eye text-sm"></i>
                        </a>
                        <a href="{{ route('admin.support-teams.edit', $team->id) }}" class="w-8 h-8 rounded-lg bg-amber-100 text-amber-600 hover:bg-amber-500 hover:text-white transition-all" title="تعديل">
                            <i class="fas fa-edit text-sm"></i>
                        </a>
                        <button onclick="toggleTeamStatus({{ $team->id }})" class="w-8 h-8 rounded-lg {{ optional($team->user)->is_active ? 'bg-secondary-100 text-secondary-600 hover:bg-secondary-500' : 'bg-emerald-100 text-emerald-600 hover:bg-emerald-500' }} hover:text-white transition-all" title="{{ optional($team->user)->is_active ? 'تعطيل' : 'تفعيل' }}">
                            <i class="fas {{ optional($team->user)->is_active ? 'fa-ban' : 'fa-check-circle' }} text-sm"></i>
                        </button>
                        <button onclick="deleteTeam({{ $team->id }})" class="w-8 h-8 rounded-lg bg-rose-100 text-rose-600 hover:bg-rose-500 hover:text-white transition-all" title="حذف">
                            <i class="fas fa-trash text-sm"></i>
                        </button>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-span-full text-center py-12">
                <div class="w-20 h-20 mx-auto bg-secondary-100 dark:bg-secondary-700 rounded-full flex items-center justify-center mb-4">
                    <i class="fas fa-users-slash text-3xl text-secondary-400"></i>
                </div>
                <h5 class="text-secondary-800 dark:text-white font-bold">لا يوجد أعضاء</h5>
            </div>
            @endforelse
        </div>
    </div>

    <!-- Pagination -->
    @if($teams->hasPages())
    <div class="p-4 border-t border-secondary-200 dark:border-secondary-700 flex flex-wrap items-center justify-between gap-3">
        <div class="text-sm text-secondary-500">
            <i class="fas fa-chart-bar ml-2"></i>
            عرض {{ $teams->firstItem() }} - {{ $teams->lastItem() }} من {{ $teams->total() }} نتيجة
        </div>
        <div>
            {{ $teams->appends(request()->query())->links('pagination::tailwind') }}
        </div>
    </div>
    @endif
</div>

<!-- Delete Modal -->
<div id="deleteModal" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 hidden">
    <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-xl w-full max-w-sm mx-4">
        <div class="text-center p-6">
            <div class="w-16 h-16 mx-auto bg-rose-100 dark:bg-rose-900/30 rounded-full flex items-center justify-center mb-4">
                <i class="fas fa-exclamation-triangle text-rose-500 text-2xl"></i>
            </div>
            <h5 class="font-bold text-secondary-800 dark:text-white text-lg mb-2">تأكيد الحذف</h5>
            <p class="text-secondary-500 text-sm mb-6">هل أنت متأكد من حذف هذا الموظف؟ لا يمكن التراجع عن هذا الإجراء.</p>
            <div class="flex gap-3 justify-center">
                <button onclick="closeDeleteModal()" class="px-4 py-2 bg-secondary-200 rounded-lg hover:bg-secondary-300 transition-all">إلغاء</button>
                <button id="confirmDeleteBtn" class="px-4 py-2 bg-rose-500 hover:bg-rose-600 text-white rounded-lg transition-all">حذف</button>
            </div>
        </div>
    </div>
</div>

<!-- Hidden Forms -->
<form id="toggle-status-form" method="POST" class="hidden">
    @csrf
</form>
<form id="delete-form" method="POST" class="hidden">
    @csrf
    @method('DELETE')
</form>

<script>
let currentTeamId = null;

$(document).ready(function() {
    // Export dropdown
    $('#exportDropdownBtn').on('click', function(e) {
        e.stopPropagation();
        $('#exportDropdownMenu').toggleClass('hidden');
    });
    $(document).on('click', function() {
        $('#exportDropdownMenu').addClass('hidden');
    });
    
    // Filter collapse with animation
    $('[data-toggle="collapse"]').on('click', function() {
        const $target = $('#filterCollapse');
        const $icon = $(this).find('.fa-chevron-up, .fa-chevron-down');
        
        $target.slideToggle(300);
        $icon.toggleClass('fa-chevron-up fa-chevron-down');
    });
    
    // View switching
    $('.view-option').on('click', function() {
        const view = $(this).data('view');
        $('.view-option').removeClass('active bg-primary-500 text-white').addClass('text-secondary-600');
        $(this).addClass('active bg-primary-500 text-white');
        $('.view-list, .view-grid').addClass('hidden');
        if (view === 'list') {
            $('.view-list').removeClass('hidden');
        } else {
            $('.view-grid').removeClass('hidden');
        }
    });
});

function toggleTeamStatus(teamId) {
    confirmDialog('تغيير الحالة', 'هل أنت متأكد من تغيير حالة هذا الموظف؟').then((result) => {
        if (result.isConfirmed) {
            $('#toggle-status-form').attr('action', '{{ url("admin/support-teams") }}/' + teamId + '/toggle-status');
            $('#toggle-status-form').submit();
        }
    });
}

function deleteTeam(teamId) {
    currentTeamId = teamId;
    $('#deleteModal').removeClass('hidden');
}

function closeDeleteModal() {
    $('#deleteModal').addClass('hidden');
    currentTeamId = null;
}

$('#confirmDeleteBtn').on('click', function() {
    if (currentTeamId) {
        $('#delete-form').attr('action', '{{ url("admin/support-teams") }}/' + currentTeamId);
        $('#delete-form').submit();
    }
});

function exportTeams(format) {
    const params = $('#filterForm').serialize();
    window.location.href = '/admin/support-teams/export/' + format + '?' + params;
}

// Close modal on outside click
$('#deleteModal').on('click', function(e) {
    if (e.target === this) closeDeleteModal();
});

function rand_color() {
    const colors = ['#6366f1', '#8b5cf6', '#ec4899', '#f43f5e', '#f97316', '#f59e0b', '#10b981', '#06b6d4', '#3b82f6'];
    return colors[Math.floor(Math.random() * colors.length)];
}
</script>
@endsection