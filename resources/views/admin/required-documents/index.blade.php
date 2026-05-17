@extends('admin.layouts.master')

@section('title', 'المستندات المطلوبة')
@section('page-title', 'المستندات المطلوبة للتسجيل')

@section('page-actions')
<div class="flex items-center gap-2 flex-wrap">
    <a href="{{ route('admin.required-documents.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-primary-500 hover:bg-primary-600 text-white rounded-xl transition-all duration-300 shadow-md hover:shadow-lg transform hover:-translate-y-0.5">
        <i class="fas fa-plus-circle"></i>
        <span class="hidden sm:inline">إضافة مستند جديد</span>
    </a>
</div>
@endsection

@section('content')
<!-- Info Alert -->
<div class="mb-6 p-4 bg-info-50 dark:bg-info-900/20 rounded-xl border-r-4 border-info-500">
    <div class="flex items-start gap-3">
        <i class="fas fa-info-circle text-info-500 text-lg mt-0.5"></i>
        <div class="text-sm text-info-700 dark:text-info-300">
            <strong class="block mb-1">نبذة عن المستندات المطلوبة:</strong>
            هذه المستندات هي التي يجب على المستخدمين رفعها عند التسجيل. المستندات الإجبارية لا يمكن تجاوزها.
        </div>
    </div>
</div>

<!-- Stats Cards -->
<div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-6">
    <div class="relative rounded-2xl overflow-hidden bg-gradient-to-br from-indigo-500 to-indigo-700">
        <div class="relative p-4">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-white/70 text-xs">إجمالي المستندات</p>
                    <p class="text-2xl font-bold text-white">{{ number_format($documents->total()) }}</p>
                </div>
                <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">
                    <i class="fas fa-file-alt text-white text-lg"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="relative rounded-2xl overflow-hidden bg-gradient-to-br from-emerald-500 to-emerald-700">
        <div class="relative p-4">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-white/70 text-xs">إجبارية</p>
                    <p class="text-2xl font-bold text-white">{{ number_format($documents->where('is_required', true)->count()) }}</p>
                </div>
                <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">
                    <i class="fas fa-exclamation-circle text-white text-lg"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="relative rounded-2xl overflow-hidden bg-gradient-to-br from-amber-500 to-amber-700">
        <div class="relative p-4">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-white/70 text-xs">اختيارية</p>
                    <p class="text-2xl font-bold text-white">{{ number_format($documents->where('is_required', false)->count()) }}</p>
                </div>
                <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">
                    <i class="fas fa-check-circle text-white text-lg"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="relative rounded-2xl overflow-hidden bg-gradient-to-br from-purple-500 to-purple-700">
        <div class="relative p-4">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-white/70 text-xs">إجمالي المرفوعات</p>
                    <p class="text-2xl font-bold text-white">{{ number_format($documents->sum(function($d) { return $d->uploadedDocuments()->count(); })) }}</p>
                </div>
                <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">
                    <i class="fas fa-upload text-white text-lg"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Documents Table -->
<div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg border border-secondary-200 dark:border-secondary-700 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full min-w-[800px]">
            <thead class="bg-secondary-50 dark:bg-secondary-700/50 border-b border-secondary-200 dark:border-secondary-700">
                <tr class="text-right">
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">#</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">الدور</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">نوع المستند</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500 hidden md:table-cell">اسم المستند</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">الحالة</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500 hidden lg:table-cell">عدد المرفوعات</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500 hidden xl:table-cell">تاريخ الإنشاء</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                @forelse($documents as $document)
                <tr class="border-b border-secondary-100 dark:border-secondary-700 hover:bg-secondary-50 dark:hover:bg-secondary-700/30 transition-all">
                    <td class="px-4 py-3 text-secondary-600 dark:text-secondary-400">{{ $loop->iteration + ($documents->currentPage() - 1) * $documents->perPage() }}</td>
                    <td class="px-4 py-3">
                        <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs bg-primary-100 text-primary-700">
                            <i class="fas fa-store"></i> مالك محل
                        </span>
                    </td>
                    <td class="px-4 py-3">
                        <code class="px-2 py-1 bg-secondary-100 dark:bg-secondary-700 rounded-lg text-xs font-mono">{{ $document->document_type }}</code>
                    </td>
                    <td class="px-4 py-3 hidden md:table-cell">
                        <div class="flex items-center gap-2">
                            <div class="w-7 h-7 rounded-lg bg-primary-100 dark:bg-primary-900/30 flex items-center justify-center">
                                <i class="fas fa-file-alt text-primary-500 text-xs"></i>
                            </div>
                            <span class="text-secondary-800 dark:text-white">{{ $document->document_name }}</span>
                        </div>
                    </td>
                    <td class="px-4 py-3">
                        @if($document->is_required)
                            <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs bg-rose-100 text-rose-700 dark:bg-rose-900/30 dark:text-rose-400">
                                <i class="fas fa-exclamation-circle"></i> إجباري
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs bg-secondary-100 text-secondary-600 dark:bg-secondary-700 dark:text-secondary-400">
                                <i class="fas fa-check-circle"></i> اختياري
                            </span>
                        @endif
                    </td>
                    <td class="px-4 py-3 hidden lg:table-cell">
                        <span class="inline-flex items-center gap-1 text-secondary-600">
                            <i class="fas fa-upload text-secondary-400"></i>
                            {{ number_format($document->uploadedDocuments()->count()) }}
                        </span>
                    </td>
                    <td class="px-4 py-3 hidden xl:table-cell text-secondary-500 text-sm">{{ $document->created_at->format('Y-m-d') }}</td>
                    <td class="px-4 py-3">
                        <div class="flex gap-1">
                            <a href="{{ route('admin.required-documents.show', $document->id) }}" class="w-8 h-8 rounded-lg bg-info-100 dark:bg-info-900/30 text-info-600 hover:bg-info-500 hover:text-white transition-all" title="عرض">
                                <i class="fas fa-eye text-sm"></i>
                            </a>
                            <a href="{{ route('admin.required-documents.edit', $document->id) }}" class="w-8 h-8 rounded-lg bg-amber-100 dark:bg-amber-900/30 text-amber-600 hover:bg-amber-500 hover:text-white transition-all" title="تعديل">
                                <i class="fas fa-edit text-sm"></i>
                            </a>
                            <button onclick="deleteDocument({{ $document->id }})" class="w-8 h-8 rounded-lg bg-rose-100 dark:bg-rose-900/30 text-rose-600 hover:bg-rose-500 hover:text-white transition-all" title="حذف">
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
                                <i class="fas fa-file-alt text-3xl text-secondary-400"></i>
                            </div>
                            <h5 class="text-secondary-800 dark:text-white font-bold">لا توجد مستندات مطلوبة</h5>
                            <p class="text-secondary-500 text-sm mt-1">لم يتم إضافة أي مستندات مطلوبة بعد</p>
                            <a href="{{ route('admin.required-documents.create') }}" class="inline-flex items-center gap-2 mt-4 px-5 py-2 bg-primary-500 hover:bg-primary-600 text-white rounded-lg transition-all">
                                <i class="fas fa-plus-circle"></i> إضافة مستند جديد
                            </a>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    @if($documents->hasPages())
    <div class="p-4 border-t border-secondary-200 dark:border-secondary-700 flex flex-wrap items-center justify-between gap-3">
        <div class="text-sm text-secondary-500">
            عرض {{ $documents->firstItem() }} - {{ $documents->lastItem() }} من {{ $documents->total() }} مستند
        </div>
        <div>
            {{ $documents->appends(request()->query())->links('pagination::tailwind') }}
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
function deleteDocument(docId) {
    confirmDialog('تأكيد الحذف', 'هل أنت متأكد من حذف هذا المستند؟ لا يمكن التراجع عن هذا الإجراء.').then((result) => {
        if (result.isConfirmed) {
            $('#delete-form').attr('action', '{{ url("admin/required-documents") }}/' + docId);
            $('#delete-form').submit();
        }
    });
}
</script>
@endsection