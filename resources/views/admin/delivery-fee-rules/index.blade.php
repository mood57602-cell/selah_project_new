@extends('admin.layouts.master')

@section('title', 'قواعد رسوم التوصيل')
@section('page-title', 'قواعد رسوم التوصيل')

@section('page-actions')
<div class="flex items-center gap-2 flex-wrap">
    <a href="{{ route('admin.delivery-fee-rules.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-primary-500 hover:bg-primary-600 text-white rounded-xl transition-all duration-300 shadow-md hover:shadow-lg transform hover:-translate-y-0.5">
        <i class="fas fa-plus-circle"></i>
        <span class="hidden sm:inline">إضافة قاعدة جديدة</span>
    </a>
</div>
@endsection

@section('content')
<!-- Stats Cards -->
<div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4 mb-6">
    <div class="relative rounded-2xl overflow-hidden bg-gradient-to-br from-indigo-500 to-indigo-700">
        <div class="relative p-4">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-white/70 text-xs">إجمالي القواعد</p>
                    <p class="text-2xl font-bold text-white">{{ number_format($rules->total()) }}</p>
                </div>
                <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">
                    <i class="fas fa-ruler text-white text-lg"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="relative rounded-2xl overflow-hidden bg-gradient-to-br from-emerald-500 to-emerald-700">
        <div class="relative p-4">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-white/70 text-xs">مناطق الانطلاق</p>
                    <p class="text-2xl font-bold text-white">{{ number_format($rules->pluck('from_area_id')->unique()->count()) }}</p>
                </div>
                <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">
                    <i class="fas fa-location-arrow text-white text-lg"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="relative rounded-2xl overflow-hidden bg-gradient-to-br from-amber-500 to-amber-700">
        <div class="relative p-4">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-white/70 text-xs">مناطق الوصول</p>
                    <p class="text-2xl font-bold text-white">{{ number_format($rules->pluck('to_area_id')->unique()->count()) }}</p>
                </div>
                <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">
                    <i class="fas fa-flag-checkered text-white text-lg"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="relative rounded-2xl overflow-hidden bg-gradient-to-br from-purple-500 to-purple-700">
        <div class="relative p-4">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-white/70 text-xs">متوسط الرسوم الأساسية</p>
                    <p class="text-xl font-bold text-white">{{ number_format($rules->avg('base_fee') ?? 0, 2) }}</p>
                    <p class="text-xs text-white/50">ريال</p>
                </div>
                <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">
                    <i class="fas fa-dollar-sign text-white text-lg"></i>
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
                <h5 class="font-bold text-secondary-800 dark:text-white">فلترة القواعد</h5>
                <small class="text-secondary-500">{{ $rules->total() }} قاعدة متاحة</small>
            </div>
        </div>
        <div class="flex items-center gap-3">
            <span class="px-3 py-1 bg-primary-500 text-white text-sm rounded-full">{{ $rules->total() }}</span>
            <i class="fas fa-chevron-up text-secondary-500"></i>
        </div>
    </div>
    
    <div class="collapse show p-4 border-t border-secondary-200 dark:border-secondary-700" id="filterCollapse">
        <form method="GET" action="{{ route('admin.delivery-fee-rules.index') }}" id="filterForm">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm text-secondary-600 dark:text-secondary-400 mb-1">منطقة الانطلاق</label>
                    <select name="from_area_id" class="w-full px-3 py-2 border border-secondary-300 dark:border-secondary-600 rounded-lg">
                        <option value="">الكل</option>
                        @foreach($areas as $area)
                            <option value="{{ $area->id }}" {{ request('from_area_id') == $area->id ? 'selected' : '' }}>{{ $area->name }}</option>
                        @endforeach
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm text-secondary-600 dark:text-secondary-400 mb-1">منطقة الوصول</label>
                    <select name="to_area_id" class="w-full px-3 py-2 border border-secondary-300 dark:border-secondary-600 rounded-lg">
                        <option value="">الكل</option>
                        @foreach($areas as $area)
                            <option value="{{ $area->id }}" {{ request('to_area_id') == $area->id ? 'selected' : '' }}>{{ $area->name }}</option>
                        @endforeach
                    </select>
                </div>
                
                <div class="flex items-end gap-2">
                    <button type="submit" class="flex-1 px-5 py-2 bg-primary-500 hover:bg-primary-600 text-white rounded-lg transition-all flex items-center justify-center gap-2">
                        <i class="fas fa-search"></i> بحث
                    </button>
                    <a href="{{ route('admin.delivery-fee-rules.index') }}" class="px-5 py-2 bg-secondary-200 dark:bg-secondary-700 text-secondary-700 dark:text-secondary-300 rounded-lg hover:bg-secondary-300 transition-all">
                        <i class="fas fa-redo-alt"></i>
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Rules Table -->
<div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg border border-secondary-200 dark:border-secondary-700 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full min-w-[900px]">
            <thead class="bg-secondary-50 dark:bg-secondary-700/50 border-b border-secondary-200 dark:border-secondary-700">
                <tr class="text-right">
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">#</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">منطقة الانطلاق</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">منطقة الوصول</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">الرسوم الأساسية</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500 hidden md:table-cell">رسوم الكيلومتر</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500 hidden lg:table-cell">أقل مسافة</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500 hidden lg:table-cell">أقصى مسافة</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rules as $rule)
                <tr class="border-b border-secondary-100 dark:border-secondary-700 hover:bg-secondary-50 dark:hover:bg-secondary-700/30 transition-all">
                    <td class="px-4 py-3 text-secondary-600 dark:text-secondary-400">{{ $loop->iteration + ($rules->currentPage() - 1) * $rules->perPage() }}</td>
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 rounded-lg bg-primary-100 dark:bg-primary-900/30 flex items-center justify-center">
                                <i class="fas fa-map-pin text-primary-500 text-sm"></i>
                            </div>
                            <span class="font-semibold text-secondary-800 dark:text-white">{{ $rule->fromArea->name }}</span>
                        </div>
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 rounded-lg bg-emerald-100 dark:bg-emerald-900/30 flex items-center justify-center">
                                <i class="fas fa-flag-checkered text-emerald-500 text-sm"></i>
                            </div>
                            <span class="font-semibold text-secondary-800 dark:text-white">{{ $rule->toArea->name }}</span>
                        </div>
                    </td>
                    <td class="px-4 py-3">
                        <span class="font-semibold text-primary-600">{{ number_format($rule->base_fee, 2) }}</span>
                        <span class="text-xs text-secondary-400">ريال</span>
                    </td>
                    <td class="px-4 py-3 hidden md:table-cell">
                        <span class="text-secondary-600">{{ number_format($rule->per_km_fee, 2) }}</span>
                        <span class="text-xs text-secondary-400">ريال/كم</span>
                    </td>
                    <td class="px-4 py-3 hidden lg:table-cell text-secondary-500">{{ $rule->min_distance_km }} كم</span></td>
                    <td class="px-4 py-3 hidden lg:table-cell text-secondary-500">{{ $rule->max_distance_km }} كم</span></td>
                    <td class="px-4 py-3">
                        <div class="flex gap-1">
                            <a href="{{ route('admin.delivery-fee-rules.show', $rule->id) }}" class="w-8 h-8 rounded-lg bg-info-100 dark:bg-info-900/30 text-info-600 hover:bg-info-500 hover:text-white transition-all" title="عرض">
                                <i class="fas fa-eye text-sm"></i>
                            </a>
                            <a href="{{ route('admin.delivery-fee-rules.edit', $rule->id) }}" class="w-8 h-8 rounded-lg bg-amber-100 dark:bg-amber-900/30 text-amber-600 hover:bg-amber-500 hover:text-white transition-all" title="تعديل">
                                <i class="fas fa-edit text-sm"></i>
                            </a>
                            <button onclick="testRule({{ $rule->id }})" class="w-8 h-8 rounded-lg bg-purple-100 dark:bg-purple-900/30 text-purple-600 hover:bg-purple-500 hover:text-white transition-all" title="اختبار القاعدة">
                                <i class="fas fa-calculator text-sm"></i>
                            </button>
                            <button onclick="deleteRule({{ $rule->id }})" class="w-8 h-8 rounded-lg bg-rose-100 dark:bg-rose-900/30 text-rose-600 hover:bg-rose-500 hover:text-white transition-all" title="حذف">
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
                                <i class="fas fa-dollar-sign text-3xl text-secondary-400"></i>
                            </div>
                            <h5 class="text-secondary-800 dark:text-white font-bold">لا توجد قواعد رسوم توصيل</h5>
                            <p class="text-secondary-500 text-sm mt-1">لم يتم إضافة أي قواعد بعد</p>
                            <a href="{{ route('admin.delivery-fee-rules.create') }}" class="inline-flex items-center gap-2 mt-4 px-5 py-2 bg-primary-500 hover:bg-primary-600 text-white rounded-lg transition-all">
                                <i class="fas fa-plus-circle"></i> إضافة قاعدة جديدة
                            </a>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    @if($rules->hasPages())
    <div class="p-4 border-t border-secondary-200 dark:border-secondary-700 flex flex-wrap items-center justify-between gap-3">
        <div class="text-sm text-secondary-500">
            عرض {{ $rules->firstItem() }} - {{ $rules->lastItem() }} من {{ $rules->total() }} قاعدة
        </div>
        <div>
            {{ $rules->appends(request()->query())->links('pagination::tailwind') }}
        </div>
    </div>
    @endif
</div>

<!-- Test Modal -->
<div id="testModal" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 hidden">
    <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-xl w-full max-w-md mx-4">
        <div class="p-4 border-b border-secondary-200 dark:border-secondary-700 flex items-center justify-between">
            <h5 class="font-bold text-secondary-800 dark:text-white">اختبار قاعدة رسوم التوصيل</h5>
            <button onclick="closeTestModal()" class="text-secondary-400 hover:text-secondary-600">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="p-4">
            <div class="mb-4">
                <label class="block text-sm text-secondary-600 dark:text-secondary-400 mb-2">المسافة (كم)</label>
                <div class="relative">
                    <input type="number" step="0.1" id="testDistance" class="w-full px-4 py-3 border border-secondary-300 dark:border-secondary-600 rounded-xl focus:ring-2 focus:ring-primary-500" placeholder="أدخل المسافة">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-secondary-400 text-sm">كم</span>
                </div>
            </div>
            <div id="testResult" class="hidden mt-4 p-4 bg-emerald-50 dark:bg-emerald-900/20 rounded-xl border-r-4 border-emerald-500">
                <div class="flex items-center gap-3">
                    <i class="fas fa-check-circle text-emerald-500 text-xl"></i>
                    <div>
                        <p class="text-sm text-emerald-700 dark:text-emerald-300">
                            <strong>الرسوم المحسوبة:</strong>
                            <span id="calculatedFee" class="font-bold text-lg"></span>
                        </p>
                    </div>
                </div>
            </div>
        </div>
        <div class="p-4 border-t border-secondary-200 dark:border-secondary-700 flex justify-end gap-3">
            <button onclick="closeTestModal()" class="px-4 py-2 bg-secondary-200 rounded-lg">إلغاء</button>
            <button id="calculateTestBtn" class="px-4 py-2 bg-primary-500 hover:bg-primary-600 text-white rounded-lg transition-all">حساب</button>
        </div>
    </div>
</div>

<!-- Delete Form -->
<form id="delete-form" method="POST" class="hidden">
    @csrf
    @method('DELETE')
</form>

<script>
let currentRuleId = null;
let currentRuleData = null;

$(document).ready(function() {
    // Filter collapse
    $('[data-toggle="collapse"]').on('click', function() {
        $('#filterCollapse').slideToggle();
        $(this).find('.fa-chevron-up, .fa-chevron-down').toggleClass('fa-chevron-up fa-chevron-down');
    });
    
    // Calculate test
    $('#calculateTestBtn').on('click', function() {
        var distance = $('#testDistance').val();
        
        if (!distance) {
            Swal.fire({ title: 'تنبيه', text: 'الرجاء إدخال المسافة', icon: 'warning' });
            return;
        }
        
        if (distance < 0) {
            Swal.fire({ title: 'تنبيه', text: 'المسافة يجب أن تكون موجبة', icon: 'warning' });
            return;
        }
        
        $.ajax({
            url: '{{ route("admin.delivery-fee-rules.test") }}',
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                from_area_id: currentRuleData.from_area_id,
                to_area_id: currentRuleData.to_area_id,
                distance: distance
            },
            success: function(response) {
                if (response.success) {
                    $('#calculatedFee').html(response.fee + ' ريال');
                    $('#testResult').removeClass('hidden');
                } else {
                    Swal.fire({ title: 'خطأ', text: response.message, icon: 'error' });
                }
            },
            error: function(xhr) {
                var errors = xhr.responseJSON?.errors;
                if (errors) {
                    var errorMsg = Object.values(errors).flat().join('\n');
                    Swal.fire({ title: 'خطأ', text: errorMsg, icon: 'error' });
                } else {
                    Swal.fire({ title: 'خطأ', text: 'حدث خطأ في الاتصال', icon: 'error' });
                }
            }
        });
    });
});

function testRule(ruleId) {
    currentRuleId = ruleId;
    
    // Fetch rule data
    $.ajax({
        url: '{{ url("admin/delivery-fee-rules") }}/' + ruleId + '/json',
        type: 'GET',
        success: function(data) {
            currentRuleData = data;
            $('#testDistance').val('');
            $('#testResult').addClass('hidden');
            $('#testModal').removeClass('hidden');
        },
        error: function() {
            Swal.fire({ title: 'خطأ', text: 'حدث خطأ في تحميل بيانات القاعدة', icon: 'error' });
        }
    });
}

function closeTestModal() {
    $('#testModal').addClass('hidden');
    currentRuleId = null;
    currentRuleData = null;
}

function deleteRule(ruleId) {
    confirmDialog('تأكيد الحذف', 'هل أنت متأكد من حذف قاعدة رسوم التوصيل هذه؟ لا يمكن التراجع عن هذا الإجراء.').then((result) => {
        if (result.isConfirmed) {
            $('#delete-form').attr('action', '{{ url("admin/delivery-fee-rules") }}/' + ruleId);
            $('#delete-form').submit();
        }
    });
}

// Close modal on outside click
$('#testModal').on('click', function(e) {
    if (e.target === this) closeTestModal();
});
</script>
@endsection