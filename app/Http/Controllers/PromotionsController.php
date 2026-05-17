<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Promotion;
use App\Models\ActivityLog;
use App\Models\Notification;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class PromotionsController extends Controller
{
    /**
     * عرض قائمة الإعلانات الترويجية
     */
    public function index(Request $request)
    {
        $query = Promotion::with(['store', 'creator']);
        
        // تطبيق الفلاتر
        if ($request->has('payment_status') && $request->payment_status != '') {
            $query->where('payment_status', $request->payment_status);
        }
        
        if ($request->has('position') && $request->position != '') {
            $query->where('position', $request->position);
        }
        
        if ($request->has('store_id') && $request->store_id != '') {
            $query->where('store_id', $request->store_id);
        }
        
        if ($request->has('is_active') && $request->is_active != '') {
            $query->where('is_active', $request->is_active);
        }
        
        // البحث
        if ($request->has('search') && $request->search != '') {
            $query->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
        }
        
        // ترتيب حسب الفعالية أولاً
        $query->orderByRaw("CASE 
            WHEN is_active = 1 AND start_date <= NOW() AND end_date >= NOW() THEN 1
            WHEN is_active = 1 THEN 2
            ELSE 3 
        END")
        ->orderBy('created_at', 'desc');
        
        $promotions = $query->paginate($request->get('per_page', 15));
        
        // إضافة خاصية النشاط الحالي لكل إعلان
        foreach ($promotions as $promotion) {
            $promotion->is_currently_active = $promotion->is_currently_active;
        }
        
        // الإحصائيات
        $stats = [
            'total' => Promotion::count(),
            'active' => Promotion::active()->count(),
            'pending_payment' => Promotion::whereIn('payment_status', ['غير_مدفوع', 'معلق'])->count(),
            'total_amount' => Promotion::sum('amount'),
        ];
        
        return view('admin.promotions.index', compact('promotions', 'stats'));
    }

    /**
     * عرض نموذج إضافة إعلان جديد
     */
    public function create()
    {
        return view('admin.promotions.create');
    }

    /**
     * تخزين إعلان جديد
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'store_id' => 'required|exists:stores,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'position' => 'required|in:top,middle,bottom',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'amount' => 'required|numeric|min:0',
            'is_active' => 'boolean',
        ]);
        
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }
        
        $data = $request->except('image');
        
        // معالجة الصورة
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $filename = 'promotion_' . time() . '_' . Str::random(10) . '.' . $image->getClientOriginalExtension();
            $path = $image->storeAs('promotions', $filename, 'public');
            $data['image_url'] = Storage::url($path);
        }
        
        $data['created_by'] = Auth::id();
        $data['is_active'] = $request->has('is_active');
        
        $promotion = Promotion::create($data);
        
        ActivityLog::log(auth()->user(), 'promotion_created', "تم إنشاء إعلان ترويجي جديد #{$promotion->id} - {$promotion->title}", 'promotion', $promotion->id);
        
        // إشعار لصاحب المحل
        if ($promotion->store && $promotion->store->owner) {
            Notification::create([
                'user_id' => $promotion->store->owner->id,
                'title' => 'تم إنشاء إعلان ترويجي',
                'body' => 'تم إنشاء إعلان ترويجي لمحلك: ' . $promotion->title,
                'data' => ['promotion_id' => $promotion->id, 'type' => 'promotion_created'],
                'is_read' => false,
            ]);
        }
        
        return redirect()->route('admin.promotions.index')
            ->with('success', 'تم إنشاء الإعلان الترويجي بنجاح');
    }

    /**
     * عرض تفاصيل الإعلان
     */
    public function show($id)
    {
        $promotion = Promotion::with(['store', 'creator', 'approver'])->findOrFail($id);
        
        return view('admin.promotions.show', compact('promotion'));
    }

    /**
     * عرض نموذج تعديل الإعلان
     */
    public function edit($id)
    {
        $promotion = Promotion::findOrFail($id);
        return view('admin.promotions.edit', compact('promotion'));
    }

    /**
     * تحديث الإعلان
     */
    public function update(Request $request, $id)
    {
        $promotion = Promotion::findOrFail($id);
        
        $validator = Validator::make($request->all(), [
            'store_id' => 'required|exists:stores,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'position' => 'required|in:top,middle,bottom',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'amount' => 'required|numeric|min:0',
            'is_active' => 'boolean',
            'remove_image' => 'nullable|boolean',
        ]);
        
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }
        
        $data = $request->except(['image', 'remove_image']);
        
        // معالجة الصورة
        if ($request->has('remove_image') && $request->remove_image && $promotion->image_url) {
            $oldPath = str_replace('/storage/', '', $promotion->image_url);
            Storage::disk('public')->delete($oldPath);
            $data['image_url'] = null;
        }
        
        if ($request->hasFile('image')) {
            // حذف الصورة القديمة
            if ($promotion->image_url) {
                $oldPath = str_replace('/storage/', '', $promotion->image_url);
                Storage::disk('public')->delete($oldPath);
            }
            
            $image = $request->file('image');
            $filename = 'promotion_' . time() . '_' . Str::random(10) . '.' . $image->getClientOriginalExtension();
            $path = $image->storeAs('promotions', $filename, 'public');
            $data['image_url'] = Storage::url($path);
        }
        
        $data['is_active'] = $request->has('is_active');
        
        $promotion->update($data);
        
        ActivityLog::log(auth()->user(), 'promotion_updated', "تم تحديث الإعلان الترويجي #{$promotion->id} - {$promotion->title}", 'promotion', $promotion->id);
        
        return redirect()->route('admin.promotions.index')
            ->with('success', 'تم تحديث الإعلان الترويجي بنجاح');
    }

    /**
     * حذف الإعلان
     */
    public function destroy($id)
    {
        $promotion = Promotion::findOrFail($id);
        
        // حذف الصورة المرتبطة
        if ($promotion->image_url) {
            $path = str_replace('/storage/', '', $promotion->image_url);
            Storage::disk('public')->delete($path);
        }
        
        $promotionTitle = $promotion->title;
        $promotion->delete();
        
        ActivityLog::log(auth()->user(), 'promotion_deleted', "تم حذف الإعلان الترويجي #{$promotion->id} - {$promotionTitle}", 'promotion', $promotion->id);
        
        return redirect()->route('admin.promotions.index')
            ->with('success', 'تم حذف الإعلان الترويجي بنجاح');
    }

    /**
     * تحديث حالة الدفع للإعلان
     */
    public function updatePaymentStatus(Request $request, $id)
    {
        $promotion = Promotion::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'payment_status' => 'required|in:مدفوع,غير_مدفوع,معلق',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $oldStatus = $promotion->payment_status;
        $promotion->update([
            'payment_status' => $request->payment_status,
        ]);

        ActivityLog::log(auth()->user(), 'promotion_payment_updated', "تم تحديث حالة الدفع للإعلان #{$promotion->id} من {$oldStatus} إلى {$request->payment_status}", 'promotion', $promotion->id);
        
        // إذا تم الدفع، تفعيل الإعلان
        if ($request->payment_status == 'مدفوع' && !$promotion->is_active) {
            $promotion->is_active = true;
            $promotion->save();
        }

        return redirect()->back()->with('success', 'تم تحديث حالة الدفع بنجاح');
    }

    /**
     * تبديل حالة الإعلان (تفعيل/تعطيل)
     */
    public function toggleStatus($id)
    {
        $promotion = Promotion::findOrFail($id);
        $promotion->is_active = !$promotion->is_active;
        $promotion->save();

        $status = $promotion->is_active ? 'تفعيل' : 'تعطيل';
        
        ActivityLog::log(auth()->user(), 'promotion_toggled', "تم {$status} الإعلان الترويجي #{$promotion->id} - {$promotion->title}", 'promotion', $promotion->id);
        
        return redirect()->back()->with('success', "تم {$status} الإعلان الترويجي بنجاح");
    }

    /**
     * الموافقة على الإعلان (للمدير)
     */
    public function approve($id)
    {
        $promotion = Promotion::findOrFail($id);
        
        $promotion->approved_by = Auth::id();
        $promotion->is_active = true;
        $promotion->save();
        
        ActivityLog::log(auth()->user(), 'promotion_approved', "تمت الموافقة على الإعلان الترويجي #{$promotion->id} - {$promotion->title}", 'promotion', $promotion->id);
        
        return redirect()->back()->with('success', 'تمت الموافقة على الإعلان الترويجي');
    }

    /**
     * الحصول على الإعلانات النشطة (API للواجهة الأمامية)
     */
    public function getActivePromotions(Request $request)
    {
        $position = $request->get('position');
        
        $query = Promotion::active()->with('store');
        
        if ($position && in_array($position, ['top', 'middle', 'bottom'])) {
            $query->where('position', $position);
        }
        
        $promotions = $query->orderBy('created_at', 'desc')->get();
        
        return response()->json($promotions);
    }
}