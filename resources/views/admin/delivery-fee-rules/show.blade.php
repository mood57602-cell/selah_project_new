@extends('admin.layouts.master')

@section('title', 'تفاصيل قاعدة رسوم التوصيل')
@section('page-title', 'تفاصيل قاعدة رسوم التوصيل')

@section('page-actions')
<div class="flex gap-2">
    <a href="{{ route('admin.delivery-fee-rules.edit', $rule->id) }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-amber-500 hover:bg-amber-600 text-white rounded-xl transition-all duration-300">
        <i class="fas fa-edit"></i>
        تعديل
    </a>
    <a href="{{ route('admin.delivery-fee-rules.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-secondary-200 dark:bg-secondary-700 text-secondary-700 dark:text-secondary-300 rounded-xl hover:bg-secondary-300 transition-all duration-300">
        <i class="fas fa-arrow-right"></i>
        العودة للقائمة
    </a>
</div>
@endsection

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Left Column - Rule Info -->
    <div class="lg:col-span-1 space-y-6">
        <!-- Basic Info Card -->
        <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg border border-secondary-200 dark:border-secondary-700 overflow-hidden">
            <div class="p-4 bg-gradient-to-r from-primary-500 to-primary-600">
                <h5 class="font-bold text-white flex items-center gap-2">
                    <i class="fas fa-info-circle"></i>
                    معلومات القاعدة
                </h5>
            </div>
            <div class="p-5 space-y-4">
                <div class="flex justify-between items-center pb-3 border-b border-secondary-100 dark:border-secondary-700">
                    <span class="text-secondary-500">منطقة الانطلاق</span>
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-lg bg-primary-100 dark:bg-primary-900/30 flex items-center justify-center">
                            <i class="fas fa-location-arrow text-primary-500 text-sm"></i>
                        </div>
                        <span class="font-semibold text-secondary-800 dark:text-white">{{ $rule->fromArea->name }}</span>
                    </div>
                </div>
                
                <div class="flex justify-between items-center pb-3 border-b border-secondary-100 dark:border-secondary-700">
                    <span class="text-secondary-500">منطقة الوصول</span>
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-lg bg-emerald-100 dark:bg-emerald-900/30 flex items-center justify-center">
                            <i class="fas fa-flag-checkered text-emerald-500 text-sm"></i>
                        </div>
                        <span class="font-semibold text-secondary-800 dark:text-white">{{ $rule->toArea->name }}</span>
                    </div>
                </div>
                
                <div class="flex justify-between items-center pb-3 border-b border-secondary-100 dark:border-secondary-700">
                    <span class="text-secondary-500">الرسوم الأساسية</span>
                    <span class="text-xl font-bold text-primary-600">{{ number_format($rule->base_fee, 2) }} <span class="text-sm">ريال</span></span>
                </div>
                
                <div class="flex justify-between items-center pb-3 border-b border-secondary-100 dark:border-secondary-700">
                    <span class="text-secondary-500">رسوم الكيلومتر</span>
                    <span class="text-lg font-semibold text-secondary-800 dark:text-white">{{ number_format($rule->per_km_fee, 2) }} <span class="text-sm text-secondary-500">ريال/كم</span></span>
                </div>
                
                <div class="flex justify-between items-center pb-3 border-b border-secondary-100 dark:border-secondary-700">
                    <span class="text-secondary-500">نطاق المسافات</span>
                    <div class="text-center">
                        <span class="inline-flex items-center gap-1 px-3 py-1 bg-secondary-100 dark:bg-secondary-700 rounded-full text-sm">
                            {{ $rule->min_distance_km }} - {{ $rule->max_distance_km }} كم
                        </span>
                    </div>
                </div>
                
                <div class="flex justify-between items-center">
                    <span class="text-secondary-500">تاريخ الإنشاء</span>
                    <span class="text-secondary-600 text-sm">{{ $rule->created_at->format('Y-m-d H:i') }}</span>
                </div>
            </div>
        </div>
        
        <!-- Test Card -->
        <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg border border-secondary-200 dark:border-secondary-700 overflow-hidden">
            <div class="p-4 bg-gradient-to-r from-purple-500 to-purple-600">
                <h5 class="font-bold text-white flex items-center gap-2">
                    <i class="fas fa-flask"></i>
                    اختبار القاعدة
                </h5>
            </div>
            <div class="p-5">
                <div class="mb-4">
                    <label class="block text-sm text-secondary-600 dark:text-secondary-400 mb-2">المسافة (كم)</label>
                    <div class="flex gap-2">
                        <div class="flex-1 relative">
                            <input type="number" step="0.1" id="testDistance" class="w-full px-4 py-3 border border-secondary-300 dark:border-secondary-600 rounded-xl focus:ring-2 focus:ring-primary-500" placeholder="أدخل المسافة" min="{{ $rule->min_distance_km }}" max="{{ $rule->max_distance_km }}">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-secondary-400 text-sm">كم</span>
                        </div>
                        <button id="calculateBtn" class="px-5 py-3 bg-primary-500 hover:bg-primary-600 text-white rounded-xl transition-all">
                            <i class="fas fa-calculator"></i>
                        </button>
                    </div>
                </div>
                <div id="testResult" class="hidden mt-4 p-4 bg-emerald-50 dark:bg-emerald-900/20 rounded-xl border-r-4 border-emerald-500">
                    <div class="flex items-center gap-3">
                        <i class="fas fa-check-circle text-emerald-500 text-xl"></i>
                        <div>
                            <p class="text-sm text-secondary-600 dark:text-secondary-400">الرسوم المحسوبة</p>
                            <p class="text-2xl font-bold text-emerald-600 dark:text-emerald-400">
                                <span id="calculatedFee">0.00</span> <span class="text-sm">ريال</span>
                            </p>
                        </div>
                    </div>
                </div>
                <div id="errorResult" class="hidden mt-4 p-4 bg-rose-50 dark:bg-rose-900/20 rounded-xl border-r-4 border-rose-500">
                    <div class="flex items-center gap-3">
                        <i class="fas fa-exclamation-circle text-rose-500 text-xl"></i>
                        <div>
                            <p class="text-sm text-rose-600 dark:text-rose-400" id="errorMessage"></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Right Column -->
    <div class="lg:col-span-2 space-y-6">
        <!-- Formula Card -->
        <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg border border-secondary-200 dark:border-secondary-700 overflow-hidden">
            <div class="p-4 bg-gradient-to-r from-emerald-500 to-emerald-600">
                <h5 class="font-bold text-white flex items-center gap-2">
                    <i class="fas fa-chart-line"></i>
                    معادلة حساب الرسوم
                </h5>
            </div>
            <div class="p-6">
                <div class="bg-secondary-50 dark:bg-secondary-700/30 rounded-xl p-5 text-center">
                    <p class="text-2xl font-bold text-primary-600 dark:text-primary-400">
                        الرسوم = {{ number_format($rule->base_fee, 2) }} + (المسافة × {{ number_format($rule->per_km_fee, 2) }})
                    </p>
                    <p class="text-secondary-500 mt-3">
                        <i class="fas fa-chart-line ml-1"></i>
                        للمسافات بين {{ $rule->min_distance_km }} كم و {{ $rule->max_distance_km }} كم
                    </p>
                </div>
                
                <div class="mt-5">
                    <p class="font-semibold text-secondary-700 dark:text-secondary-300 mb-3">أمثلة على الحساب:</p>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        @php
                            $exampleDistances = [
                                $rule->min_distance_km,
                                round(($rule->min_distance_km + $rule->max_distance_km) / 2, 1),
                                $rule->max_distance_km
                            ];
                        @endphp
                        @foreach($exampleDistances as $distance)
                            @php $fee = $rule->base_fee + ($distance * $rule->per_km_fee); @endphp
                            <div class="bg-white dark:bg-secondary-800 rounded-lg p-3 text-center border border-secondary-200 dark:border-secondary-700">
                                <p class="text-sm text-secondary-500">مسافة {{ number_format($distance, 1) }} كم</p>
                                <p class="text-xl font-bold text-primary-600 mt-1">{{ number_format($fee, 2) }} <span class="text-xs">ريال</span></p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Map Card -->
        <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg border border-secondary-200 dark:border-secondary-700 overflow-hidden">
            <div class="p-4 bg-gradient-to-r from-primary-500 to-primary-600">
                <h5 class="font-bold text-white flex items-center gap-2">
                    <i class="fas fa-map-marked-alt"></i>
                    المناطق على الخريطة
                </h5>
            </div>
            <div class="p-0">
                <div id="map" class="w-full h-96"></div>
            </div>
        </div>
        
        <!-- Stats Summary -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="bg-gradient-to-br from-blue-50 to-blue-100 dark:from-blue-900/20 dark:to-blue-800/10 rounded-xl p-4 text-center">
                <div class="w-12 h-12 bg-blue-500 rounded-xl flex items-center justify-center mx-auto mb-2">
                    <i class="fas fa-chart-line text-white"></i>
                </div>
                <p class="text-2xl font-bold text-blue-700 dark:text-blue-300">{{ number_format($rule->base_fee, 2) }}</p>
                <p class="text-xs text-blue-600 dark:text-blue-400">الرسوم الأساسية (ريال)</p>
            </div>
            <div class="bg-gradient-to-br from-emerald-50 to-emerald-100 dark:from-emerald-900/20 dark:to-emerald-800/10 rounded-xl p-4 text-center">
                <div class="w-12 h-12 bg-emerald-500 rounded-xl flex items-center justify-center mx-auto mb-2">
                    <i class="fas fa-road text-white"></i>
                </div>
                <p class="text-2xl font-bold text-emerald-700 dark:text-emerald-300">{{ number_format($rule->per_km_fee, 2) }}</p>
                <p class="text-xs text-emerald-600 dark:text-emerald-400">رسوم الكيلومتر (ريال/كم)</p>
            </div>
        </div>
    </div>
</div>

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
    #map { height: 400px; width: 100%; }
    .distance-line {
        stroke: #10b981;
        stroke-width: 3;
        stroke-dasharray: 5, 5;
    }
</style>
@endpush

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
$(document).ready(function() {
    // Map
    var map = L.map('map').setView([15.3694, 44.1910], 11);
    
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    }).addTo(map);
    
    var fromArea = {!! json_encode($rule->fromArea) !!};
    var toArea = {!! json_encode($rule->toArea) !!};
    
    // Draw from area polygon
    if (fromArea.polygon_coordinates && fromArea.polygon_coordinates.length > 0) {
        var fromCoords = fromArea.polygon_coordinates[0].map(function(coord) {
            return [coord[1], coord[0]];
        });
        L.polygon(fromCoords, {
            color: '#6366f1',
            weight: 2.5,
            fillOpacity: 0.15,
            fillColor: '#6366f1'
        }).addTo(map).bindPopup('<strong>منطقة الانطلاق: ' + fromArea.name + '</strong>');
    }
    
    // Draw to area polygon
    if (toArea.polygon_coordinates && toArea.polygon_coordinates.length > 0) {
        var toCoords = toArea.polygon_coordinates[0].map(function(coord) {
            return [coord[1], coord[0]];
        });
        L.polygon(toCoords, {
            color: '#ef4444',
            weight: 2.5,
            fillOpacity: 0.15,
            fillColor: '#ef4444'
        }).addTo(map).bindPopup('<strong>منطقة الوصول: ' + toArea.name + '</strong>');
    }
    
    // Draw line between centers
    var fromLat = fromArea.center_latitude;
    var fromLng = fromArea.center_longitude;
    var toLat = toArea.center_latitude;
    var toLng = toArea.center_longitude;
    
    var line = L.polyline([[fromLat, fromLng], [toLat, toLng]], {
        color: '#10b981',
        weight: 3,
        dashArray: '8, 8',
        opacity: 0.8
    }).addTo(map);
    
    // Add markers at centers
    L.marker([fromLat, fromLng], {
        icon: L.icon({
            iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-blue.png',
            shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
            iconSize: [25, 41],
            iconAnchor: [12, 41],
            popupAnchor: [1, -34],
            shadowSize: [41, 41]
        })
    }).addTo(map).bindPopup('مركز منطقة الانطلاق: ' + fromArea.name);
    
    L.marker([toLat, toLng], {
        icon: L.icon({
            iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-red.png',
            shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
            iconSize: [25, 41],
            iconAnchor: [12, 41],
            popupAnchor: [1, -34],
            shadowSize: [41, 41]
        })
    }).addTo(map).bindPopup('مركز منطقة الوصول: ' + toArea.name);
    
    // Fit bounds to show both areas
    var bounds = L.latLngBounds([[fromLat, fromLng], [toLat, toLng]]);
    map.fitBounds(bounds, { padding: [50, 50] });
    
    // Calculate fee
    $('#calculateBtn').on('click', function() {
        var distance = parseFloat($('#testDistance').val());
        
        if (isNaN(distance)) {
            $('#errorMessage').text('الرجاء إدخال مسافة صحيحة');
            $('#errorResult').removeClass('hidden');
            $('#testResult').addClass('hidden');
            return;
        }
        
        if (distance < {{ $rule->min_distance_km }}) {
            $('#errorMessage').text('المسافة أقل من الحد الأدنى (' + {{ $rule->min_distance_km }} + ' كم)');
            $('#errorResult').removeClass('hidden');
            $('#testResult').addClass('hidden');
            return;
        }
        
        if (distance > {{ $rule->max_distance_km }}) {
            $('#errorMessage').text('المسافة أكبر من الحد الأقصى (' + {{ $rule->max_distance_km }} + ' كم)');
            $('#errorResult').removeClass('hidden');
            $('#testResult').addClass('hidden');
            return;
        }
        
        var fee = {{ $rule->base_fee }} + (distance * {{ $rule->per_km_fee }});
        $('#calculatedFee').text(fee.toFixed(2));
        $('#testResult').removeClass('hidden');
        $('#errorResult').addClass('hidden');
    });
});
</script>
@endpush
@endsection