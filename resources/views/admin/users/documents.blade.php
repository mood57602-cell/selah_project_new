@extends('admin.layouts.master')

@section('title', 'مستندات المستخدم')
@section('page-title', 'مستندات: ' . $user->full_name)

@section('page-actions')
<div class="flex gap-2">
    <a href="{{ route('admin.users.show', $user->id) }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-info-500 hover:bg-info-600 text-white rounded-xl transition-all duration-300">
        <i class="fas fa-arrow-right"></i>
        العودة للصفحة الشخصية
    </a>
</div>
@endsection

@section('content')
<div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg border border-secondary-200 dark:border-secondary-700 overflow-hidden">
    <div class="p-4 bg-gradient-to-r from-primary-500 to-primary-600">
        <h5 class="font-bold text-white flex items-center gap-2">
            <i class="fas fa-file-alt"></i>
            المستندات المرفوعة
        </h5>
        <p class="text-white/80 text-sm mt-1">مراجعة وإدارة المستندات المرفوعة من قبل المستخدم</p>
    </div>
    
    <div class="overflow-x-auto">
        <table class="w-full min-w-[900px]">
            <thead class="bg-secondary-50 dark:bg-secondary-700/50">
                <tr class="text-right">
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">#</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">نوع المستند</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">رقم المستند</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">صورة المستند</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">حالة التحقق</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500 hidden md:table-cell">تاريخ الرفع</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500 hidden lg:table-cell">تم التحقق بواسطة</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">الإجراءات</th>
                <tr>
            </thead>
            <tbody>
                @forelse($user->uploadedDocuments as $document)
                <tr class="border-b border-secondary-100 dark:border-secondary-700 hover:bg-secondary-50 transition-all">
                    <td class="px-4 py-3 text-secondary-600">{{ $loop->iteration }}</td>
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 rounded-lg bg-primary-100 dark:bg-primary-900/30 flex items-center justify-center">
                                <i class="fas fa-file-alt text-primary-500 text-sm"></i>
                            </div>
                            <span class="text-secondary-800 dark:text-white">{{ $document->document_name ?? $document->document_type }}</span>
                        </div>
                    </td>
                    <td class="px-4 py-3">
                        <code class="px-2 py-1 bg-secondary-100 dark:bg-secondary-700 rounded-lg text-xs font-mono">{{ $document->document_number }}</code>
                    </td>
                    <td class="px-4 py-3">
                        <button onclick="showDocumentImage('{{ $document->image_url }}')" class="inline-flex items-center gap-1 px-3 py-1.5 bg-info-100 text-info-600 rounded-lg text-sm hover:bg-info-500 hover:text-white transition-all">
                            <i class="fas fa-eye"></i>
                            عرض الصورة
                        </button>
                    </td>
                    <td class="px-4 py-3">
                        @php
                            $docStatusClasses = [
                                'موافق' => 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400',
                                'مرفوض' => 'bg-rose-100 text-rose-700 dark:bg-rose-900/30 dark:text-rose-400',
                                'بانتظار' => 'bg-amber-100 text-amber-700 dark:bg-amber-900/30 dark:text-amber-400',
                            ];
                        @endphp
                        <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs {{ $docStatusClasses[$document->verification_status] ?? 'bg-secondary-100' }}">
                            @if($document->verification_status == 'موافق')
                                <i class="fas fa-check-circle"></i> موافق
                            @elseif($document->verification_status == 'مرفوض')
                                <i class="fas fa-times-circle"></i> مرفوض
                            @else
                                <i class="fas fa-clock"></i> بانتظار
                            @endif
                        </span>
                        @if($document->rejection_reason && $document->verification_status == 'مرفوض')
                            <div class="mt-1 text-xs text-rose-500">السبب: {{ $document->rejection_reason }}</div>
                        @endif
                    </td>
                    <td class="px-4 py-3 hidden md:table-cell text-secondary-500 text-sm">{{ $document->created_at->format('Y-m-d H:i') }}</td>
                    <td class="px-4 py-3 hidden lg:table-cell">
                        @if($document->verifiedBy)
                            <div class="text-secondary-600">{{ $document->verifiedBy->full_name }}</div>
                            <div class="text-xs text-secondary-400">{{ $document->verified_at->format('Y-m-d H:i') }}</div>
                        @else
                            <span class="text-secondary-400">—</span>
                        @endif
                    </tr>
                    <td class="px-4 py-3">
                        @if($document->verification_status == 'بانتظار')
                            <div class="flex gap-1">
                                <button onclick="verifyDocument({{ $document->id }})" class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-600 hover:bg-emerald-500 hover:text-white transition-all" title="موافقة">
                                    <i class="fas fa-check text-sm"></i>
                                </button>
                                <button onclick="rejectDocument({{ $document->id }})" class="w-8 h-8 rounded-lg bg-rose-100 text-rose-600 hover:bg-rose-500 hover:text-white transition-all" title="رفض">
                                    <i class="fas fa-times text-sm"></i>
                                </button>
                            </div>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-4 py-12 text-center">
                        <div class="text-center">
                            <div class="w-20 h-20 mx-auto bg-secondary-100 dark:bg-secondary-700 rounded-full flex items-center justify-center mb-4">
                                <i class="fas fa-file-upload text-3xl text-secondary-400"></i>
                            </div>
                            <h5 class="text-secondary-800 dark:text-white font-bold">لا توجد مستندات مرفوعة</h5>
                            <p class="text-secondary-500 text-sm mt-1">لم يقم هذا المستخدم برفع أي مستندات بعد</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($user->uploadedDocuments->hasPages())
    <div class="p-4 border-t border-secondary-200 dark:border-secondary-700">
        {{ $user->uploadedDocuments->links() }}
    </div>
    @endif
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

<!-- Reject Modal -->
<div id="rejectModal" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 hidden">
    <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-xl w-full max-w-md mx-4">
        <div class="p-4 border-b border-secondary-200 dark:border-secondary-700 flex items-center justify-between">
            <h5 class="font-bold text-secondary-800 dark:text-white">رفض المستند</h5>
            <button onclick="closeRejectModal()" class="text-secondary-400 hover:text-secondary-600">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <form id="rejectForm" method="POST" class="p-4">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-semibold text-secondary-700 dark:text-secondary-300 mb-2">سبب الرفض <span class="text-red-500">*</span></label>
                <textarea name="rejection_reason" class="w-full px-4 py-3 border border-secondary-300 dark:border-secondary-600 rounded-xl focus:ring-2 focus:ring-primary-500" rows="4" required></textarea>
            </div>
            <div class="flex justify-end gap-3">
                <button type="button" onclick="closeRejectModal()" class="px-4 py-2 bg-secondary-200 rounded-lg">إلغاء</button>
                <button type="submit" class="px-4 py-2 bg-rose-500 hover:bg-rose-600 text-white rounded-lg transition-all">رفض المستند</button>
            </div>
        </form>
    </div>
</div>

<!-- Forms -->
<form id="approve-document-form" method="POST" class="hidden">
    @csrf
</form>

<script>
function showDocumentImage(url) {
    $('#modalImage').attr('src', url);
    $('#imageModal').removeClass('hidden');
}

function closeImageModal() {
    $('#imageModal').addClass('hidden');
}

function verifyDocument(documentId) {
    confirmDialog('تأكيد الموافقة', 'هل أنت متأكد من الموافقة على هذا المستند؟').then((result) => {
        if (result.isConfirmed) {
            $('#approve-document-form').attr('action', '{{ url("admin/users/documents") }}/' + documentId + '/verify');
            $('#approve-document-form').submit();
        }
    });
}

let currentDocumentId = null;

function rejectDocument(documentId) {
    currentDocumentId = documentId;
    $('#rejectModal').removeClass('hidden');
}

function closeRejectModal() {
    $('#rejectModal').addClass('hidden');
    $('#rejectForm').trigger('reset');
}

$('#rejectForm').on('submit', function(e) {
    const reason = $(this).find('textarea[name="rejection_reason"]').val();
    if (!reason) {
        e.preventDefault();
        Swal.fire({ title: 'تنبيه', text: 'الرجاء إدخال سبب الرفض', icon: 'warning' });
    } else {
        $('#rejectForm').attr('action', '{{ url("admin/users/documents") }}/' + currentDocumentId + '/reject');
    }
});

$('#imageModal, #rejectModal').on('click', function(e) {
    if (e.target === this) {
        $(this).addClass('hidden');
    }
});
</script>
@endsection