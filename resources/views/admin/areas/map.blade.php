@extends('admin.layouts.master')

@section('title', 'خريطة المناطق')
@section('page-title', 'خريطة المناطق')

@section('page-actions')
<div class="flex gap-2">
    <a href="{{ route('admin.areas.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-primary-500 hover:bg-primary-600 text-white rounded-xl transition-all duration-300">
        <i class="fas fa-plus-circle"></i>
        إضافة منطقة
    </a>
    <a href="{{ route('admin.areas.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-secondary-200 dark:bg-secondary-700 text-secondary-700 dark:text-secondary-300 rounded-xl hover:bg-secondary-300 transition-all duration-300">
        <i class="fas fa-list"></i>
        عرض القائمة
    </a>
</div>
@endsection

@section('content')
<div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg border border-secondary-200 dark:border-secondary-700 overflow-hidden">
    <div class="p-0">
        <div id="map" class="w-full h-[550px]"></div>
    </div>
    <div class="p-4 border-t border-secondary-200 dark:border-secondary-700 bg-secondary-50 dark:bg-secondary-700/30">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap gap-3">
                <div class="flex items-center gap-2">
                    <span class="w-4 h-4 rounded-full bg-primary-500"></span>
                    <span class="text-sm text-secondary-600">حدود المنطقة</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="w-4 h-4 rounded-full bg-red-500"></span>
                    <span class="text-sm text-secondary-600">مركز المنطقة</span>
                </div>
            </div>
            <div class="text-sm text-secondary-500">
                <i class="fas fa-info-circle ml-1"></i>
                انقر على أي منطقة لعرض التفاصيل
            </div>
        </div>
    </div>
</div>

<!-- Areas List Card -->
<div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg border border-secondary-200 dark:border-secondary-700 overflow-hidden mt-6">
    <div class="p-4 bg-gradient-to-r from-primary-500 to-primary-600">
        <h5 class="font-bold text-white">قائمة المناطق</h5>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full min-w-[600px]">
            <thead class="bg-secondary-50 dark:bg-secondary-700/50">
                <tr class="text-right">
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">#</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">اسم المنطقة</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500 hidden md:table-cell">مركز المنطقة</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">عدد المستخدمين</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500 hidden lg:table-cell">عدد المحلات</th>
                    <th class="px-4 py-3 text-xs font-semibold text-secondary-500">الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                @foreach($areas as $area)
                <tr class="border-b border-secondary-100 dark:border-secondary-700 hover:bg-secondary-50 transition-all cursor-pointer" onclick="focusOnArea({{ $area->id }})">
                    <td class="px-4 py-3 text-secondary-600">{{ $area->id }}</td>
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 rounded-lg" style="background-color: {{ '#' . substr(md5($area->name), 0, 6) }}20">
                                <span class="w-full h-full flex items-center justify-center text-sm font-bold" style="color: {{ '#' . substr(md5($area->name), 0, 6) }}">
                                    {{ substr($area->name, 0, 1) }}
                                </span>
                            </div>
                            <span class="font-semibold text-secondary-800 dark:text-white">{{ $area->name }}</span>
                        </div>
                    </td>
                    <td class="px-4 py-3 hidden md:table-cell text-secondary-500 text-sm font-mono">
                        {{ $area->center_latitude }}, {{ $area->center_longitude }}
                    </td>
                    <td class="px-4 py-3">
                        <span class="inline-flex px-2 py-0.5 bg-blue-100 dark:bg-blue-900/30 text-blue-600 rounded-full text-xs">
                            {{ $area->users_count ?? $area->users()->count() }}
                        </span>
                    </td>
                    <td class="px-4 py-3 hidden lg:table-cell">
                        <span class="inline-flex px-2 py-0.5 bg-emerald-100 dark:bg-emerald-900/30 text-emerald-600 rounded-full text-xs">
                            {{ $area->stores_count ?? $area->stores()->count() }}
                        </span>
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex gap-1">
                            <a href="{{ route('admin.areas.show', $area->id) }}" class="w-8 h-8 rounded-lg bg-info-100 dark:bg-info-900/30 text-info-600 hover:bg-info-500 hover:text-white transition-all" title="عرض التفاصيل">
                                <i class="fas fa-eye text-sm"></i>
                            </a>
                            <button onclick="focusOnArea({{ $area->id }})" class="w-8 h-8 rounded-lg bg-emerald-100 dark:bg-emerald-900/30 text-emerald-600 hover:bg-emerald-500 hover:text-white transition-all" title="تكبير على المنطقة">
                                <i class="fas fa-search-plus text-sm"></i>
                            </button>
                        </div>
                    </td>
                <tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
    #map { height: 550px; width: 100%; }
    .area-label {
        font-weight: bold;
        text-shadow: 1px 1px 2px white;
        background: rgba(255,255,255,0.85);
        padding: 2px 10px;
        border-radius: 20px;
        font-size: 12px;
        white-space: nowrap;
        border: 1px solid rgba(0,0,0,0.1);
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    }
    .info-popup {
        min-width: 200px;
        text-align: right;
    }
    .info-popup h6 {
        font-weight: bold;
        margin-bottom: 8px;
        border-bottom: 1px solid #e2e8f0;
        padding-bottom: 5px;
    }
    .info-popup p {
        margin: 5px 0;
        font-size: 13px;
    }
</style>
@endpush

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
$(document).ready(function() {
    var map = L.map('map').setView([15.3694, 44.1910], 11);
    
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
    }).addTo(map);
    
    var areas = {!! json_encode($areas) !!};
    var areaLayers = {};
    var colorMap = {};
    
    // Generate colors for each area
    areas.forEach(function(area) {
        colorMap[area.id] = '#' + md5(area.name).substring(0, 6);
    });
    
    areas.forEach(function(area) {
        var color = colorMap[area.id];
        
        // Draw polygon
        if (area.polygon_coordinates && area.polygon_coordinates.length > 0 && area.polygon_coordinates[0].length > 0) {
            var coordinates = area.polygon_coordinates[0].map(function(coord) {
                return [coord[1], coord[0]];
            });
            
            var polygon = L.polygon(coordinates, {
                color: color,
                weight: 2.5,
                fillOpacity: 0.15,
                fillColor: color,
                smoothFactor: 1
            }).addTo(map);
            
            // Bind popup
            var userCount = area.users_count || area.users_count;
            var storeCount = area.stores_count || area.stores_count;
            
            polygon.bindPopup(`
                <div class="info-popup">
                    <h6><i class="fas fa-map-marker-alt" style="color: ${color}"></i> ${area.name}</h6>
                    <p><i class="fas fa-users"></i> المستخدمين: ${userCount || area.users?.length || 0}</p>
                    <p><i class="fas fa-store"></i> المحلات: ${storeCount || area.stores?.length || 0}</p>
                    <hr class="my-2">
                    <a href="/admin/areas/${area.id}" class="text-primary-600 text-sm">عرض التفاصيل →</a>
                </div>
            `, { maxWidth: 250 });
            
            areaLayers[area.id] = polygon;
        }
        
        // Add label at center
        var labelIcon = L.divIcon({
            className: 'area-label',
            html: area.name,
            iconSize: [80, 25],
            iconAnchor: [40, 12]
        });
        
        L.marker([area.center_latitude, area.center_longitude], {
            icon: labelIcon,
            interactive: false
        }).addTo(map);
        
        // Add center marker (small dot)
        L.circleMarker([area.center_latitude, area.center_longitude], {
            radius: 4,
            fillColor: color,
            color: '#fff',
            weight: 2,
            opacity: 1,
            fillOpacity: 1
        }).addTo(map).bindPopup(`<strong>مركز ${area.name}</strong>`);
    });
    
    // Fit bounds to show all areas
    var allBounds = L.latLngBounds();
    for (var id in areaLayers) {
        allBounds.extend(areaLayers[id].getBounds());
    }
    if (!allBounds.isValid()) {
        allBounds = L.latLngBounds([[15.35, 44.18], [15.38, 44.22]]);
    }
    map.fitBounds(allBounds, { padding: [30, 30] });
    
    window.focusOnArea = function(areaId) {
        if (areaLayers[areaId]) {
            map.fitBounds(areaLayers[areaId].getBounds(), { padding: [20, 20] });
            areaLayers[areaId].openPopup();
        }
    };
});

// Simple MD5 hash function for colors
function md5(string) {
    var hash = 0;
    for (var i = 0; i < string.length; i++) {
        hash = ((hash << 5) - hash) + string.charCodeAt(i);
        hash |= 0;
    }
    return Math.abs(hash).toString(16);
}
</script>
@endpush
@endsection