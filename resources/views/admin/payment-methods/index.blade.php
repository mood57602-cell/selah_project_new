@extends('admin.layouts.master')

@section('title', 'طرق الدفع')
@section('page-title', 'طرق الدفع')

@section('page-actions')
<div class="flex items-center gap-2 flex-wrap">
    <a href="{{ route('admin.payment-methods.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-primary-500 hover:bg-primary-600 text-white rounded-xl transition-all duration-300 shadow-md hover:shadow-lg transform hover:-translate-y-0.5">
        <i class="fas fa-plus-circle"></i>
        <span class="hidden sm:inline">إضافة طريقة دفع جديدة</span>
    </a>
</div>
@endsection

@section('content')
<!-- Stats Cards -->
<div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-6">
    <div class="relative rounded-2xl overflow-hidden bg-gradient-to-br from-indigo-500 to-indigo-700">
        <div class="relative p-4">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-white/70 text-xs">إجمالي طرق الدفع</p>
                    <p class="text-2xl font-bold text-white">{{ number_format($methods->total()) }}</p>
                </div>
                <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">
                    <i class="fas fa-credit-card text-white text-lg"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="relative rounded-2xl overflow-hidden bg-gradient-to-br from-emerald-500 to-emerald-700">
        <div class="relative p-4">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-white/70 text-xs">نشطة</p>
                    <p class="text-2xl font-bold text-white">{{ number_format($methods->where('is_active', true)->count()) }}</p>
                </div>
                <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">
                    <i class="fas fa-check-circle text-white text-lg"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="relative rounded-2xl overflow-hidden bg-gradient-to-br from-amber-500 to-amber-700">
        <div class="relative p-4">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-white/70 text-xs">غير نشطة</p>
                    <p class="text-2xl font-bold text-white">{{ number_format($methods->where('is_active', false)->count()) }}</p>
                </div>
                <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">
                    <i class="fas fa-ban text-white text-lg"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="relative rounded-2xl overflow-hidden bg-gradient-to-br from-purple-500 to-purple-700">
        <div class="relative p-4">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-white/70 text-xs">إجمالي المعاملات</p>
                    <p class="text-2xl font-bold text-white">{{ number_format($methods->sum('transactions_count')) }}</p>
                </div>
                <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">
                    <i class="fas fa-exchange-alt text-white text-lg"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Methods Table -->
<div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg border border-secondary-200 dark:border-secondary-700 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full min-w-[800px]">
            <thead class="bg-secondary-50 dark:bg-secondary-700/50 border-b border-secondary-200 dark:border-secondary-700">
                <tr class="text-right">
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">#</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">اسم طريقة الدفع</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">الحالة</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500 hidden md:table-cell">عدد الطلبات</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500 hidden lg:table-cell">عدد المعاملات</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500 hidden xl:table-cell">إجمالي المبالغ</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500 hidden lg:table-cell">تاريخ الإنشاء</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                @forelse($methods as $method)
                <tr class="border-b border-secondary-100 dark:border-secondary-700 hover:bg-secondary-50 dark:hover:bg-secondary-700/30 transition-all">
                    <td class="px-4 py-3 text-secondary-600 dark:text-secondary-400">{{ $loop->iteration + ($methods->currentPage() - 1) * $methods->perPage() }}</td>
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-primary-100 dark:bg-primary-900/30 flex items-center justify-center">
                                <i class="fas fa-credit-card text-primary-500"></i>
                            </div>
                            <div>
                                <div class="font-semibold text-secondary-800 dark:text-white">{{ $method->name }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-4 py-3">
                        @if($method->is_active)
                            <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> نشط
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs bg-rose-100 text-rose-700 dark:bg-rose-900/30 dark:text-rose-400">
                                <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span> غير نشط
                            </span>
                        @endif
                    </td>
                    <td class="px-4 py-3 hidden md:table-cell">
                        <span class="inline-flex items-center gap-1 text-secondary-600 dark:text-secondary-400">
                            <i class="fas fa-shopping-cart text-secondary-400 text-xs"></i>
                            {{ number_format($method->orders_count ?? $method->orders()->count()) }}
                        </span>
                    </td>
                    <td class="px-4 py-3 hidden lg:table-cell">
                        <span class="inline-flex items-center gap-1 text-secondary-600 dark:text-secondary-400">
                            <i class="fas fa-exchange-alt text-secondary-400 text-xs"></i>
                            {{ number_format($method->transactions_count ?? $method->transactions()->count()) }}
                        </span>
                    </td>
                    <td class="px-4 py-3 hidden xl:table-cell">
                        <span class="font-semibold text-emerald-600 dark:text-emerald-400">
                            {{ number_format($method->transactions()->where('status', 'ناجحة')->sum('amount'), 2) }}
                        </span>
                        <span class="text-xs text-secondary-400">ريال</span>
                    </td>
                    <td class="px-4 py-3 hidden lg:table-cell text-secondary-500 text-sm">{{ $method->created_at->format('Y-m-d') }}</td>
                    <td class="px-4 py-3">
                        <div class="flex gap-1">
                            <a href="{{ route('admin.payment-methods.show', $method->id) }}" class="w-8 h-8 rounded-lg bg-info-100 dark:bg-info-900/30 text-info-600 hover:bg-info-500 hover:text-white transition-all" title="عرض">
                                <i class="fas fa-eye text-sm"></i>
                            </a>
                            <a href="{{ route('admin.payment-methods.edit', $method->id) }}" class="w-8 h-8 rounded-lg bg-amber-100 dark:bg-amber-900/30 text-amber-600 hover:bg-amber-500 hover:text-white transition-all" title="تعديل">
                                <i class="fas fa-edit text-sm"></i>
                            </a>
                            <button onclick="toggleStatus({{ $method->id }})" class="w-8 h-8 rounded-lg {{ $method->is_active ? 'bg-secondary-100 text-secondary-600 hover:bg-secondary-500' : 'bg-emerald-100 text-emerald-600 hover:bg-emerald-500' }} hover:text-white transition-all" title="{{ $method->is_active ? 'تعطيل' : 'تفعيل' }}">
                                <i class="fas {{ $method->is_active ? 'fa-ban' : 'fa-check-circle' }} text-sm"></i>
                            </button>
                            <button onclick="deleteMethod({{ $method->id }})" class="w-8 h-8 rounded-lg bg-rose-100 dark:bg-rose-900/30 text-rose-600 hover:bg-rose-500 hover:text-white transition-all" title="حذف">
                                <i class="fas fa-trash text-sm"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-4 py-12 text-center">
                        <div class="text-center">
                            <div class="w-20 h-20 mx-auto bg-secondary-100 dark:bg-secondary-700 rounded-full flex items-center justify-center mb-4">
                                <i class="fas fa-credit-card text-3xl text-secondary-400"></i>
                            </div>
                            <h5 class="text-secondary-800 dark:text-white font-bold">لا توجد طرق دفع</h5>
                            <p class="text-secondary-500 text-sm mt-1">لم يتم إضافة أي طرق دفع بعد</p>
                            <a href="{{ route('admin.payment-methods.create') }}" class="inline-flex items-center gap-2 mt-4 px-5 py-2 bg-primary-500 hover:bg-primary-600 text-white rounded-lg transition-all">
                                <i class="fas fa-plus-circle"></i> إضافة طريقة دفع جديدة
                            </a>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    @if($methods->hasPages())
    <div class="p-4 border-t border-secondary-200 dark:border-secondary-700 flex flex-wrap items-center justify-between gap-3">
        <div class="text-sm text-secondary-500">
            عرض {{ $methods->firstItem() }} - {{ $methods->lastItem() }} من {{ $methods->total() }} طريقة دفع
        </div>
        <div>
            {{ $methods->appends(request()->query())->links('pagination::tailwind') }}
        </div>
    </div>
    @endif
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
function toggleStatus(methodId) {
    confirmDialog('تغيير الحالة', 'هل أنت متأكد من تغيير حالة طريقة الدفع هذه؟').then((result) => {
        if (result.isConfirmed) {
            $('#toggle-status-form').attr('action', '{{ url("admin/payment-methods") }}/' + methodId + '/toggle');
            $('#toggle-status-form').submit();
        }
    });
}

function deleteMethod(methodId) {
    confirmDialog('تأكيد الحذف', 'هل أنت متأكد من حذف طريقة الدفع هذه؟ لا يمكن التراجع عن هذا الإجراء.').then((result) => {
        if (result.isConfirmed) {
            $('#delete-form').attr('action', '{{ url("admin/payment-methods") }}/' + methodId);
            $('#delete-form').submit();
        }
    });
}
</script>
@endsection