@extends('admin.layouts.master')

@section('title', 'تتبع التوصيلة')
@section('page-title', 'تتبع التوصيلة #' . $delivery->id)

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Info Sidebar -->
    <div class="lg:col-span-1 space-y-6">
        <!-- Delivery Info -->
        <div class="bg-white dark:bg-secondary-800 rounded-xl shadow-md overflow-hidden">
            <div class="p-4 bg-gradient-to-r from-info-500 to-info-600">
                <h5 class="font-bold text-white">معلومات التوصيلة</h5>
            </div>
            <div class="p-4">
                <table class="w-full">
                    <tr class="border-b border-secondary-100 dark:border-secondary-700">
                        <th class="py-3 text-right text-secondary-500 font-medium w-2/5">رقم التوصيلة</th>
                        <td class="py-3 text-secondary-800 dark:text-white">#{{ $delivery->id }}</td>
                    </tr>
                    <tr class="border-b border-secondary-100 dark:border-secondary-700">
                        <th class="py-3 text-right text-secondary-500 font-medium">رقم الطلب</th>
                        <td class="py-3 text-secondary-800 dark:text-white">#{{ $delivery->order_id }}</td>
                    </tr>
                    <tr>
                        <th class="py-3 text-right text-secondary-500 font-medium">الحالة</th>
                        <td class="py-3">
                            @php
                                $statusColors = [
                                    'بانتظار' => 'bg-amber-100 text-amber-700 dark:bg-amber-900/30 dark:text-amber-400',
                                    'تم_الاستلام' => 'bg-info-100 text-info-700 dark:bg-info-900/30 dark:text-info-400',
                                    'في_الطريق' => 'bg-sky-100 text-sky-700 dark:bg-sky-900/30 dark:text-sky-400',
                                    'تم_التسليم' => 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400',
                                ];
                                $statusColor = $statusColors[$delivery->status] ?? 'bg-secondary-100 text-secondary-600';
                            @endphp
                            <span class="inline-flex px-2 py-1 rounded-full text-xs {{ $statusColor }}">
                                {{ $delivery->status }}
                            </span>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
        
        <!-- Customer Info -->
        <div class="bg-white dark:bg-secondary-800 rounded-xl shadow-md overflow-hidden">
            <div class="p-4 bg-gradient-to-r from-emerald-500 to-emerald-600">
                <h5 class="font-bold text-white">معلومات العميل</h5>
            </div>
            <div class="p-4">
                @if($delivery->order && $delivery->order->grocery)
                    <table class="w-full">
                        <tr class="border-b border-secondary-100 dark:border-secondary-700">
                            <th class="py-3 text-right text-secondary-500 font-medium w-2/5">الاسم</th>
                            <td class="py-3 text-secondary-800 dark:text-white">{{ $delivery->order->grocery->owner->full_name ?? '—' }}</td>
                        </tr>
                        <tr class="border-b border-secondary-100 dark:border-secondary-700">
                            <th class="py-3 text-right text-secondary-500 font-medium">رقم الهاتف</th>
                            <td class="py-3 text-secondary-800 dark:text-white">{{ $delivery->order->grocery->owner->phone ?? '—' }}</td>
                        </tr>
                        <tr class="border-b border-secondary-100 dark:border-secondary-700">
                            <th class="py-3 text-right text-secondary-500 font-medium">العنوان</th>
                            <td class="py-3 text-secondary-800 dark:text-white">{{ $delivery->order->delivery_address }}</td>
                        </tr>
                        <tr>
                            <th class="py-3 text-right text-secondary-500 font-medium">الإحداثيات</th>
                            <td class="py-3 text-secondary-800 dark:text-white">{{ $delivery->order->grocery->latitude }}, {{ $delivery->order->grocery->longitude }}</td>
                        </tr>
                    </table>
                    
                    <a href="https://www.google.com/maps?q={{ $delivery->order->grocery->latitude }},{{ $delivery->order->grocery->longitude }}" target="_blank" class="mt-4 inline-flex items-center justify-center w-full px-4 py-2 bg-info-500 hover:bg-info-600 text-white rounded-lg transition-all gap-2">
                        <i class="fas fa-map-marker-alt"></i>
                        عرض على الخريطة
                    </a>
                @endif
            </div>
        </div>
        
        <!-- Delivery Man Info -->
        @if($delivery->deliveryMan)
        <div class="bg-white dark:bg-secondary-800 rounded-xl shadow-md overflow-hidden">
            <div class="p-4 bg-gradient-to-r from-amber-500 to-amber-600">
                <h5 class="font-bold text-white">مندوب التوصيل</h5>
            </div>
            <div class="p-4">
                <table class="w-full">
                    <tr class="border-b border-secondary-100 dark:border-secondary-700">
                        <th class="py-3 text-right text-secondary-500 font-medium w-2/5">الاسم</th>
                        <td class="py-3 text-secondary-800 dark:text-white">{{ $delivery->deliveryMan->full_name }}</td>
                    </tr>
                    <tr>
                        <th class="py-3 text-right text-secondary-500 font-medium">رقم الهاتف</th>
                        <td class="py-3">
                            <a href="tel:{{ $delivery->deliveryMan->phone }}" class="text-primary-600 hover:text-primary-700">
                                {{ $delivery->deliveryMan->phone }}
                            </a>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
        @endif
    </div>
    
    <div class="lg:col-span-2">
        <!-- Map -->
        <div class="bg-white dark:bg-secondary-800 rounded-xl shadow-md overflow-hidden">
            <div class="p-4 bg-gradient-to-r from-primary-500 to-primary-600">
                <h5 class="font-bold text-white">موقع التوصيل</h5>
            </div>
            <div>
                <div id="map" class="w-full h-[500px]"></div>
            </div>
        </div>
        
        <!-- Route Info -->
        <div class="bg-white dark:bg-secondary-800 rounded-xl shadow-md overflow-hidden mt-6">
            <div class="p-4 bg-gradient-to-r from-info-500 to-info-600">
                <h5 class="font-bold text-white">معلومات المسار</h5>
            </div>
            <div class="p-4">
                <div id="route-info" class="text-center py-8">
                    <div class="inline-block w-8 h-8 border-4 border-primary-500 border-t-transparent rounded-full animate-spin"></div>
                    <p class="mt-3 text-secondary-500">جاري حساب المسافة والوقت المتوقع...</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<link rel="stylesheet" href="https://unpkg.com/leaflet-routing-machine/dist/leaflet-routing-machine.css" />
<style>
    #map {
        width: 100%;
        height: 500px;
    }
    .leaflet-popup-content {
        text-align: right;
        font-family: 'Tajawal', sans-serif;
    }
</style>
@endpush

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://unpkg.com/leaflet-routing-machine/dist/leaflet-routing-machine.js"></script>

<script>
$(document).ready(function() {
    var customerLat = {{ $delivery->order->grocery->latitude ?? 15.3694 }};
    var customerLng = {{ $delivery->order->grocery->longitude ?? 44.1910 }};
    var deliveryLat = 15.3594;
    var deliveryLng = 44.1810;
    
    var map = L.map('map').setView([customerLat, customerLng], 13);
    
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    }).addTo(map);
    
    // Customer marker (Green)
    var customerMarker = L.marker([customerLat, customerLng], {
        icon: L.icon({
            iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-green.png',
            shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
            iconSize: [25, 41],
            iconAnchor: [12, 41],
            popupAnchor: [1, -34],
            shadowSize: [41, 41]
        })
    }).addTo(map).bindPopup('<div class="text-center"><i class="fas fa-store text-emerald-500"></i><br><strong>موقع العميل</strong></div>');
    
    // Delivery man marker (Blue)
    var deliveryMarker = L.marker([deliveryLat, deliveryLng], {
        icon: L.icon({
            iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-blue.png',
            shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
            iconSize: [25, 41],
            iconAnchor: [12, 41],
            popupAnchor: [1, -34],
            shadowSize: [41, 41]
        })
    }).addTo(map).bindPopup('<div class="text-center"><i class="fas fa-motorcycle text-primary-500"></i><br><strong>موقع مندوب التوصيل</strong></div>');
    
    // Calculate route
    L.Routing.control({
        waypoints: [
            L.latLng(deliveryLat, deliveryLng),
            L.latLng(customerLat, customerLng)
        ],
        language: 'ar',
        routeWhileDragging: true,
        showAlternatives: true,
        fitSelectedRoutes: true,
        lineOptions: {
            styles: [{ color: '#6366f1', weight: 4, opacity: 0.8 }]
        },
        router: L.Routing.osrmv1({
            serviceUrl: 'https://router.project-osrm.org/route/v1'
        })
    }).addTo(map);
    
    // Calculate distance
    setTimeout(function() {
        var distance = calculateDistance(deliveryLat, deliveryLng, customerLat, customerLng);
        var time = Math.round(distance * 12);
        
        var hours = Math.floor(time / 60);
        var minutes = time % 60;
        
        $('#route-info').html(`
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="bg-secondary-50 dark:bg-secondary-700/50 rounded-xl p-4 text-center">
                    <div class="w-12 h-12 bg-info-100 dark:bg-info-900/30 rounded-full flex items-center justify-center mx-auto mb-2">
                        <i class="fas fa-road text-info-500 text-xl"></i>
                    </div>
                    <p class="text-secondary-500 text-sm">المسافة التقريبية</p>
                    <p class="text-2xl font-bold text-secondary-800 dark:text-white">${distance.toFixed(2)} <span class="text-sm">كم</span></p>
                </div>
                <div class="bg-secondary-50 dark:bg-secondary-700/50 rounded-xl p-4 text-center">
                    <div class="w-12 h-12 bg-emerald-100 dark:bg-emerald-900/30 rounded-full flex items-center justify-center mx-auto mb-2">
                        <i class="fas fa-clock text-emerald-500 text-xl"></i>
                    </div>
                    <p class="text-secondary-500 text-sm">الوقت المتوقع</p>
                    <p class="text-2xl font-bold text-secondary-800 dark:text-white">${hours > 0 ? hours + ' ساعة ' : ''}${minutes} <span class="text-sm">دقيقة</span></p>
                </div>
            </div>
        `);
    }, 2000);
});

function calculateDistance(lat1, lon1, lat2, lon2) {
    var R = 6371;
    var dLat = deg2rad(lat2 - lat1);
    var dLon = deg2rad(lon2 - lon1);
    var a = Math.sin(dLat/2) * Math.sin(dLat/2) +
            Math.cos(deg2rad(lat1)) * Math.cos(deg2rad(lat2)) *
            Math.sin(dLon/2) * Math.sin(dLon/2);
    var c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
    return R * c;
}

function deg2rad(deg) {
    return deg * (Math.PI/180);
}
</script>
@endpush