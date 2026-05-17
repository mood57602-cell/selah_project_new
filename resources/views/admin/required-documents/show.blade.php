@extends('admin.layouts.master')

@section('title', 'تفاصيل المستند المطلوب')
@section('page-title', 'تفاصيل المستند: ' . $document->document_name)

@section('page-actions')
<div class="flex gap-2">
    <a href="{{ route('admin.required-documents.edit', $document->id) }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-amber-500 hover:bg-amber-600 text-white rounded-xl transition-all duration-300">
        <i class="fas fa-edit"></i>
        تعديل
    </a>
    <a href="{{ route('admin.required-documents.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-secondary-200 dark:bg-secondary-700 text-secondary-700 dark:text-secondary-300 rounded-xl hover:bg-secondary-300 transition-all duration-300">
        <i class="fas fa-arrow-right"></i>
        العودة للقائمة
    </a>
</div>
@endsection

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Left Column -->
    <div class="lg:col-span-1 space-y-6">
        <!-- Document Info Card -->
        <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg border border-secondary-200 dark:border-secondary-700 overflow-hidden">
            <div class="p-4 bg-gradient-to-r from-primary-500 to-primary-600">
                <h5 class="font-bold text-white flex items-center gap-2">
                    <i class="fas fa-info-circle"></i>
                    معلومات المستند
                </h5>
            </div>
            <div class="p-5 space-y-4">
                <div class="flex justify-between items-center pb-3 border-b border-secondary-100 dark:border-secondary-700">
                    <span class="text-secondary-500">الدور</span>
                    <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs bg-primary-100 text-primary-700">
                        <i class="fas fa-store"></i> مالك محل
                    </span>
                </div>
                
                <div class="flex justify-between items-center pb-3 border-b border-secondary-100 dark:border-secondary-700">
                    <span class="text-secondary-500">نوع المستند</span>
                    <code class="px-2 py-1 bg-secondary-100 dark:bg-secondary-700 rounded-lg text-xs font-mono">{{ $document->document_type }}</code>
                </div>
                
                <div class="flex justify-between items-center pb-3 border-b border-secondary-100 dark:border-secondary-700">
                    <span class="text-secondary-500">اسم المستند</span>
                    <span class="font-semibold text-secondary-800 dark:text-white">{{ $document->document_name }}</span>
                </div>
                
                <div class="flex justify-between items-center pb-3 border-b border-secondary-100 dark:border-secondary-700">
                    <span class="text-secondary-500">الحالة</span>
                    @if($document->is_required)
                        <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs bg-rose-100 text-rose-700">
                            <i class="fas fa-exclamation-circle"></i> إجباري
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs bg-secondary-100 text-secondary-600">
                            <i class="fas fa-check-circle"></i> اختياري
                        </span>
                    @endif
                </div>
                
                <div class="flex justify-between items-center">
                    <span class="text-secondary-500">تاريخ الإنشاء</span>
                    <span class="text-secondary-600">{{ $document->created_at->format('Y-m-d H:i') }}</span>
                </div>
            </div>
        </div>
        
        <!-- Statistics Card -->
        <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg border border-secondary-200 dark:border-secondary-700 overflow-hidden">
            <div class="p-4 bg-gradient-to-r from-emerald-500 to-emerald-600">
                <h5 class="font-bold text-white flex items-center gap-2">
                    <i class="fas fa-chart-pie"></i>
                    إحصائيات المرفوعات
                </h5>
            </div>
            <div class="p-5 space-y-4">
                <div class="flex items-center gap-4 p-3 bg-secondary-50 dark:bg-secondary-700/30 rounded-xl">
                    <div class="w-12 h-12 bg-blue-100 dark:bg-blue-900/30 rounded-xl flex items-center justify-center">
                        <i class="fas fa-upload text-blue-500 text-xl"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm text-secondary-500">إجمالي المرفوعات</p>
                        <p class="text-2xl font-bold text-secondary-800 dark:text-white">{{ number_format($stats['total_uploaded']) }}</p>
                    </div>
                </div>
                
                <div class="flex items-center gap-4 p-3 bg-secondary-50 dark:bg-secondary-700/30 rounded-xl">
                    <div class="w-12 h-12 bg-amber-100 dark:bg-amber-900/30 rounded-xl flex items-center justify-center">
                        <i class="fas fa-clock text-amber-500 text-xl"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm text-secondary-500">بانتظار المراجعة</p>
                        <p class="text-2xl font-bold text-amber-600">{{ number_format($stats['pending']) }}</p>
                    </div>
                </div>
                
                <div class="flex items-center gap-4 p-3 bg-secondary-50 dark:bg-secondary-700/30 rounded-xl">
                    <div class="w-12 h-12 bg-emerald-100 dark:bg-emerald-900/30 rounded-xl flex items-center justify-center">
                        <i class="fas fa-check-circle text-emerald-500 text-xl"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm text-secondary-500">تم التحقق</p>
                        <p class="text-2xl font-bold text-emerald-600">{{ number_format($stats['approved']) }}</p>
                    </div>
                </div>
                
                <div class="flex items-center gap-4 p-3 bg-secondary-50 dark:bg-secondary-700/30 rounded-xl">
                    <div class="w-12 h-12 bg-rose-100 dark:bg-rose-900/30 rounded-xl flex items-center justify-center">
                        <i class="fas fa-times-circle text-rose-500 text-xl"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm text-secondary-500">مرفوض</p>
                        <p class="text-2xl font-bold text-rose-600">{{ number_format($stats['rejected']) }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Right Column -->
    <div class="lg:col-span-2">
        <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg border border-secondary-200 dark:border-secondary-700 overflow-hidden">
            <div class="p-4 bg-gradient-to-r from-primary-500 to-primary-600">
                <h5 class="font-bold text-white flex items-center gap-2">
                    <i class="fas fa-list"></i>
                    آخر المستندات المرفوعة
                </h5>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[700px]">
                    <thead class="bg-secondary-50 dark:bg-secondary-700/50">
                        <tr class="text-right">
                            <th class="px-4 py-3 text-xs font-semibold text-secondary-500">المستخدم</th>
                            <th class="px-4 py-3 text-xs font-semibold text-secondary-500">رقم المستند</th>
                            <th class="px-4 py-3 text-xs font-semibold text-secondary-500">الحالة</th>
                            <th class="px-4 py-3 text-xs font-semibold text-secondary-500 hidden md:table-cell">تاريخ الرفع</th>
                            <th class="px-4 py-3 text-xs font-semibold text-secondary-500">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($document->uploadedDocuments()->with('user')->latest()->take(10)->get() as $uploaded)
                        <tr class="border-b border-secondary-100 dark:border-secondary-700 hover:bg-secondary-50 transition-all">
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-2">
                                    <div class="w-8 h-8 rounded-lg bg-primary-100 dark:bg-primary-900/30 flex items-center justify-center text-xs font-bold text-primary-600">
                                        {{ substr($uploaded->user->full_name, 0, 1) }}
                                    </div>
                                    <a href="{{ route('admin.users.show', $uploaded->user_id) }}" class="text-primary-600 hover:text-primary-700">
                                        {{ $uploaded->user->full_name }}
                                    </a>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-secondary-600 font-mono">{{ $uploaded->document_number }}</td>
                            <td class="px-4 py-3">
                                @php
                                    $statusClasses = [
                                        'موافق' => 'bg-emerald-100 text-emerald-700',
                                        'مرفوض' => 'bg-rose-100 text-rose-700',
                                        'بانتظار' => 'bg-amber-100 text-amber-700',
                                    ];
                                @endphp
                                <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs {{ $statusClasses[$uploaded->verification_status] ?? 'bg-secondary-100' }}">
                                    @if($uploaded->verification_status == 'موافق')
                                        <i class="fas fa-check-circle"></i> موافق
                                    @elseif($uploaded->verification_status == 'مرفوض')
                                        <i class="fas fa-times-circle"></i> مرفوض
                                    @else
                                        <i class="fas fa-clock"></i> بانتظار
                                    @endif
                                </span>
                            </td>
                            <td class="px-4 py-3 hidden md:table-cell text-secondary-500 text-sm">{{ $uploaded->created_at->format('Y-m-d') }}</td>
                            <td class="px-4 py-3">
                                <div class="flex gap-1">
                                    <button onclick="showDocumentImage('{{ $uploaded->image_url }}')" class="w-8 h-8 rounded-lg bg-info-100 text-info-600 hover:bg-info-500 hover:text-white transition-all" title="عرض الصورة">
                                        <i class="fas fa-image text-sm"></i>
                                    </button>
                                    <a href="{{ route('admin.users.show', $uploaded->user_id) }}" class="w-8 h-8 rounded-lg bg-primary-100 text-primary-600 hover:bg-primary-500 hover:text-white transition-all" title="عرض المستخدم">
                                        <i class="fas fa-user text-sm"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-secondary-500">
                                <i class="fas fa-file-upload fa-3x opacity-30 mb-3 block"></i>
                                لا توجد مستندات مرفوعة بعد
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        
        <!-- Quick Actions -->
        <div class="mt-6">
            <a href="{{ route('admin.users.index', ['document_type' => $document->document_type]) }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-purple-500 hover:bg-purple-600 text-white rounded-xl transition-all duration-300">
                <i class="fas fa-users"></i>
                عرض المستخدمين الذين لم يرفعوا هذا المستند
            </a>
        </div>
    </div>
</div>

<!-- Image Modal -->
<div id="imageModal" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 hidden">
    <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-xl w-full max-w-2xl mx-4">
        <div class="p-4 border-b border-secondary-200 dark:border-secondary-700 flex items-center justify-between">
            <h5 class="font-bold text-secondary-800 dark:text-white">صورة المستند</h5>
            <button onclick="closeImageModal()" class="text-secondary-400 hover:text-secondary-600">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="p-4 text-center">
            <img src="" id="modalImage" class="max-w-full max-h-[500px] mx-auto rounded-lg">
        </div>
    </div>
</div>

<script>
function showDocumentImage(url) {
    $('#modalImage').attr('src', url);
    $('#imageModal').removeClass('hidden');
}

function closeImageModal() {
    $('#imageModal').addClass('hidden');
}

$('#imageModal').on('click', function(e) {
    if (e.target === this) closeImageModal();
});
</script>
@endsection