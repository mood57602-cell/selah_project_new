@extends('admin.layouts.master')

@section('title', 'إدارة المناطق')
@section('page-title', 'المناطق الجغرافية')

@section('page-actions')
<div class="flex items-center gap-2 flex-wrap">
    <a href="{{ route('admin.areas.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-primary-500 hover:bg-primary-600 text-white rounded-xl transition-all duration-300 shadow-md hover:shadow-lg transform hover:-translate-y-0.5">
        <i class="fas fa-plus-circle"></i>
        <span class="hidden sm:inline">إضافة منطقة جديدة</span>
    </a>
    <a href="{{ route('admin.areas.map') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-info-500 hover:bg-info-600 text-white rounded-xl transition-all duration-300 shadow-md hover:shadow-lg">
        <i class="fas fa-map"></i>
        <span class="hidden sm:inline">عرض الخريطة</span>
    </a>
</div>
@endsection

@section('content')
<!-- Stats Cards -->
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
    <div class="relative rounded-2xl overflow-hidden bg-gradient-to-br from-indigo-500 to-indigo-700">
        <div class="relative p-5">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-white/70 text-sm mb-1">إجمالي المناطق</p>
                    <p class="text-3xl font-bold text-white">{{ number_format($areas->total()) }}</p>
                </div>
                <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
                    <i class="fas fa-map-marker-alt text-white text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="relative rounded-2xl overflow-hidden bg-gradient-to-br from-emerald-500 to-emerald-700">
        <div class="relative p-5">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-white/70 text-sm mb-1">إجمالي المستخدمين</p>
                    <p class="text-3xl font-bold text-white">{{ number_format($areas->sum('users_count')) }}</p>
                </div>
                <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
                    <i class="fas fa-users text-white text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="relative rounded-2xl overflow-hidden bg-gradient-to-br from-amber-500 to-amber-700">
        <div class="relative p-5">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-white/70 text-sm mb-1">إجمالي المحلات</p>
                    <p class="text-3xl font-bold text-white">{{ number_format($areas->sum('stores_count')) }}</p>
                </div>
                <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
                    <i class="fas fa-store text-white text-xl"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Search & Filter -->
<div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg border border-secondary-200 dark:border-secondary-700 mb-6 overflow-hidden">
    <div class="p-4 border-b border-secondary-200 dark:border-secondary-700">
        <h5 class="font-bold text-secondary-800 dark:text-white">بحث وتصفية</h5>
    </div>
    <div class="p-4">
        <form method="GET" action="{{ route('admin.areas.index') }}">
            <div class="flex flex-col sm:flex-row gap-3">
                <div class="flex-1 relative">
                    <i class="fas fa-search absolute right-3 top-1/2 -translate-y-1/2 text-secondary-400"></i>
                    <input type="text" name="search" class="w-full pr-10 pl-4 py-2.5 border border-secondary-300 dark:border-secondary-600 rounded-xl focus:ring-2 focus:ring-primary-500" placeholder="بحث باسم المنطقة..." value="{{ request('search') }}">
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="px-5 py-2.5 bg-primary-500 hover:bg-primary-600 text-white rounded-xl transition-all flex items-center gap-2">
                        <i class="fas fa-search"></i> بحث
                    </button>
                    <a href="{{ route('admin.areas.index') }}" class="px-5 py-2.5 bg-secondary-200 dark:bg-secondary-700 text-secondary-700 dark:text-secondary-300 rounded-xl hover:bg-secondary-300 transition-all">
                        <i class="fas fa-redo-alt"></i>
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Areas Table -->
<div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg border border-secondary-200 dark:border-secondary-700 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full min-w-[800px]">
            <thead class="bg-secondary-50 dark:bg-secondary-700/50 border-b border-secondary-200 dark:border-secondary-700">
                <tr class="text-right">
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">#</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">اسم المنطقة</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500 hidden lg:table-cell">الإحداثيات</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">عدد المستخدمين</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500 hidden md:table-cell">عدد المحلات</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500 hidden lg:table-cell">تاريخ الإنشاء</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                @forelse($areas as $area)
                <tr class="border-b border-secondary-100 dark:border-secondary-700 hover:bg-secondary-50 dark:hover:bg-secondary-700/30 transition-all">
                    <td class="px-4 py-3 text-secondary-600 dark:text-secondary-400">{{ $loop->iteration + ($areas->currentPage() - 1) * $areas->perPage() }}</td>
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-primary-100 dark:bg-primary-900/30 flex items-center justify-center">
                                <i class="fas fa-map-pin text-primary-500"></i>
                            </div>
                            <div>
                                <div class="font-semibold text-secondary-800 dark:text-white">{{ $area->name }}</div>
                                <div class="text-xs text-secondary-500 block lg:hidden">{{ $area->center_latitude }}, {{ $area->center_longitude }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-4 py-3 hidden lg:table-cell text-secondary-500 text-sm font-mono">
                        {{ $area->center_latitude }}, {{ $area->center_longitude }}
                    </td>
                    <td class="px-4 py-3">
                        <span class="inline-flex items-center px-2 py-1 bg-blue-100 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 rounded-lg text-sm">
                            <i class="fas fa-users ml-1 text-xs"></i>
                            {{ number_format($area->users_count ?? $area->users()->count()) }}
                        </span>
                    </td>
                    <td class="px-4 py-3 hidden md:table-cell">
                        <span class="inline-flex items-center px-2 py-1 bg-emerald-100 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-400 rounded-lg text-sm">
                            <i class="fas fa-store ml-1 text-xs"></i>
                            {{ number_format($area->stores_count ?? $area->stores()->count()) }}
                        </span>
                    </td>
                    <td class="px-4 py-3 hidden lg:table-cell text-secondary-500 text-sm">{{ $area->created_at->format('Y-m-d') }}</td>
                    <td class="px-4 py-3">
                        <div class="flex gap-1">
                            <a href="{{ route('admin.areas.show', $area->id) }}" class="w-8 h-8 rounded-lg bg-info-100 dark:bg-info-900/30 text-info-600 hover:bg-info-500 hover:text-white transition-all" title="عرض التفاصيل">
                                <i class="fas fa-eye text-sm"></i>
                            </a>
                            <a href="{{ route('admin.areas.edit', $area->id) }}" class="w-8 h-8 rounded-lg bg-amber-100 dark:bg-amber-900/30 text-amber-600 hover:bg-amber-500 hover:text-white transition-all" title="تعديل">
                                <i class="fas fa-edit text-sm"></i>
                            </a>
                            <button onclick="confirmDelete({{ $area->id }})" class="w-8 h-8 rounded-lg bg-rose-100 dark:bg-rose-900/30 text-rose-600 hover:bg-rose-500 hover:text-white transition-all" title="حذف">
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
                                <i class="fas fa-map-marker-alt text-3xl text-secondary-400"></i>
                            </div>
                            <h5 class="text-secondary-800 dark:text-white font-bold">لا توجد مناطق</h5>
                            <p class="text-secondary-500 text-sm mt-1">لم يتم إضافة أي مناطق بعد</p>
                            <a href="{{ route('admin.areas.create') }}" class="inline-flex items-center gap-2 mt-4 px-5 py-2 bg-primary-500 hover:bg-primary-600 text-white rounded-lg transition-all">
                                <i class="fas fa-plus-circle"></i> إضافة منطقة جديدة
                            </a>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    @if($areas->hasPages())
    <div class="p-4 border-t border-secondary-200 dark:border-secondary-700 flex flex-wrap items-center justify-between gap-3">
        <div class="text-sm text-secondary-500">
            عرض {{ $areas->firstItem() }} - {{ $areas->lastItem() }} من {{ $areas->total() }} منطقة
        </div>
        <div>
            {{ $areas->appends(request()->query())->links('pagination::tailwind') }}
        </div>
    </div>
    @endif
</div>

<!-- Delete Form -->
<form id="delete-form" method="POST" class="hidden">
    @csrf
    @method('DELETE')
</form>

<script>
function confirmDelete(areaId) {
    confirmDialog('تأكيد الحذف', 'هل أنت متأكد من حذف هذه المنطقة؟ لا يمكن التراجع عن هذا الإجراء.').then((result) => {
        if (result.isConfirmed) {
            $('#delete-form').attr('action', '{{ url("admin/areas") }}/' + areaId);
            $('#delete-form').submit();
        }
    });
}
</script>
@endsection