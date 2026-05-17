@extends('admin.layouts.master')

@section('title', 'طلبات تحقق الهاتف')
@section('page-title', 'طلبات تحقق الهاتف')

@section('content')
<div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg border border-secondary-200 dark:border-secondary-700 overflow-hidden">
    <div class="p-4 bg-gradient-to-r from-primary-500 to-primary-600">
        <h5 class="font-bold text-white flex items-center gap-2">
            <i class="fas fa-phone-alt"></i>
            قائمة طلبات تحقق الهاتف
        </h5>
        <p class="text-white/80 text-sm mt-1">مراجعة وإدارة طلبات التحقق من أرقام الهواتف</p>
    </div>
    
    <div class="overflow-x-auto">
        <table class="w-full min-w-[800px]">
            <thead class="bg-secondary-50 dark:bg-secondary-700/50 border-b border-secondary-200 dark:border-secondary-700">
                <tr class="text-right">
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">#</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">رقم الهاتف</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">الرمز</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">الحالة</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">المحاولات</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500 hidden md:table-cell">تاريخ الإنشاء</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500 hidden lg:table-cell">تاريخ الانتهاء</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                @forelse($verifications as $v)
                <tr class="border-b border-secondary-100 dark:border-secondary-700 hover:bg-secondary-50 dark:hover:bg-secondary-700/30 transition-all">
                    <td class="px-4 py-3 text-secondary-600">{{ $v->id }}</td>
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-2">
                            <i class="fas fa-phone-alt text-secondary-400"></i>
                            <span class="font-mono text-secondary-800 dark:text-white" dir="ltr">{{ $v->phone }}</span>
                        </div>
                    </td>
                    <td class="px-4 py-3">
                        <code class="px-2 py-1 bg-secondary-100 dark:bg-secondary-700 rounded-lg text-sm font-mono font-bold text-primary-600">{{ $v->code }}</code>
                    </td>
                    <td class="px-4 py-3">
                        @php
                            $statusClasses = [
                                'pending' => 'bg-amber-100 text-amber-700 dark:bg-amber-900/30 dark:text-amber-400',
                                'verified' => 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400',
                                'blocked' => 'bg-rose-100 text-rose-700 dark:bg-rose-900/30 dark:text-rose-400',
                                'expired' => 'bg-secondary-100 text-secondary-600 dark:bg-secondary-700 dark:text-secondary-400',
                            ];
                        @endphp
                        <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs {{ $statusClasses[$v->status] ?? 'bg-secondary-100' }}">
                            @if($v->status == 'pending')
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> معلق
                            @elseif($v->status == 'verified')
                                <i class="fas fa-check-circle text-xs"></i> مؤكد
                            @elseif($v->status == 'blocked')
                                <i class="fas fa-ban text-xs"></i> محظور
                            @else
                                <i class="fas fa-clock text-xs"></i> منتهي
                            @endif
                        </span>
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-1">
                            <span class="font-semibold {{ $v->attempts >= $v->max_attempts ? 'text-rose-600' : 'text-secondary-800' }}">{{ $v->attempts }}</span>
                            <span class="text-secondary-400">/</span>
                            <span class="text-secondary-500">{{ $v->max_attempts }}</span>
                        </div>
                    </td>
                    <td class="px-4 py-3 hidden md:table-cell text-secondary-500 text-sm">{{ $v->created_at->format('Y-m-d H:i') }}</td>
                    <td class="px-4 py-3 hidden lg:table-cell text-secondary-500 text-sm">{{ $v->expires_at ? $v->expires_at->format('Y-m-d H:i') : '—' }}</td>
                    <td class="px-4 py-3">
                        <div class="flex gap-1">
                            <a href="{{ route('admin.phone-verifications.show', $v->id) }}" class="w-8 h-8 rounded-lg bg-info-100 dark:bg-info-900/30 text-info-600 hover:bg-info-500 hover:text-white transition-all" title="عرض التفاصيل">
                                <i class="fas fa-eye text-sm"></i>
                            </a>
                            @if($v->status == 'pending')
                                <button onclick="verifyPhone({{ $v->id }})" class="w-8 h-8 rounded-lg bg-emerald-100 dark:bg-emerald-900/30 text-emerald-600 hover:bg-emerald-500 hover:text-white transition-all" title="تأكيد">
                                    <i class="fas fa-check text-sm"></i>
                                </button>
                                <button onclick="blockPhone({{ $v->id }})" class="w-8 h-8 rounded-lg bg-rose-100 dark:bg-rose-900/30 text-rose-600 hover:bg-rose-500 hover:text-white transition-all" title="حظر">
                                    <i class="fas fa-ban text-sm"></i>
                                </button>
                            @endif
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
    <div class="p-4 border-t border-secondary-200 dark:border-secondary-700">
        {{ $verifications->links() }}
    </div>
</div>

<!-- Forms -->
<form id="verify-form" method="POST" class="hidden">
    @csrf
</form>
<form id="block-form" method="POST" class="hidden">
    @csrf
</form>

<script>
function verifyPhone(id) {
    confirmDialog('تأكيد التحقق', 'هل أنت متأكد من تأكيد تحقق هذا الرقم؟').then((result) => {
        if (result.isConfirmed) {
            $('#verify-form').attr('action', '{{ url("admin/phone-verifications") }}/' + id + '/verify');
            $('#verify-form').submit();
        }
    });
}

function blockPhone(id) {
    confirmDialog('حظر الطلب', 'هل أنت متأكد من حظر هذا الطلب؟').then((result) => {
        if (result.isConfirmed) {
            $('#block-form').attr('action', '{{ url("admin/phone-verifications") }}/' + id + '/block');
            $('#block-form').submit();
        }
    });
}
</script>
@endsection