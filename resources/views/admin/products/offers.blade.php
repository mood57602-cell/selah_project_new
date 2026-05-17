@extends('admin.layouts.master')

@section('title', 'عروض المنتج')
@section('page-title', 'عروض المنتج: ' . $product->name)

@section('page-actions')
<div class="flex gap-2">
    <a href="{{ route('admin.products.show', $product->id) }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-info-500 hover:bg-info-600 text-white rounded-xl transition-all duration-300">
        <i class="fas fa-eye"></i>
        عرض المنتج
    </a>
</div>
@endsection

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Add Offer Form -->
    <div class="lg:col-span-1">
        <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg border border-secondary-200 dark:border-secondary-700 overflow-hidden sticky top-6">
            <div class="p-4 bg-gradient-to-r from-emerald-500 to-emerald-600">
                <h5 class="font-bold text-white flex items-center gap-2">
                    <i class="fas fa-plus-circle"></i>
                    إضافة عرض جديد
                </h5>
                <p class="text-white/80 text-sm mt-1">أدخل تفاصيل العرض الجديد</p>
            </div>
            <form action="{{ route('admin.products.offers.store', $product->id) }}" method="POST" class="p-5">
                @csrf
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-semibold text-secondary-700 dark:text-secondary-300 mb-2">
                            نوع الخصم <span class="text-red-500">*</span>
                        </label>
                        <select name="discount_type" id="discountType" class="w-full px-4 py-3 border border-secondary-300 dark:border-secondary-600 rounded-xl focus:ring-2 focus:ring-primary-500" required>
                            <option value="">اختر النوع</option>
                            <option value="نسبة_مئوية">نسبة مئوية (%)</option>
                            <option value="مبلغ_ثابت">مبلغ ثابت (ريال)</option>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-secondary-700 dark:text-secondary-300 mb-2">
                            قيمة الخصم <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <input type="number" step="0.01" name="discount_value" id="discountValue" class="w-full px-4 py-3 border border-secondary-300 dark:border-secondary-600 rounded-xl focus:ring-2 focus:ring-primary-500" required>
                            <span id="discountUnit" class="absolute left-3 top-1/2 -translate-y-1/2 text-secondary-400 text-sm">ريال</span>
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-secondary-700 dark:text-secondary-300 mb-2">
                            تاريخ البدء <span class="text-red-500">*</span>
                        </label>
                        <input type="date" name="start_date" class="w-full px-4 py-3 border border-secondary-300 dark:border-secondary-600 rounded-xl focus:ring-2 focus:ring-primary-500" value="{{ old('start_date', date('Y-m-d')) }}" required>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-secondary-700 dark:text-secondary-300 mb-2">
                            تاريخ الانتهاء <span class="text-red-500">*</span>
                        </label>
                        <input type="date" name="end_date" class="w-full px-4 py-3 border border-secondary-300 dark:border-secondary-600 rounded-xl focus:ring-2 focus:ring-primary-500" value="{{ old('end_date', date('Y-m-d', strtotime('+30 days'))) }}" required>
                    </div>
                    
                    <div class="flex items-center gap-3 p-4 bg-secondary-50 dark:bg-secondary-700/30 rounded-xl">
                        <input type="checkbox" name="is_active" id="is_active" value="1" checked class="w-5 h-5 rounded border-secondary-300 text-primary-500 focus:ring-primary-500">
                        <label for="is_active" class="text-secondary-700 dark:text-secondary-300 cursor-pointer">
                            <span class="font-semibold">نشط</span>
                            <p class="text-xs text-secondary-400 mt-0.5">سيتم تفعيل العرض فور الإضافة</p>
                        </label>
                    </div>
                    
                    <button type="submit" class="w-full px-5 py-2.5 bg-emerald-500 hover:bg-emerald-600 text-white rounded-xl transition-all flex items-center justify-center gap-2">
                        <i class="fas fa-plus"></i>
                        إضافة عرض
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Offers List -->
    <div class="lg:col-span-2">
        <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg border border-secondary-200 dark:border-secondary-700 overflow-hidden">
            <div class="p-4 bg-gradient-to-r from-primary-500 to-primary-600">
                <h5 class="font-bold text-white flex items-center gap-2">
                    <i class="fas fa-list"></i>
                    قائمة العروض
                </h5>
                <p class="text-white/80 text-sm mt-1">إدارة العروض الحالية والسابقة للمنتج</p>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[700px]">
                    <thead class="bg-secondary-50 dark:bg-secondary-700/50">
                        <tr class="text-right">
                            <th class="px-4 py-3 text-xs font-semibold text-secondary-500">#</th>
                            <th class="px-4 py-3 text-xs font-semibold text-secondary-500">نوع الخصم</th>
                            <th class="px-4 py-3 text-xs font-semibold text-secondary-500">قيمة الخصم</th>
                            <th class="px-4 py-3 text-xs font-semibold text-secondary-500">تاريخ البدء</th>
                            <th class="px-4 py-3 text-xs font-semibold text-secondary-500">تاريخ الانتهاء</th>
                            <th class="px-4 py-3 text-xs font-semibold text-secondary-500">الحالة</th>
                            <th class="px-4 py-3 text-xs font-semibold text-secondary-500">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($offers as $offer)
                        @php
                            $isCurrentlyActive = $offer->is_active && now()->between($offer->start_date, $offer->end_date);
                            $offerStatusClass = $isCurrentlyActive ? 'bg-emerald-100 text-emerald-700' : ($offer->is_active ? 'bg-amber-100 text-amber-700' : 'bg-secondary-100 text-secondary-600');
                            $offerStatusText = $isCurrentlyActive ? 'نشط حالياً' : ($offer->is_active ? 'غير نشط (خارج الفترة)' : 'غير نشط');
                        @endphp
                        <tr class="border-b border-secondary-100 dark:border-secondary-700 hover:bg-secondary-50 transition-all">
                            <td class="px-4 py-3 text-secondary-600">{{ $loop->iteration + ($offers->currentPage() - 1) * $offers->perPage() }}</td>
                            <td class="px-4 py-3 text-secondary-800 dark:text-white">{{ $offer->discount_type == 'نسبة_مئوية' ? 'نسبة مئوية' : 'مبلغ ثابت' }}</td>
                            <td class="px-4 py-3">
                                @if($offer->discount_type == 'نسبة_مئوية')
                                    <span class="text-emerald-600 font-semibold">{{ $offer->discount_value }}%</span>
                                @else
                                    <span class="text-emerald-600 font-semibold">{{ number_format($offer->discount_value, 2) }} ريال</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-secondary-500">{{ $offer->start_date->format('Y-m-d') }}</td>
                            <td class="px-4 py-3 text-secondary-500">{{ $offer->end_date->format('Y-m-d') }}</td>
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs {{ $offerStatusClass }}">
                                    @if($isCurrentlyActive)
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                    @elseif($offer->is_active)
                                        <i class="fas fa-clock text-xs"></i>
                                    @else
                                        <i class="fas fa-ban text-xs"></i>
                                    @endif
                                    {{ $offerStatusText }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex gap-1">
                                    <button onclick="editOffer({{ $offer->id }}, '{{ $offer->discount_type }}', {{ $offer->discount_value }}, '{{ $offer->start_date->format('Y-m-d') }}', '{{ $offer->end_date->format('Y-m-d') }}', {{ $offer->is_active ? 'true' : 'false' }})" class="w-8 h-8 rounded-lg bg-amber-100 text-amber-600 hover:bg-amber-500 hover:text-white transition-all" title="تعديل">
                                        <i class="fas fa-edit text-sm"></i>
                                    </button>
                                    <button onclick="deleteOffer({{ $offer->id }})" class="w-8 h-8 rounded-lg bg-rose-100 text-rose-600 hover:bg-rose-500 hover:text-white transition-all" title="حذف">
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
                                        <i class="fas fa-tags text-3xl text-secondary-400"></i>
                                    </div>
                                    <h5 class="text-secondary-800 dark:text-white font-bold">لا توجد عروض</h5>
                                    <p class="text-secondary-500 text-sm mt-1">لم يتم إضافة أي عروض لهذا المنتج بعد</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            @if($offers->hasPages())
            <div class="p-4 border-t border-secondary-200 dark:border-secondary-700">
                {{ $offers->links() }}
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Edit Offer Modal -->
<div id="editOfferModal" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 hidden">
    <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-xl w-full max-w-md mx-4">
        <div class="p-4 border-b border-secondary-200 dark:border-secondary-700 flex items-center justify-between">
            <h5 class="font-bold text-secondary-800 dark:text-white">تعديل العرض</h5>
            <button onclick="closeEditModal()" class="text-secondary-400 hover:text-secondary-600">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <form id="editOfferForm" method="POST" class="p-4">
            @csrf
            @method('PUT')
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-semibold text-secondary-700 mb-2">نوع الخصم</label>
                    <select name="discount_type" id="editDiscountType" class="w-full px-3 py-2 border border-secondary-300 rounded-lg" required>
                        <option value="نسبة_مئوية">نسبة مئوية (%)</option>
                        <option value="مبلغ_ثابت">مبلغ ثابت (ريال)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-secondary-700 mb-2">قيمة الخصم</label>
                    <div class="relative">
                        <input type="number" step="0.01" name="discount_value" id="editDiscountValue" class="w-full px-3 py-2 border border-secondary-300 rounded-lg" required>
                        <span id="editDiscountUnit" class="absolute left-3 top-1/2 -translate-y-1/2 text-secondary-400 text-sm">ريال</span>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-secondary-700 mb-2">تاريخ البدء</label>
                    <input type="date" name="start_date" id="editStartDate" class="w-full px-3 py-2 border border-secondary-300 rounded-lg" required>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-secondary-700 mb-2">تاريخ الانتهاء</label>
                    <input type="date" name="end_date" id="editEndDate" class="w-full px-3 py-2 border border-secondary-300 rounded-lg" required>
                </div>
                <div>
                    <label class="flex items-center gap-2">
                        <input type="checkbox" name="is_active" id="editIsActive" value="1" class="w-4 h-4 rounded">
                        <span class="text-sm">نشط</span>
                    </label>
                </div>
            </div>
            <div class="flex justify-end gap-3 mt-4 pt-4 border-t border-secondary-200">
                <button type="button" onclick="closeEditModal()" class="px-4 py-2 bg-secondary-200 rounded-lg">إلغاء</button>
                <button type="submit" class="px-4 py-2 bg-primary-500 text-white rounded-lg">تحديث العرض</button>
            </div>
        </form>
    </div>
</div>

<!-- Delete Form -->
<form id="delete-offer-form" method="POST" class="hidden">
    @csrf
    @method('DELETE')
</form>

<script>
$(document).ready(function() {
    // Update discount unit based on type
    $('#discountType').on('change', function() {
        var type = $(this).val();
        if (type === 'نسبة_مئوية') {
            $('#discountUnit').text('%');
        } else {
            $('#discountUnit').text('ريال');
        }
    });
    
    $('#editDiscountType').on('change', function() {
        if ($(this).val() === 'نسبة_مئوية') {
            $('#editDiscountUnit').text('%');
        } else {
            $('#editDiscountUnit').text('ريال');
        }
    });
});

function editOffer(id, discountType, discountValue, startDate, endDate, isActive) {
    $('#editOfferForm').attr('action', '{{ url("admin/products/offers") }}/' + id + '/update');
    $('#editDiscountType').val(discountType);
    $('#editDiscountValue').val(discountValue);
    $('#editStartDate').val(startDate);
    $('#editEndDate').val(endDate);
    $('#editIsActive').prop('checked', isActive);
    
    if (discountType === 'نسبة_مئوية') {
        $('#editDiscountUnit').text('%');
    } else {
        $('#editDiscountUnit').text('ريال');
    }
    
    $('#editOfferModal').removeClass('hidden');
}

function closeEditModal() {
    $('#editOfferModal').addClass('hidden');
}

function deleteOffer(offerId) {
    confirmDialog('تأكيد الحذف', 'هل أنت متأكد من حذف هذا العرض؟').then((result) => {
        if (result.isConfirmed) {
            $('#delete-offer-form').attr('action', '{{ url("admin/products/offers") }}/' + offerId + '/destroy');
            $('#delete-offer-form').submit();
        }
    });
}

$('#editOfferModal').on('click', function(e) {
    if (e.target === this) closeEditModal();
});
</script>
@endsection