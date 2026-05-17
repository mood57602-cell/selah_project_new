<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DeliveryFeeRule;
use App\Models\Area;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class DeliveryFeeRuleController extends Controller
{
    /**
     * عرض قائمة قواعد رسوم التوصيل
     */
    public function index(Request $request)
    {
        $query = DeliveryFeeRule::with(['fromArea', 'toArea']);
        
        if ($request->has('from_area_id') && $request->from_area_id != '') {
            $query->where('from_area_id', $request->from_area_id);
        }
        
        if ($request->has('to_area_id') && $request->to_area_id != '') {
            $query->where('to_area_id', $request->to_area_id);
        }
        
        $rules = $query->orderBy('from_area_id')->orderBy('min_distance_km')->paginate(15);
        
        $areas = Area::all();
        
        return view('admin.delivery-fee-rules.index', compact('rules', 'areas'));
    }

    /**
     * عرض نموذج إضافة قاعدة جديدة
     */
    public function create()
    {
        $areas = Area::all();
        return view('admin.delivery-fee-rules.create', compact('areas'));
    }

    /**
     * تخزين قاعدة جديدة
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'from_area_id' => 'required|exists:areas,id',
            'to_area_id' => 'required|exists:areas,id|different:from_area_id',
            'base_fee' => 'required|numeric|min:0',
            'per_km_fee' => 'required|numeric|min:0',
            'min_distance_km' => 'required|numeric|min:0',
            'max_distance_km' => 'required|numeric|min:0|gt:min_distance_km',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // التحقق من عدم وجود قاعدة متداخلة لنفس المنطقتين
        $existing = DeliveryFeeRule::where('from_area_id', $request->from_area_id)
            ->where('to_area_id', $request->to_area_id)
            ->where(function($q) use ($request) {
                $q->whereBetween('min_distance_km', [$request->min_distance_km, $request->max_distance_km])
                  ->orWhereBetween('max_distance_km', [$request->min_distance_km, $request->max_distance_km])
                  ->orWhere(function($sub) use ($request) {
                      $sub->where('min_distance_km', '<=', $request->min_distance_km)
                           ->where('max_distance_km', '>=', $request->max_distance_km);
                  });
            })
            ->exists();

        if ($existing) {
            return redirect()->back()
                ->with('error', 'يوجد قاعدة رسوم توصيل تتداخل مع هذه المسافات لنفس المنطقتين')
                ->withInput();
        }

        $rule = DeliveryFeeRule::create($request->all());

        ActivityLog::log(auth()->user(), 'delivery_fee_rule_created', "تم إضافة قاعدة رسوم توصيل جديدة #{$rule->id}", 'delivery_fee_rule', $rule->id);

        return redirect()->route('admin.delivery-fee-rules.index')
            ->with('success', 'تم إضافة قاعدة رسوم التوصيل بنجاح');
    }

    /**
     * عرض تفاصيل القاعدة
     */
    public function show($id)
    {
        $rule = DeliveryFeeRule::with(['fromArea', 'toArea'])->findOrFail($id);
        return view('admin.delivery-fee-rules.show', compact('rule'));
    }

    /**
     * عرض نموذج تعديل القاعدة
     */
    public function edit($id)
    {
        $rule = DeliveryFeeRule::findOrFail($id);
        $areas = Area::all();
        return view('admin.delivery-fee-rules.edit', compact('rule', 'areas'));
    }

    /**
     * تحديث القاعدة
     */
    public function update(Request $request, $id)
    {
        $rule = DeliveryFeeRule::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'from_area_id' => 'required|exists:areas,id',
            'to_area_id' => 'required|exists:areas,id|different:from_area_id',
            'base_fee' => 'required|numeric|min:0',
            'per_km_fee' => 'required|numeric|min:0',
            'min_distance_km' => 'required|numeric|min:0',
            'max_distance_km' => 'required|numeric|min:0|gt:min_distance_km',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // التحقق من عدم وجود قاعدة متداخلة
        $existing = DeliveryFeeRule::where('from_area_id', $request->from_area_id)
            ->where('to_area_id', $request->to_area_id)
            ->where('id', '!=', $id)
            ->where(function($q) use ($request) {
                $q->whereBetween('min_distance_km', [$request->min_distance_km, $request->max_distance_km])
                  ->orWhereBetween('max_distance_km', [$request->min_distance_km, $request->max_distance_km])
                  ->orWhere(function($sub) use ($request) {
                      $sub->where('min_distance_km', '<=', $request->min_distance_km)
                           ->where('max_distance_km', '>=', $request->max_distance_km);
                  });
            })
            ->exists();

        if ($existing) {
            return redirect()->back()
                ->with('error', 'يوجد قاعدة رسوم توصيل تتداخل مع هذه المسافات لنفس المنطقتين')
                ->withInput();
        }

        $rule->update($request->all());

        ActivityLog::log(auth()->user(), 'delivery_fee_rule_updated', "تم تحديث قاعدة رسوم التوصيل #{$rule->id}", 'delivery_fee_rule', $rule->id);

        return redirect()->route('admin.delivery-fee-rules.index')
            ->with('success', 'تم تحديث قاعدة رسوم التوصيل بنجاح');
    }

    /**
     * حذف القاعدة
     */
    public function destroy($id)
    {
        $rule = DeliveryFeeRule::findOrFail($id);
        
        $ruleId = $rule->id;
        $rule->delete();

        ActivityLog::log(auth()->user(), 'delivery_fee_rule_deleted', "تم حذف قاعدة رسوم التوصيل #{$ruleId}", 'delivery_fee_rule', $ruleId);

        return redirect()->route('admin.delivery-fee-rules.index')
            ->with('success', 'تم حذف قاعدة رسوم التوصيل بنجاح');
    }

    /**
     * اختبار القاعدة (API)
     */
    public function test(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'from_area_id' => 'required|exists:areas,id',
            'to_area_id' => 'required|exists:areas,id',
            'distance' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $rule = DeliveryFeeRule::where('from_area_id', $request->from_area_id)
            ->where('to_area_id', $request->to_area_id)
            ->where('min_distance_km', '<=', $request->distance)
            ->where('max_distance_km', '>=', $request->distance)
            ->first();

        if (!$rule) {
            return response()->json([
                'success' => false,
                'message' => 'لا توجد قاعدة تنطبق على هذه المسافة'
            ]);
        }

        $fee = $rule->calculateFee($request->distance);

        return response()->json([
            'success' => true,
            'rule' => [
                'id' => $rule->id,
                'from_area' => $rule->fromArea->name,
                'to_area' => $rule->toArea->name,
                'base_fee' => $rule->base_fee,
                'per_km_fee' => $rule->per_km_fee,
                'min_distance' => $rule->min_distance_km,
                'max_distance' => $rule->max_distance_km,
            ],
            'fee' => round($fee, 2),
            'distance' => round($request->distance, 2)
        ]);
    }

    /**
     * الحصول على جميع القواعد (API)
     */
    public function getAllRules()
    {
        $rules = DeliveryFeeRule::with(['fromArea', 'toArea'])->get();
        
        return response()->json($rules->map(function($rule) {
            return [
                'id' => $rule->id,
                'from_area' => $rule->fromArea->name,
                'from_area_id' => $rule->from_area_id,
                'to_area' => $rule->toArea->name,
                'to_area_id' => $rule->to_area_id,
                'base_fee' => $rule->base_fee,
                'per_km_fee' => $rule->per_km_fee,
                'min_distance' => $rule->min_distance_km,
                'max_distance' => $rule->max_distance_km,
            ];
        }));
    }
}