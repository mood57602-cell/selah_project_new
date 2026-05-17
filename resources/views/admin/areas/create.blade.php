@extends('admin.layouts.master')

@section('title', 'إضافة منطقة جديدة')
@section('page-title', 'إضافة منطقة جديدة')

@section('content')
<div class="max-w-5xl mx-auto">
    <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-lg border border-secondary-200 dark:border-secondary-700 overflow-hidden">
        <div class="p-4 bg-gradient-to-r from-primary-500 to-primary-600">
            <h5 class="font-bold text-white flex items-center gap-2">
                <i class="fas fa-map-marker-alt"></i>
                بيانات المنطقة الجديدة
            </h5>
            <p class="text-white/80 text-sm mt-1">يمكنك تحديد المنطقة على الخريطة بالنقر على النقاط لتحديد المضلع</p>
        </div>
        
        <form action="{{ route('admin.areas.store') }}" method="POST" class="p-6">
            @csrf
            
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Left Column - Form Fields -->
                <div class="space-y-5">
                    <div>
                        <label class="block text-sm font-semibold text-secondary-700 dark:text-secondary-300 mb-2">
                            اسم المنطقة <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <span class="absolute right-3 top-1/2 -translate-y-1/2 text-secondary-400">
                                <i class="fas fa-tag"></i>
                            </span>
                            <input type="text" name="name" class="w-full pr-10 pl-4 py-3 border border-secondary-300 dark:border-secondary-600 rounded-xl focus:ring-2 focus:ring-primary-500 @error('name') border-red-500 @enderror" value="{{ old('name') }}" required placeholder="مثال: المنطقة المركزية">
                        </div>
                        @error('name')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-secondary-700 dark:text-secondary-300 mb-2">
                                خط العرض <span class="text-red-500">*</span>
                            </label>
                            <input type="number" step="any" name="center_latitude" class="w-full px-4 py-3 border border-secondary-300 dark:border-secondary-600 rounded-xl focus:ring-2 focus:ring-primary-500 @error('center_latitude') border-red-500 @enderror" value="{{ old('center_latitude', '15.3694') }}" required>
                            @error('center_latitude')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div>
                            <label class="block text-sm font-semibold text-secondary-700 dark:text-secondary-300 mb-2">
                                خط الطول <span class="text-red-500">*</span>
                            </label>
                            <input type="number" step="any" name="center_longitude" class="w-full px-4 py-3 border border-secondary-300 dark:border-secondary-600 rounded-xl focus:ring-2 focus:ring-primary-500 @error('center_longitude') border-red-500 @enderror" value="{{ old('center_longitude', '44.1910') }}" required>
                            @error('center_longitude')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-secondary-700 dark:text-secondary-300 mb-2">
                            إحداثيات المضلع (Polygon)
                        </label>
                        <textarea name="polygon_coordinates" class="w-full px-4 py-3 border border-secondary-300 dark:border-secondary-600 rounded-xl focus:ring-2 focus:ring-primary-500 font-mono text-sm @error('polygon_coordinates') border-red-500 @enderror" rows="4" placeholder="[[[44.1810,15.3694], [44.2010,15.3694], [44.2010,15.3894], [44.1810,15.3894], [44.1810,15.3694]]]">{{ old('polygon_coordinates') }}</textarea>
                        <p class="text-secondary-400 text-xs mt-1 flex items-center gap-1">
                            <i class="fas fa-info-circle"></i>
                            صيغة JSON: [[[lng, lat], [lng, lat], ...]]
                        </p>
                        @error('polygon_coordinates')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                
                <!-- Right Column - Map -->
                <div>
                    <label class="block text-sm font-semibold text-secondary-700 dark:text-secondary-300 mb-2">
                        تحديد المنطقة على الخريطة
                    </label>
                    <div id="map" class="w-full h-96 rounded-xl border-2 border-primary-200 dark:border-primary-800 overflow-hidden"></div>
                    <div class="flex gap-2 mt-3">
                        <button type="button" id="resetMapBtn" class="px-4 py-2 bg-amber-500 hover:bg-amber-600 text-white rounded-lg transition-all flex items-center gap-2">
                            <i class="fas fa-trash-alt"></i>
                            إعادة تعيين الخريطة
                        </button>
                        <button type="button" id="fitBoundsBtn" class="px-4 py-2 bg-info-500 hover:bg-info-600 text-white rounded-lg transition-all flex items-center gap-2">
                            <i class="fas fa-expand"></i>
                            تكبير على المضلع
                        </button>
                    </div>
                    <p class="text-secondary-500 text-xs mt-2 flex items-center gap-1">
                        <i class="fas fa-mouse-pointer text-primary-500"></i>
                        انقر على الخريطة لإضافة نقاط، انقر على النقطة الأولى لإغلاق المضلع
                    </p>
                </div>
            </div>
            
            <!-- Form Actions -->
            <div class="flex gap-3 mt-6 pt-4 border-t border-secondary-200 dark:border-secondary-700">
                <button type="submit" class="px-6 py-2.5 bg-primary-500 hover:bg-primary-600 text-white rounded-xl transition-all flex items-center gap-2">
                    <i class="fas fa-save"></i>
                    حفظ المنطقة
                </button>
                <a href="{{ route('admin.areas.index') }}" class="px-6 py-2.5 bg-secondary-200 dark:bg-secondary-700 text-secondary-700 dark:text-secondary-300 rounded-xl hover:bg-secondary-300 transition-all flex items-center gap-2">
                    <i class="fas fa-times"></i>
                    إلغاء
                </a>
            </div>
        </form>
    </div>
</div>

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
    #map { height: 400px; width: 100%; border-radius: 12px; }
    .leaflet-control-attribution { font-size: 9px; }
</style>
@endpush

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
$(document).ready(function() {
    // Initialize map
    var map = L.map('map').setView([15.3694, 44.1910], 12);
    
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
    }).addTo(map);
    
    var polygonPoints = [];
    var polygonLayer = null;
    var markers = [];
    
    function addMarker(lat, lng) {
        var marker = L.marker([lat, lng], { draggable: false }).addTo(map);
        markers.push(marker);
        return marker;
    }
    
    function clearMarkers() {
        markers.forEach(function(marker) {
            map.removeLayer(marker);
        });
        markers = [];
    }
    
    function updateCoordinates() {
        if (polygonPoints.length > 2) {
            // Convert to GeoJSON format [lng, lat]
            var coordinates = polygonPoints.map(function(point) {
                return [point[1], point[0]];
            });
            // Close the polygon
            coordinates.push(coordinates[0]);
            $('textarea[name="polygon_coordinates"]').val(JSON.stringify([coordinates]));
        }
    }
    
    function drawPolygon() {
        if (polygonLayer) {
            map.removeLayer(polygonLayer);
        }
        
        if (polygonPoints.length > 2) {
            polygonLayer = L.polygon(polygonPoints, {
                color: '#6366f1',
                weight: 3,
                fillOpacity: 0.2,
                dashArray: '5, 5'
            }).addTo(map);
            
            map.fitBounds(polygonLayer.getBounds());
        } else if (polygonPoints.length === 1) {
            map.setView(polygonPoints[0], 15);
        }
    }
    
    map.on('click', function(e) {
        var lat = e.latlng.lat;
        var lng = e.latlng.lng;
        
        polygonPoints.push([lat, lng]);
        addMarker(lat, lng);
        drawPolygon();
        updateCoordinates();
    });
    
    $('#resetMapBtn').on('click', function() {
        polygonPoints = [];
        if (polygonLayer) {
            map.removeLayer(polygonLayer);
        }
        clearMarkers();
        $('textarea[name="polygon_coordinates"]').val('');
        map.setView([15.3694, 44.1910], 12);
    });
    
    $('#fitBoundsBtn').on('click', function() {
        if (polygonLayer) {
            map.fitBounds(polygonLayer.getBounds());
        } else if (polygonPoints.length > 0) {
            var bounds = L.latLngBounds(polygonPoints);
            map.fitBounds(bounds);
        }
    });
    
    // Initialize from existing coordinates if any
    var existingCoords = $('textarea[name="polygon_coordinates"]').val();
    if (existingCoords) {
        try {
            var coords = JSON.parse(existingCoords);
            if (coords && coords[0] && coords[0].length > 0) {
                polygonPoints = coords[0].map(function(coord) {
                    return [coord[1], coord[0]];
                });
                // Remove last point if it's duplicate of first
                if (polygonPoints.length > 1 && 
                    polygonPoints[0][0] === polygonPoints[polygonPoints.length-1][0] &&
                    polygonPoints[0][1] === polygonPoints[polygonPoints.length-1][1]) {
                    polygonPoints.pop();
                }
                drawPolygon();
                markers.forEach(m => map.removeLayer(m));
                markers = [];
                polygonPoints.forEach(function(point) {
                    addMarker(point[0], point[1]);
                });
            }
        } catch(e) {}
    }
});
</script>
@endpush
@endsection