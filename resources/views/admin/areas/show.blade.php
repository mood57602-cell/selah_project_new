@extends('admin.layouts.master')

@section('title', 'تفاصيل المنطقة')
@section('page-title', 'تفاصيل المنطقة: ' . $area->name)

@section('page-actions')
<div class="flex gap-2">
    <a href="{{ route('admin.areas.edit', $area->id) }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-amber-500 hover:bg-amber-600 text-white rounded-xl transition-all duration-300">
        <i class="fas fa-edit"></i>
        تعديل
    </a>
    <a href="{{ route('admin.areas.map') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-info-500 hover:bg-info-600 text-white rounded-xl transition-all duration-300">
        <i class="fas fa-map"></i>
        عرض الخريطة
    </a>
    <a href="{{ route('admin.areas.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-secondary-200 dark:bg-secondary-700 text-secondary-700 dark:text-secondary-300 rounded-xl hover:bg-secondary-300 transition-all duration-300">
        <i class="fas fa-arrow-right"></i>
        العودة للقائمة
    </a>
</div>
@endsection

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Left Column - Area Info -->
    <div class="lg:col-span-1 space-y-6">
        <!-- Basic Info Card -->
        <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg border border-secondary-200 dark:border-secondary-700 overflow-hidden">
            <div class="p-4 bg-gradient-to-r from-primary-500 to-primary-600">
                <h5 class="font-bold text-white flex items-center gap-2">
                    <i class="fas fa-info-circle"></i>
                    معلومات المنطقة
                </h5>
            </div>
            <div class="p-5 space-y-4">
                <div class="flex justify-between items-center pb-3 border-b border-secondary-100 dark:border-secondary-700">
                    <span class="text-secondary-500">اسم المنطقة</span>
                    <span class="font-semibold text-secondary-800 dark:text-white">{{ $area->name }}</span>
                </div>
                <div class="flex justify-between items-center pb-3 border-b border-secondary-100 dark:border-secondary-700">
                    <span class="text-secondary-500">خط العرض</span>
                    <span class="font-mono text-secondary-700 dark:text-secondary-300">{{ $area->center_latitude }}</span>
                </div>
                <div class="flex justify-between items-center pb-3 border-b border-secondary-100 dark:border-secondary-700">
                    <span class="text-secondary-500">خط الطول</span>
                    <span class="font-mono text-secondary-700 dark:text-secondary-300">{{ $area->center_longitude }}</span>
                </div>
                <div class="flex justify-between items-center pb-3 border-b border-secondary-100 dark:border-secondary-700">
                    <span class="text-secondary-500">تاريخ الإنشاء</span>
                    <span class="text-secondary-600">{{ $area->created_at->format('Y-m-d H:i') }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-secondary-500">آخر تحديث</span>
                    <span class="text-secondary-600">{{ $area->updated_at->format('Y-m-d H:i') }}</span>
                </div>
            </div>
        </div>
        
        <!-- Statistics Card -->
        <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg border border-secondary-200 dark:border-secondary-700 overflow-hidden">
            <div class="p-4 bg-gradient-to-r from-emerald-500 to-emerald-600">
                <h5 class="font-bold text-white flex items-center gap-2">
                    <i class="fas fa-chart-pie"></i>
                    إحصائيات المنطقة
                </h5>
            </div>
            <div class="p-5 space-y-4">
                <div class="flex items-center gap-4 p-3 bg-secondary-50 dark:bg-secondary-700/30 rounded-xl">
                    <div class="w-12 h-12 bg-blue-100 dark:bg-blue-900/30 rounded-xl flex items-center justify-center">
                        <i class="fas fa-users text-blue-500 text-xl"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm text-secondary-500">عدد المستخدمين</p>
                        <p class="text-2xl font-bold text-secondary-800 dark:text-white">{{ number_format($stats['users']) }}</p>
                    </div>
                </div>
                
                <div class="flex items-center gap-4 p-3 bg-secondary-50 dark:bg-secondary-700/30 rounded-xl">
                    <div class="w-12 h-12 bg-emerald-100 dark:bg-emerald-900/30 rounded-xl flex items-center justify-center">
                        <i class="fas fa-store text-emerald-500 text-xl"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm text-secondary-500">إجمالي المحلات</p>
                        <p class="text-2xl font-bold text-secondary-800 dark:text-white">{{ number_format($stats['stores']) }}</p>
                    </div>
                </div>
                
                <div class="grid grid-cols-2 gap-3">
                    <div class="p-3 bg-secondary-50 dark:bg-secondary-700/30 rounded-xl text-center">
                        <i class="fas fa-truck text-sky-500 text-lg mb-1"></i>
                        <p class="text-xs text-secondary-500">التجار</p>
                        <p class="text-xl font-bold text-secondary-800 dark:text-white">{{ number_format($stats['merchants']) }}</p>
                    </div>
                    <div class="p-3 bg-secondary-50 dark:bg-secondary-700/30 rounded-xl text-center">
                        <i class="fas fa-shopping-basket text-amber-500 text-lg mb-1"></i>
                        <p class="text-xs text-secondary-500">البقالات</p>
                        <p class="text-xl font-bold text-secondary-800 dark:text-white">{{ number_format($stats['groceries']) }}</p>
                    </div>
                </div>
                
                <div class="flex items-center gap-4 p-3 bg-secondary-50 dark:bg-secondary-700/30 rounded-xl">
                    <div class="w-12 h-12 bg-purple-100 dark:bg-purple-900/30 rounded-xl flex items-center justify-center">
                        <i class="fas fa-headset text-purple-500 text-xl"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm text-secondary-500">فرق الدعم</p>
                        <p class="text-2xl font-bold text-secondary-800 dark:text-white">{{ number_format($stats['support_teams']) }}</p>
                    </div>
                </div>
                
                <div class="grid grid-cols-2 gap-3">
                    <div class="p-3 bg-rose-50 dark:bg-rose-900/20 rounded-xl text-center">
                        <i class="fas fa-ruler text-rose-500 text-lg mb-1"></i>
                        <p class="text-xs text-secondary-500">قواعد التوصيل (من)</p>
                        <p class="text-xl font-bold text-rose-600">{{ number_format($stats['delivery_rules_from']) }}</p>
                    </div>
                    <div class="p-3 bg-rose-50 dark:bg-rose-900/20 rounded-xl text-center">
                        <i class="fas fa-ruler-combined text-rose-500 text-lg mb-1"></i>
                        <p class="text-xs text-secondary-500">قواعد التوصيل (إلى)</p>
                        <p class="text-xl font-bold text-rose-600">{{ number_format($stats['delivery_rules_to']) }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Right Column -->
    <div class="lg:col-span-2 space-y-6">
        <!-- Map Card -->
        <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg border border-secondary-200 dark:border-secondary-700 overflow-hidden">
            <div class="p-4 bg-gradient-to-r from-primary-500 to-primary-600">
                <h5 class="font-bold text-white flex items-center gap-2">
                    <i class="fas fa-map-marked-alt"></i>
                    موقع المنطقة على الخريطة
                </h5>
            </div>
            <div class="p-0">
                <div id="map" class="w-full h-96"></div>
            </div>
        </div>
        
        <!-- Users in Area -->
        <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg border border-secondary-200 dark:border-secondary-700 overflow-hidden">
            <div class="p-4 bg-gradient-to-r from-blue-500 to-blue-600 flex items-center justify-between">
                <h5 class="font-bold text-white flex items-center gap-2">
                    <i class="fas fa-users"></i>
                    المستخدمين في المنطقة
                </h5>
                <a href="{{ route('admin.users.index', ['area_id' => $area->id]) }}" class="text-white text-sm hover:underline flex items-center gap-1">
                    عرض الكل
                    <i class="fas fa-arrow-left text-xs"></i>
                </a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[500px]">
                    <thead class="bg-secondary-50 dark:bg-secondary-700/50">
                        <tr class="text-right">
                            <th class="px-4 py-3 text-xs font-semibold text-secondary-500">الاسم</th>
                            <th class="px-4 py-3 text-xs font-semibold text-secondary-500">الدور</th>
                            <th class="px-4 py-3 text-xs font-semibold text-secondary-500 hidden md:table-cell">رقم الهاتف</th>
                            <th class="px-4 py-3 text-xs font-semibold text-secondary-500">الإجراء</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($area->users->take(5) as $user)
                        <tr class="border-b border-secondary-100 dark:border-secondary-700 hover:bg-secondary-50 transition-all">
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-2">
                                    <div class="w-8 h-8 rounded-lg bg-primary-100 dark:bg-primary-900/30 flex items-center justify-center text-xs font-bold text-primary-600">
                                        {{ substr($user->full_name, 0, 1) }}
                                    </div>
                                    <span class="text-secondary-800 dark:text-white">{{ $user->full_name }}</span>
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <span class="inline-flex px-2 py-0.5 rounded-full text-xs bg-secondary-100 dark:bg-secondary-700">{{ $user->role }}</span>
                            </td>
                            <td class="px-4 py-3 hidden md:table-cell text-secondary-500" dir="ltr">{{ $user->phone }}</span></td>
                            <td class="px-4 py-3">
                                <a href="{{ route('admin.users.show', $user->id) }}" class="text-info-600 hover:text-info-700">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-4 py-8 text-center text-secondary-500">
                                <i class="fas fa-users fa-3x opacity-30 mb-2 block"></i>
                                لا يوجد مستخدمين
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        
        <!-- Stores in Area -->
        <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg border border-secondary-200 dark:border-secondary-700 overflow-hidden">
            <div class="p-4 bg-gradient-to-r from-emerald-500 to-emerald-600 flex items-center justify-between">
                <h5 class="font-bold text-white flex items-center gap-2">
                    <i class="fas fa-store"></i>
                    المحلات في المنطقة
                </h5>
                <a href="{{ route('admin.stores.index', ['area_id' => $area->id]) }}" class="text-white text-sm hover:underline flex items-center gap-1">
                    عرض الكل
                    <i class="fas fa-arrow-left text-xs"></i>
                </a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[500px]">
                    <thead class="bg-secondary-50 dark:bg-secondary-700/50">
                        <tr class="text-right">
                            <th class="px-4 py-3 text-xs font-semibold text-secondary-500">اسم المحل</th>
                            <th class="px-4 py-3 text-xs font-semibold text-secondary-500">النوع</th>
                            <th class="px-4 py-3 text-xs font-semibold text-secondary-500 hidden md:table-cell">المالك</th>
                            <th class="px-4 py-3 text-xs font-semibold text-secondary-500">الإجراء</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($area->stores->take(5) as $store)
                        <tr class="border-b border-secondary-100 dark:border-secondary-700 hover:bg-secondary-50 transition-all">
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-2">
                                    <div class="w-8 h-8 rounded-lg {{ $store->store_type == 'تاجر' ? 'bg-sky-100' : 'bg-emerald-100' }} flex items-center justify-center">
                                        <i class="fas {{ $store->store_type == 'تاجر' ? 'fa-truck' : 'fa-shopping-basket' }} text-sm"></i>
                                    </div>
                                    <span class="text-secondary-800 dark:text-white">{{ $store->store_name }}</span>
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <span class="inline-flex px-2 py-0.5 rounded-full text-xs {{ $store->store_type == 'تاجر' ? 'bg-sky-100 text-sky-600' : 'bg-emerald-100 text-emerald-600' }}">
                                    {{ $store->store_type == 'تاجر' ? 'تاجر' : 'بقالة' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 hidden md:table-cell text-secondary-600">{{ $store->owner->full_name ?? '—' }}</span></td>
                            <td class="px-4 py-3">
                                <a href="{{ route('admin.stores.show', $store->id) }}" class="text-info-600 hover:text-info-700">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-4 py-8 text-center text-secondary-500">
                                <i class="fas fa-store fa-3x opacity-30 mb-2 block"></i>
                                لا يوجد محلات
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        
        <!-- Support Teams -->
        <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg border border-secondary-200 dark:border-secondary-700 overflow-hidden">
            <div class="p-4 bg-gradient-to-r from-purple-500 to-purple-600">
                <h5 class="font-bold text-white flex items-center gap-2">
                    <i class="fas fa-headset"></i>
                    فرق الدعم في المنطقة
                </h5>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[500px]">
                    <thead class="bg-secondary-50 dark:bg-secondary-700/50">
                        <tr class="text-right">
                            <th class="px-4 py-3 text-xs font-semibold text-secondary-500">الاسم</th>
                            <th class="px-4 py-3 text-xs font-semibold text-secondary-500 hidden md:table-cell">البريد الإلكتروني</th>
                            <th class="px-4 py-3 text-xs font-semibold text-secondary-500 hidden lg:table-cell">رقم الهاتف</th>
                            <th class="px-4 py-3 text-xs font-semibold text-secondary-500">الإجراء</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($area->supportTeams->take(5) as $team)
                        <tr class="border-b border-secondary-100 dark:border-secondary-700 hover:bg-secondary-50 transition-all">
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-2">
                                    <div class="w-8 h-8 rounded-lg bg-purple-100 dark:bg-purple-900/30 flex items-center justify-center text-xs font-bold text-purple-600">
                                        {{ substr($team->user->full_name ?? 'U', 0, 1) }}
                                    </div>
                                    <span class="text-secondary-800 dark:text-white">{{ $team->user->full_name ?? '—' }}</span>
                                </div>
                            </td>
                            <td class="px-4 py-3 hidden md:table-cell text-secondary-500">{{ $team->user->email ?? '—' }}</span></td>
                            <td class="px-4 py-3 hidden lg:table-cell text-secondary-500" dir="ltr">{{ $team->user->phone ?? '—' }}</span></td>
                            <td class="px-4 py-3">
                                <a href="{{ route('admin.users.show', $team->user_id) }}" class="text-info-600 hover:text-info-700">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-4 py-8 text-center text-secondary-500">
                                <i class="fas fa-headset fa-3x opacity-30 mb-2 block"></i>
                                لا توجد فرق دعم
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        
        <!-- Quick Actions -->
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('admin.delivery-fee-rules.index', ['from_area_id' => $area->id]) }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-rose-500 hover:bg-rose-600 text-white rounded-xl transition-all duration-300">
                <i class="fas fa-ruler"></i>
                قواعد التوصيل من هذه المنطقة
            </a>
            <a href="{{ route('admin.delivery-fee-rules.index', ['to_area_id' => $area->id]) }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-amber-500 hover:bg-amber-600 text-white rounded-xl transition-all duration-300">
                <i class="fas fa-ruler-combined"></i>
                قواعد التوصيل إلى هذه المنطقة
            </a>
        </div>
    </div>
</div>

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
    #map { height: 400px; width: 100%; }
</style>
@endpush

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
$(document).ready(function() {
    var map = L.map('map').setView([{{ $area->center_latitude }}, {{ $area->center_longitude }}], 12);
    
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    }).addTo(map);
    
    // Draw polygon if exists
    @if($area->polygon_coordinates)
        var coordinates = {!! json_encode($area->polygon_coordinates) !!};
        if (coordinates && coordinates.length > 0 && coordinates[0].length > 0) {
            var polygonPoints = coordinates[0].map(function(coord) {
                return [coord[1], coord[0]];
            });
            
            L.polygon(polygonPoints, {
                color: '#6366f1',
                weight: 3,
                fillOpacity: 0.2,
                dashArray: '5, 5'
            }).addTo(map);
            
            map.fitBounds(polygonPoints);
        }
    @endif
    
    // Center marker
    L.marker([{{ $area->center_latitude }}, {{ $area->center_longitude }}], {
        icon: L.icon({
            iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-red.png',
            shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
            iconSize: [25, 41],
            iconAnchor: [12, 41],
            popupAnchor: [1, -34],
            shadowSize: [41, 41]
        })
    }).addTo(map).bindPopup('<strong>مركز المنطقة: {{ $area->name }}</strong>').openPopup();
});
</script>
@endpush
@endsection