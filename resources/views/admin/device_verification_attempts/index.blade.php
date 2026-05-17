@extends('admin.layouts.master')

@section('title', 'محاولات تحقق الأجهزة')
@section('page-title', 'محاولات تحقق الأجهزة')

@section('content')
<div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg border border-secondary-200 dark:border-secondary-700 overflow-hidden">
    <div class="p-4 bg-gradient-to-r from-primary-500 to-primary-600">
        <h5 class="font-bold text-white flex items-center gap-2">
            <i class="fas fa-mobile-alt"></i>
            قائمة محاولات تحقق الأجهزة
        </h5>
        <p class="text-white/80 text-sm mt-1">مراقبة وإدارة محاولات التحقق من الأجهزة</p>
    </div>
    
    <div class="overflow-x-auto">
        <table class="w-full min-w-[900px]">
            <thead class="bg-secondary-50 dark:bg-secondary-700/50 border-b border-secondary-200 dark:border-secondary-700">
                <tr class="text-right">
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">#</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">المستخدم</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">الجهاز</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">الرمز</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">الحالة</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">المحاولات</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500 hidden md:table-cell">IP</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500 hidden lg:table-cell">تاريخ الإنشاء</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                @foreach($items as $item)
                <tr class="border-b border-secondary-100 dark:border-secondary-700 hover:bg-secondary-50 dark:hover:bg-secondary-700/30 transition-all">
                    <td class="px-4 py-3 text-secondary-600">{{ $item->id }}</td>
                    <td class="px-4 py-3">
                        <a href="{{ route('admin.users.show', $item->user_id) }}" class="flex items-center gap-2 text-secondary-800 hover:text-primary-600">
                            <div class="w-8 h-8 rounded-lg bg-primary-100 dark:bg-primary-900/30 flex items-center justify-center text-xs font-bold">
                                {{ substr(optional($item->user)->full_name ?? 'U', 0, 1) }}
                            </div>
                            <span>{{ optional($item->user)->full_name ?? '—' }}</span>
                        </a>
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-2">
                            <i class="fas fa-mobile-alt text-secondary-400"></i>
                            <span class="text-secondary-700 dark:text-secondary-300 text-sm font-mono">{{ $item->device_name ?? $item->device_id }}</span>
                        </div>
                    </td>
                    <td class="px-4 py-3">
                        <code class="px-2 py-1 bg-secondary-100 dark:bg-secondary-700 rounded-lg text-sm font-mono font-bold text-primary-600">{{ $item->verification_code }}</code>
                    </td>
                    <td class="px-4 py-3">
                        @php
                            $deviceStatusClasses = [
                                'pending' => 'bg-amber-100 text-amber-700 dark:bg-amber-900/30 dark:text-amber-400',
                                'verified' => 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400',
                                'blocked' => 'bg-rose-100 text-rose-700 dark:bg-rose-900/30 dark:text-rose-400',
                                'expired' => 'bg-secondary-100 text-secondary-600 dark:bg-secondary-700 dark:text-secondary-400',
                            ];
                        @endphp
                        <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs {{ $deviceStatusClasses[$item->status] ?? 'bg-secondary-100' }}">
                            @if($item->status == 'pending')
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> معلق
                            @elseif($item->status == 'verified')
                                <i class="fas fa-check-circle text-xs"></i> مؤكد
                            @elseif($item->status == 'blocked')
                                <i class="fas fa-ban text-xs"></i> محظور
                            @else
                                <i class="fas fa-clock text-xs"></i> منتهي
                            @endif
                        </span>
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-1">
                            <span class="font-semibold {{ $item->attempts >= $item->max_attempts ? 'text-rose-600' : 'text-secondary-800' }}">{{ $item->attempts }}</span>
                            <span class="text-secondary-400">/</span>
                            <span class="text-secondary-500">{{ $item->max_attempts }}</span>
                        </div>
                    </td>
                    <td class="px-4 py-3 hidden md:table-cell text-secondary-500 text-sm font-mono">{{ $item->ip_address ?? '—' }}</td>
                    <td class="px-4 py-3 hidden lg:table-cell text-secondary-500 text-sm">{{ $item->created_at->format('Y-m-d H:i') }}</td>
                    <td class="px-4 py-3">
                        <div class="flex gap-1">
                            <a href="{{ route('admin.device-verification-attempts.show', $item->id) }}" class="w-8 h-8 rounded-lg bg-info-100 dark:bg-info-900/30 text-info-600 hover:bg-info-500 hover:text-white transition-all" title="عرض">
                                <i class="fas fa-eye text-sm"></i>
                            </a>
                            @if($item->status == 'pending')
                                <button onclick="blockDeviceAttempt({{ $item->id }})" class="w-8 h-8 rounded-lg bg-rose-100 dark:bg-rose-900/30 text-rose-600 hover:bg-rose-500 hover:text-white transition-all" title="حظر">
                                    <i class="fas fa-ban text-sm"></i>
                                </button>
                                <button onclick="approveDeviceAttempt({{ $item->id }})" class="w-8 h-8 rounded-lg bg-emerald-100 dark:bg-emerald-900/30 text-emerald-600 hover:bg-emerald-500 hover:text-white transition-all" title="موافقة">
                                    <i class="fas fa-check text-sm"></i>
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
        {{ $items->links() }}
    </div>
</div>

<!-- Forms -->
<form id="block-device-form" method="POST" class="hidden">
    @csrf
</form>
<form id="approve-device-form" method="POST" class="hidden">
    @csrf
</form>

<script>
function blockDeviceAttempt(id) {
    confirmDialog('حظر المحاولة', 'هل أنت متأكد من حظر محاولة التحقق هذه؟').then((result) => {
        if (result.isConfirmed) {
            $('#block-device-form').attr('action', '{{ url("admin/device-verification-attempts") }}/' + id + '/block');
            $('#block-device-form').submit();
        }
    });
}

function approveDeviceAttempt(id) {
    confirmDialog('الموافقة على الجهاز', 'هل أنت متأكد من الموافقة على هذا الجهاز؟').then((result) => {
        if (result.isConfirmed) {
            $('#approve-device-form').attr('action', '{{ url("admin/device-verification-attempts") }}/' + id + '/approve');
            $('#approve-device-form').submit();
        }
    });
}
</script>
@endsection