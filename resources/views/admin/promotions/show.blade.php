@extends('admin.layouts.master')

@section('title', 'تفاصيل الإعلان')
@section('page-title', 'تفاصيل الإعلان: ' . $promotion->title)

@section('page-actions')
<div class="flex gap-2">
    <a href="{{ route('admin.promotions.edit', $promotion->id) }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-amber-500 hover:bg-amber-600 text-white rounded-xl transition-all duration-300">
        <i class="fas fa-edit"></i>
        تعديل
    </a>
    @if($promotion->payment_status != 'مدفوع')
        <button onclick="updatePaymentStatus({{ $promotion->id }})" class="inline-flex items-center gap-2 px-4 py-2.5 bg-purple-500 hover:bg-purple-600 text-white rounded-xl transition-all duration-300">
            <i class="fas fa-credit-card"></i>
            تحديث حالة الدفع
        </button>
    @endif
    <button onclick="toggleActive({{ $promotion->id }})" class="inline-flex items-center gap-2 px-4 py-2.5 {{ $promotion->is_currently_active ? 'bg-secondary-500 hover:bg-secondary-600' : 'bg-emerald-500 hover:bg-emerald-600' }} text-white rounded-xl transition-all duration-300">
        <i class="fas {{ $promotion->is_currently_active ? 'fa-stop' : 'fa-play' }}"></i>
        {{ $promotion->is_currently_active ? 'تعطيل' : 'تفعيل' }}
    </button>
    <a href="{{ route('admin.promotions.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-secondary-200 dark:bg-secondary-700 text-secondary-700 dark:text-secondary-300 rounded-xl hover:bg-secondary-300 transition-all duration-300">
        <i class="fas fa-arrow-right"></i>
        العودة للقائمة
    </a>
</div>
@endsection

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Left Column -->
    <div class="lg:col-span-1 space-y-6">
        <!-- Basic Info Card -->
        <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg border border-secondary-200 dark:border-secondary-700 overflow-hidden">
            <div class="p-4 bg-gradient-to-r from-primary-500 to-primary-600">
                <h5 class="font-bold text-white flex items-center gap-2">
                    <i class="fas fa-info-circle"></i>
                    معلومات الإعلان
                </h5>
            </div>
            <div class="p-5 space-y-4">
                <div class="flex justify-between items-center pb-3 border-b border-secondary-100 dark:border-secondary-700">
                    <span class="text-secondary-500">العنوان</span>
                    <span class="font-semibold text-secondary-800 dark:text-white">{{ $promotion->title }}</span>
                </div>
                
                <div class="flex justify-between items-center pb-3 border-b border-secondary-100 dark:border-secondary-700">
                    <span class="text-secondary-500">المحل</span>
                    <a href="{{ route('admin.stores.show', $promotion->store_id) }}" class="text-primary-600 hover:text-primary-700">
                        {{ $promotion->store->store_name }}
                    </a>
                </div>
                
                <div class="flex justify-between items-center pb-3 border-b border-secondary-100 dark:border-secondary-700">
                    <span class="text-secondary-500">الموضع</span>
                    @if($promotion->position == 'top')
                        <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs bg-blue-100 text-blue-700">
                            <i class="fas fa-arrow-up"></i> أعلى الصفحة
                        </span>
                    @elseif($promotion->position == 'middle')
                        <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs bg-emerald-100 text-emerald-700">
                            <i class="fas fa-arrows-alt-h"></i> وسط الصفحة
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs bg-amber-100 text-amber-700">
                            <i class="fas fa-arrow-down"></i> أسفل الصفحة
                        </span>
                    @endif
                </div>
                
                <div class="flex justify-between items-center pb-3 border-b border-secondary-100 dark:border-secondary-700">
                    <span class="text-secondary-500">الفترة</span>
                    <div class="text-left">
                        <div class="text-secondary-600">من {{ $promotion->start_date->format('Y-m-d') }}</div>
                        <div class="text-secondary-600">إلى {{ $promotion->end_date->format('Y-m-d') }}</div>
                    </div>
                </div>
                
                <div class="flex justify-between items-center pb-3 border-b border-secondary-100 dark:border-secondary-700">
                    <span class="text-secondary-500">حالة الدفع</span>
                    @php
                        $paymentClasses = [
                            'مدفوع' => 'bg-emerald-100 text-emerald-700',
                            'غير_مدفوع' => 'bg-rose-100 text-rose-700',
                            'معلق' => 'bg-amber-100 text-amber-700',
                        ];
                    @endphp
                    <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs {{ $paymentClasses[$promotion->payment_status] ?? 'bg-secondary-100' }}">
                        @if($promotion->payment_status == 'مدفوع')
                            <i class="fas fa-check-circle"></i> مدفوع
                        @elseif($promotion->payment_status == 'غير_مدفوع')
                            <i class="fas fa-times-circle"></i> غير مدفوع
                        @else
                            <i class="fas fa-clock"></i> معلق
                        @endif
                    </span>
                </div>
                
                <div class="flex justify-between items-center pb-3 border-b border-secondary-100 dark:border-secondary-700">
                    <span class="text-secondary-500">المبلغ</span>
                    <span class="text-xl font-bold text-primary-600">{{ number_format($promotion->amount, 2) }} <span class="text-sm">ريال</span></span>
                </div>
                
                <div class="flex justify-between items-center pb-3 border-b border-secondary-100 dark:border-secondary-700">
                    <span class="text-secondary-500">الحالة</span>
                    @if($promotion->is_currently_active)
                        <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs bg-emerald-100 text-emerald-700">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> نشط حالياً
                        </span>
                    @elseif($promotion->is_active)
                        <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs bg-amber-100 text-amber-700">
                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> نشط (خارج الفترة)
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs bg-rose-100 text-rose-700">
                            <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span> غير نشط
                        </span>
                    @endif
                </div>
                
                <div class="flex justify-between items-center pb-3 border-b border-secondary-100 dark:border-secondary-700">
                    <span class="text-secondary-500">تم الإنشاء بواسطة</span>
                    <a href="{{ route('admin.users.show', $promotion->created_by) }}" class="text-primary-600">
                        {{ optional($promotion->creator)->full_name ?? '—' }}
                    </a>
                </div>
                
                @if($promotion->approved_by)
                <div class="flex justify-between items-center pb-3 border-b border-secondary-100 dark:border-secondary-700">
                    <span class="text-secondary-500">تمت الموافقة بواسطة</span>
                    <a href="{{ route('admin.users.show', $promotion->approved_by) }}" class="text-primary-600">
                        {{ optional($promotion->approver)->full_name ?? '—' }}
                    </a>
                </div>
                @endif
                
                <div class="flex justify-between items-center">
                    <span class="text-secondary-500">تاريخ الإنشاء</span>
                    <span class="text-secondary-600">{{ $promotion->created_at->format('Y-m-d H:i') }}</span>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Right Column -->
    <div class="lg:col-span-2 space-y-6">
        <!-- Description Card -->
        @if($promotion->description)
        <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg border border-secondary-200 dark:border-secondary-700 overflow-hidden">
            <div class="p-4 bg-gradient-to-r from-emerald-500 to-emerald-600">
                <h5 class="font-bold text-white flex items-center gap-2">
                    <i class="fas fa-align-right"></i>
                    وصف الإعلان
                </h5>
            </div>
            <div class="p-5">
                <p class="text-secondary-700 dark:text-secondary-300 leading-relaxed">{{ $promotion->description }}</p>
            </div>
        </div>
        @endif
        
        <!-- Image Card -->
        <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg border border-secondary-200 dark:border-secondary-700 overflow-hidden">
            <div class="p-4 bg-gradient-to-r from-purple-500 to-purple-600">
                <h5 class="font-bold text-white flex items-center gap-2">
                    <i class="fas fa-image"></i>
                    صورة الإعلان
                </h5>
            </div>
            <div class="p-5 text-center">
                @if($promotion->image_url)
                    <img src="{{ $promotion->image_url }}" alt="{{ $promotion->title }}" class="max-w-full max-h-80 mx-auto rounded-xl shadow-lg">
                    <a href="{{ $promotion->image_url }}" download class="inline-flex items-center gap-2 mt-4 px-4 py-2 bg-primary-500 hover:bg-primary-600 text-white rounded-lg transition-all">
                        <i class="fas fa-download"></i>
                        تحميل الصورة
                    </a>
                @else
                    <div class="w-32 h-32 mx-auto bg-secondary-100 dark:bg-secondary-700 rounded-xl flex items-center justify-center">
                        <i class="fas fa-image text-4xl text-secondary-400"></i>
                    </div>
                    <p class="text-secondary-500 mt-3">لا توجد صورة مرفقة للإعلان</p>
                @endif
            </div>
        </div>
        
        <!-- Preview Card -->
        <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg border border-secondary-200 dark:border-secondary-700 overflow-hidden">
            <div class="p-4 bg-gradient-to-r from-primary-500 to-primary-600">
                <h5 class="font-bold text-white flex items-center gap-2">
                    <i class="fas fa-eye"></i>
                    معاينة الإعلان
                </h5>
            </div>
            <div class="p-5">
                <div class="bg-gradient-to-r from-secondary-50 to-secondary-100 dark:from-secondary-700/50 dark:to-secondary-800 rounded-xl p-4">
                    <div class="flex flex-col sm:flex-row gap-4">
                        @if($promotion->image_url)
                            <div class="w-32 h-32 rounded-xl overflow-hidden flex-shrink-0">
                                <img src="{{ $promotion->image_url }}" alt="إعلان" class="w-full h-full object-cover">
                            </div>
                        @else
                            <div class="w-32 h-32 bg-secondary-200 dark:bg-secondary-700 rounded-xl flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-image text-4xl text-secondary-400"></i>
                            </div>
                        @endif
                        <div class="flex-1">
                            <h4 class="text-xl font-bold text-secondary-800 dark:text-white">{{ $promotion->title }}</h4>
                            <p class="text-secondary-600 dark:text-secondary-400 mt-2">{{ $promotion->description ?? 'لا يوجد وصف' }}</p>
                            <div class="flex flex-wrap gap-3 mt-3 text-sm text-secondary-500">
                                <span><i class="fas fa-store ml-1"></i> {{ $promotion->store->store_name }}</span>
                                <span><i class="fas fa-calendar ml-1"></i> {{ $promotion->start_date->format('Y-m-d') }} - {{ $promotion->end_date->format('Y-m-d') }}</span>
                                @if($promotion->position == 'top')
                                    <span><i class="fas fa-arrow-up ml-1"></i> أعلى الصفحة</span>
                                @elseif($promotion->position == 'middle')
                                    <span><i class="fas fa-arrows-alt-h ml-1"></i> وسط الصفحة</span>
                                @else
                                    <span><i class="fas fa-arrow-down ml-1"></i> أسفل الصفحة</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Stats Card -->
        <div class="grid grid-cols-2 gap-4">
            <div class="bg-gradient-to-br from-blue-50 to-blue-100 dark:from-blue-900/20 dark:to-blue-800/10 rounded-xl p-4 text-center">
                <div class="w-12 h-12 bg-blue-500 rounded-xl flex items-center justify-center mx-auto mb-2">
                    <i class="fas fa-clock text-white"></i>
                </div>
                <p class="text-2xl font-bold text-blue-700 dark:text-blue-300">
                    @php
                        $daysLeft = now()->diffInDays($promotion->end_date, false);
                    @endphp
                    {{ $daysLeft > 0 ? $daysLeft : 0 }}
                </p>
                <p class="text-xs text-blue-600 dark:text-blue-400">أيام متبقية</p>
            </div>
            <div class="bg-gradient-to-br from-emerald-50 to-emerald-100 dark:from-emerald-900/20 dark:to-emerald-800/10 rounded-xl p-4 text-center">
                <div class="w-12 h-12 bg-emerald-500 rounded-xl flex items-center justify-center mx-auto mb-2">
                    <i class="fas fa-chart-line text-white"></i>
                </div>
                <p class="text-2xl font-bold text-emerald-700 dark:text-emerald-300">{{ number_format($promotion->amount, 0) }}</p>
                <p class="text-xs text-emerald-600 dark:text-emerald-400">قيمة الإعلان (ريال)</p>
            </div>
        </div>
    </div>
</div>

<!-- Payment Modal -->
<div id="paymentModal" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 hidden">
    <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-xl w-full max-w-md mx-4">
        <div class="p-4 border-b border-secondary-200 dark:border-secondary-700 flex items-center justify-between">
            <h5 class="font-bold text-secondary-800 dark:text-white">تحديث حالة الدفع</h5>
            <button onclick="closePaymentModal()" class="text-secondary-400 hover:text-secondary-600">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <form id="paymentForm" method="POST" class="p-4">
            @csrf
            <div class="mb-4">
                <label class="block text-sm text-secondary-600 dark:text-secondary-400 mb-2">حالة الدفع</label>
                <select name="payment_status" class="w-full px-3 py-2 border border-secondary-300 dark:border-secondary-600 rounded-lg" required>
                    <option value="مدفوع" {{ $promotion->payment_status == 'مدفوع' ? 'selected' : '' }}>مدفوع</option>
                    <option value="غير_مدفوع" {{ $promotion->payment_status == 'غير_مدفوع' ? 'selected' : '' }}>غير مدفوع</option>
                    <option value="معلق" {{ $promotion->payment_status == 'معلق' ? 'selected' : '' }}>معلق</option>
                </select>
            </div>
            <div class="flex justify-end gap-3">
                <button type="button" onclick="closePaymentModal()" class="px-4 py-2 bg-secondary-200 rounded-lg">إلغاء</button>
                <button type="submit" class="px-4 py-2 bg-primary-500 text-white rounded-lg">تحديث</button>
            </div>
        </form>
    </div>
</div>

<form id="toggle-form" method="POST" class="hidden">
    @csrf
</form>

<script>
function updatePaymentStatus(promotionId) {
    $('#paymentForm').attr('action', '{{ url("admin/promotions") }}/' + promotionId + '/payment-status');
    $('#paymentModal').removeClass('hidden');
}

function closePaymentModal() {
    $('#paymentModal').addClass('hidden');
}

function toggleActive(promotionId) {
    confirmDialog('تغيير حالة الإعلان', 'هل أنت متأكد من تغيير حالة هذا الإعلان؟').then((result) => {
        if (result.isConfirmed) {
            $('#toggle-form').attr('action', '{{ url("admin/promotions") }}/' + promotionId + '/toggle');
            $('#toggle-form').submit();
        }
    });
}

$('#paymentModal').on('click', function(e) {
    if (e.target === this) closePaymentModal();
});
</script>
@endsection