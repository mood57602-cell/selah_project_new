<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Area;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class AreaController extends Controller
{
    /**
     * عرض قائمة المناطق
     */
    public function index(Request $request)
    {
        $query = Area::query();
        
        // البحث
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where('name', 'like', "%{$search}%");
        }
        
        // الترتيب
        $query->orderBy('name');
        $areas = $query->paginate($request->get('per_page', 15));
        
        // إضافة عدد المستخدمين والمحلات لكل منطقة
        foreach ($areas as $area) {
            $area->users_count = $area->users()->count();
            $area->stores_count = $area->stores()->count();
        }
        
        return view('admin.areas.index', compact('areas'));
    }

    /**
     * عرض نموذج إضافة منطقة جديدة
     */
    public function create()
    {
        return view('admin.areas.create');
    }

    /**
     * تخزين منطقة جديدة
     */
    public function store(Request $request)
    {
        $data = $request->all();
        
        // معالجة إحداثيات المضلع
        if (isset($data['polygon_coordinates']) && is_string($data['polygon_coordinates']) && $data['polygon_coordinates'] !== '') {
            $decoded = json_decode($data['polygon_coordinates'], true);
            $data['polygon_coordinates'] = $decoded ?: null;
        }

        $validator = Validator::make($data, [
            'name' => 'required|string|max:255|unique:areas',
            'center_latitude' => 'required|numeric|between:-90,90',
            'center_longitude' => 'required|numeric|between:-180,180',
            'polygon_coordinates' => 'nullable|array',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $area = Area::create($data);

        ActivityLog::log(auth()->user(), 'area_created', "تم إضافة منطقة جديدة #{$area->id} - {$area->name}", 'area', $area->id);

        return redirect()->route('admin.areas.index')
            ->with('success', 'تم إضافة المنطقة بنجاح');
    }

    /**
     * عرض تفاصيل المنطقة
     */
    public function show($id)
    {
        $area = Area::withCount(['users', 'stores', 'supportTeams'])->findOrFail($id);
        
        // إحصائيات المنطقة
        $stats = [
            'users' => $area->users()->count(),
            'stores' => $area->stores()->count(),
            'merchants' => $area->stores()->where('store_type', 'تاجر')->count(),
            'groceries' => $area->stores()->where('store_type', 'بقالة')->count(),
            'support_teams' => $area->supportTeams()->count(),
            'delivery_rules_from' => $area->deliveryFeeRulesFrom()->count(),
            'delivery_rules_to' => $area->deliveryFeeRulesTo()->count(),
        ];
        
        return view('admin.areas.show', compact('area', 'stats'));
    }

    /**
     * عرض نموذج تعديل المنطقة
     */
    public function edit($id)
    {
        $area = Area::findOrFail($id);
        return view('admin.areas.edit', compact('area'));
    }

    /**
     * تحديث بيانات المنطقة
     */
    public function update(Request $request, $id)
    {
        $area = Area::findOrFail($id);
        $data = $request->all();
        
        // معالجة إحداثيات المضلع
        if (isset($data['polygon_coordinates']) && is_string($data['polygon_coordinates']) && $data['polygon_coordinates'] !== '') {
            $decoded = json_decode($data['polygon_coordinates'], true);
            $data['polygon_coordinates'] = $decoded ?: null;
        }

        $validator = Validator::make($data, [
            'name' => 'required|string|max:255|unique:areas,name,' . $id,
            'center_latitude' => 'required|numeric|between:-90,90',
            'center_longitude' => 'required|numeric|between:-180,180',
            'polygon_coordinates' => 'nullable|array',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $area->update($data);

        ActivityLog::log(auth()->user(), 'area_updated', "تم تحديث المنطقة #{$area->id} - {$area->name}", 'area', $area->id);

        return redirect()->route('admin.areas.index')
            ->with('success', 'تم تحديث المنطقة بنجاح');
    }

    /**
     * حذف المنطقة
     */
    public function destroy($id)
    {
        $area = Area::findOrFail($id);
        
        if ($area->users()->count() > 0) {
            return redirect()->back()
                ->with('error', 'لا يمكن حذف المنطقة لوجود مستخدمين مرتبطين بها');
        }
        
        if ($area->stores()->count() > 0) {
            return redirect()->back()
                ->with('error', 'لا يمكن حذف المنطقة لوجود محلات مرتبطة بها');
        }
        
        $areaName = $area->name;
        $area->delete();

        ActivityLog::log(auth()->user(), 'area_deleted', "تم حذف المنطقة #{$area->id} - {$areaName}", 'area', $area->id);

        return redirect()->route('admin.areas.index')
            ->with('success', 'تم حذف المنطقة بنجاح');
    }

    /**
     * عرض خريطة المناطق
     */
    public function mapView()
    {
        $areas = Area::all();
        
        // إضافة عدد المستخدمين والمحلات لكل منطقة
        foreach ($areas as $area) {
            $area->users_count = $area->users()->count();
            $area->stores_count = $area->stores()->count();
        }
        
        return view('admin.areas.map', compact('areas'));
    }

    /**
     * الحصول على بيانات الخريطة (GeoJSON)
     */
    public function getMapData()
    {
        $areas = Area::all();
        
        $features = [];
        
        foreach ($areas as $area) {
            $feature = [
                'type' => 'Feature',
                'properties' => [
                    'id' => $area->id,
                    'name' => $area->name,
                    'center' => [$area->center_longitude, $area->center_latitude],
                    'users_count' => $area->users()->count(),
                    'stores_count' => $area->stores()->count(),
                ],
                'geometry' => [
                    'type' => 'Polygon',
                    'coordinates' => $area->polygon_coordinates ?: [[
                        [$area->center_longitude - 0.01, $area->center_latitude - 0.01],
                        [$area->center_longitude + 0.01, $area->center_latitude - 0.01],
                        [$area->center_longitude + 0.01, $area->center_latitude + 0.01],
                        [$area->center_longitude - 0.01, $area->center_latitude + 0.01],
                        [$area->center_longitude - 0.01, $area->center_latitude - 0.01],
                    ]]
                ]
            ];
            
            $features[] = $feature;
        }
        
        return response()->json([
            'type' => 'FeatureCollection',
            'features' => $features
        ]);
    }

    /**
     * الحصول على منطقة معينة للخريطة (API)
     */
    public function getAreaGeoJson($id)
    {
        $area = Area::findOrFail($id);
        
        return response()->json([
            'type' => 'Feature',
            'properties' => [
                'id' => $area->id,
                'name' => $area->name,
                'center' => [$area->center_longitude, $area->center_latitude],
            ],
            'geometry' => [
                'type' => 'Polygon',
                'coordinates' => $area->polygon_coordinates
            ]
        ]);
    }

    /**
     * الحصول على إحصائيات المنطقة (API)
     */
    public function getAreaStats($id)
    {
        $area = Area::findOrFail($id);
        
        return response()->json([
            'id' => $area->id,
            'name' => $area->name,
            'users_count' => $area->users()->count(),
            'stores_count' => $area->stores()->count(),
            'merchants_count' => $area->stores()->where('store_type', 'تاجر')->count(),
            'groceries_count' => $area->stores()->where('store_type', 'بقالة')->count(),
            'support_teams_count' => $area->supportTeams()->count(),
            'delivery_rules_from' => $area->deliveryFeeRulesFrom()->count(),
            'delivery_rules_to' => $area->deliveryFeeRulesTo()->count(),
        ]);
    }
}