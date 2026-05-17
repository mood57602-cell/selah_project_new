<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Store;
use App\Models\User;
use App\Models\Area;
use App\Models\Product;
use App\Models\Order;
use App\Models\Invoice;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class StoresController extends Controller
{
    /**
     * عرض قائمة المحلات مع الفلاتر
     */
    public function index(Request $request)
    {
        $query = Store::with(['owner', 'area']);
        $me = Auth::user();
        
        // فلتر المنطقة لموظف الدعم
        if ($me && $me->isSupport()) {
            $query->where('area_id', $me->area_id);
        }
        
        // تطبيق الفلاتر
        if ($request->has('store_type') && $request->store_type != '') {
            $query->where('store_type', $request->store_type);
        }
        
        if ($request->has('is_approved') && $request->is_approved != '') {
            $query->where('is_approved', $request->is_approved);
        }
        
        if ($request->has('area_id') && $request->area_id != '') {
            $query->where('area_id', $request->area_id);
        }
        
        if ($request->has('user_id') && $request->user_id != '') {
            $query->where('user_id', $request->user_id);
        }
        
        // البحث
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('store_name', 'like', "%{$search}%")
                  ->orWhere('address', 'like', "%{$search}%")
                  ->orWhereHas('owner', function($ownerQuery) use ($search) {
                      $ownerQuery->where(DB::raw("CONCAT(first_name, ' ', father_name, ' ', grandfather_name, ' ', last_name)"), 'like', "%{$search}%")
                                 ->orWhere('phone', 'like', "%{$search}%");
                  });
            });
        }
        
        // الترتيب
        $sort = $request->get('sort', 'newest');
        switch ($sort) {
            case 'oldest':
                $query->oldest();
                break;
            case 'name_asc':
                $query->orderBy('store_name', 'asc');
                break;
            case 'name_desc':
                $query->orderBy('store_name', 'desc');
                break;
            default:
                $query->latest();
                break;
        }
        
        $stores = $query->paginate($request->get('per_page', 15));
        
        // الإحصائيات
        if ($me && $me->isSupport()) {
            $areaId = $me->area_id;
            $stats = [
                'total' => Store::where('area_id', $areaId)->count(),
                'merchants' => Store::where('store_type', 'تاجر')->where('area_id', $areaId)->count(),
                'groceries' => Store::where('store_type', 'بقالة')->where('area_id', $areaId)->count(),
                'pending' => Store::where('is_approved', false)->where('area_id', $areaId)->count(),
                'approved' => Store::where('is_approved', true)->where('area_id', $areaId)->count(),
                'total_products' => Product::whereHas('store', fn($q) => $q->where('area_id', $areaId))->count(),
            ];
        } else {
            $stats = [
                'total' => Store::count(),
                'merchants' => Store::where('store_type', 'تاجر')->count(),
                'groceries' => Store::where('store_type', 'بقالة')->count(),
                'pending' => Store::where('is_approved', false)->count(),
                'approved' => Store::where('is_approved', true)->count(),
                'total_products' => Product::count(),
            ];
        }
        
        $areas = Area::all();
        
        return view('admin.stores.index', compact('stores', 'stats', 'areas'));
    }

    /**
     * تصدير بيانات المحلات
     */
    public function export(Request $request)
    {
        $format = $request->get('format', 'excel');

        if ($format === 'pdf') {
            $report = new ReportController();
            return $report->exportPDF('stores', $request);
        }

        $report = new ReportController();
        return $report->exportExcel('stores', $request);
    }

    /**
     * حذف جماعي للمحلات
     */
    public function bulkDelete(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'integer'
        ]);

        $ids = $request->input('ids', []);
        $deleted = 0;
        $skipped = 0;

        foreach ($ids as $id) {
            $store = Store::withCount(['products', 'orders'])->find($id);
            if (!$store) { 
                $skipped++; 
                continue; 
            }

            try {
                $this->ensureSupportCanManageStore($store);
            } catch (\Exception $e) {
                $skipped++; 
                continue;
            }

            if ($store->products_count > 0 || $store->orders_count > 0) {
                $skipped++; 
                continue;
            }

            $store->delete();
            $deleted++;

            ActivityLog::log(auth()->user(), 'store_bulk_deleted', "حذف المحل #{$store->id}", 'store', $store->id);
        }

        return response()->json(['deleted' => $deleted, 'skipped' => $skipped]);
    }

    /**
     * عرض نموذج إضافة محل جديد
     */
    public function create()
    {
        $areas = Area::all();
        $ownersQuery = User::where('role', 'مالك_محل')
                     ->where('is_active', true)
                     ->where('registration_status', 'موافق');
        $me = Auth::user();
        if ($me && $me->isSupport()) {
            $ownersQuery->where('area_id', $me->area_id);
        }
        $owners = $ownersQuery->get();
        
        return view('admin.stores.create', compact('areas', 'owners'));
    }

    /**
     * تخزين محل جديد
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:users,id',
            'store_type' => 'required|in:تاجر,بقالة',
            'store_name' => 'required|string|max:255',
            'commercial_info' => 'nullable|array',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'address' => 'required|string',
            'area_id' => 'nullable|exists:areas,id',
            'is_approved' => 'boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $data = $request->all();
        $data['is_approved'] = $request->has('is_approved');
        
        if ($data['is_approved']) {
            $data['approved_by'] = auth()->id();
            $data['approved_at'] = now();
        }

        $store = Store::create($data);

        // تسجيل النشاط
        ActivityLog::log(auth()->user(), 'store_created', "تم إضافة المحل #{$store->id} - {$store->store_name}", 'store', $store->id);

        return redirect()->route('admin.stores.show', $store->id)
            ->with('success', 'تم إضافة المحل بنجاح');
    }

    /**
     * عرض تفاصيل المحل
     */
    public function show($id)
    {
        $store = Store::with(['owner', 'area', 'approvedBy'])
                      ->withCount(['products', 'orders'])
                      ->findOrFail($id);
        $this->ensureSupportCanManageStore($store);
        
        $recentProducts = $store->products()->latest()->limit(5)->get();
        $recentOrders = $store->orders()->with('orderDetails')->latest()->limit(5)->get();
        
        $stats = [
            'total_products' => $store->products()->count(),
            'available_products' => $store->products()->where('is_available', true)->count(),
            'total_orders' => $store->orders()->count(),
            'pending_orders' => $store->orders()->where('status', 'قيد_الانتظار')->count(),
            'completed_orders' => $store->orders()->where('status', 'مكتمل')->count(),
            'total_invoices_sent' => $store->invoicesSent()->count(),
            'total_invoices_received' => $store->invoicesReceived()->count(),
        ];
        
        return view('admin.stores.show', compact('store', 'recentProducts', 'recentOrders', 'stats'));
    }

    /**
     * عرض نموذج تعديل المحل
     */
    public function edit($id)
    {
        $store = Store::findOrFail($id);
        $this->ensureSupportCanManageStore($store);
        $areas = Area::all();
        $ownersQuery = User::where('role', 'مالك_محل')
                     ->where('is_active', true);
        $me = Auth::user();
        if ($me && $me->isSupport()) {
            $ownersQuery->where('area_id', $me->area_id);
        }
        $owners = $ownersQuery->get();
        
        return view('admin.stores.edit', compact('store', 'areas', 'owners'));
    }

    /**
     * تحديث بيانات المحل
     */
    public function update(Request $request, $id)
    {
        $store = Store::findOrFail($id);
        $this->ensureSupportCanManageStore($store);

        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:users,id',
            'store_type' => 'required|in:تاجر,بقالة',
            'store_name' => 'required|string|max:255',
            'commercial_info' => 'nullable|array',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'address' => 'required|string',
            'area_id' => 'nullable|exists:areas,id',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $data = $request->all();
        
        // معالجة المعلومات التجارية كـ JSON
        if (isset($data['commercial_info']) && is_string($data['commercial_info'])) {
            $data['commercial_info'] = json_decode($data['commercial_info'], true) ?: null;
        }
        
        $store->update($data);

        ActivityLog::log(auth()->user(), 'store_updated', "تم تحديث المحل #{$store->id} - {$store->store_name}", 'store', $store->id);

        return redirect()->route('admin.stores.show', $store->id)
            ->with('success', 'تم تحديث بيانات المحل بنجاح');
    }

    /**
     * حذف المحل
     */
    public function destroy($id)
    {
        $store = Store::findOrFail($id);
        $this->ensureSupportCanManageStore($store);
        
        // التحقق من عدم وجود منتجات أو طلبات مرتبطة
        if ($store->products()->count() > 0) {
            return redirect()->back()
                ->with('error', 'لا يمكن حذف المحل لأنه يحتوي على منتجات');
        }
        
        if ($store->orders()->count() > 0) {
            return redirect()->back()
                ->with('error', 'لا يمكن حذف المحل لأنه يحتوي على طلبات');
        }
        
        $storeName = $store->store_name;
        $store->delete();

        ActivityLog::log(auth()->user(), 'store_deleted', "تم حذف المحل #{$store->id} - {$storeName}", 'store', $store->id);

        return redirect()->route('admin.stores.index')
            ->with('success', 'تم حذف المحل بنجاح');
    }

    /**
     * الموافقة على المحل
     */
    public function approve($id)
    {
        $store = Store::findOrFail($id);
        $this->ensureSupportCanManageStore($store);
        
        $store->is_approved = true;
        $store->approved_by = auth()->id();
        $store->approved_at = now();
        $store->save();

        ActivityLog::log(auth()->user(), 'store_approved', "تمت الموافقة على المحل #{$store->id} - {$store->store_name}", 'store', $store->id);

        // إرسال إشعار للمالك
        if ($store->owner) {
            \App\Models\Notification::create([
                'user_id' => $store->owner->id,
                'title' => 'تم الموافقة على محلك',
                'body' => 'تمت الموافقة على محل ' . $store->store_name . ' ويمكنك الآن البدء في إدارة منتجاته',
                'data' => ['store_id' => $store->id, 'type' => 'store_approved'],
                'is_read' => false,
            ]);
        }

        return redirect()->back()
            ->with('success', 'تمت الموافقة على المحل بنجاح');
    }

    /**
     * رفض المحل مع سبب الرفض
     */
    public function reject(Request $request, $id)
    {
        $request->validate([
            'rejection_reason' => 'required|string|max:500',
        ]);

        $store = Store::findOrFail($id);
        $this->ensureSupportCanManageStore($store);
        
        $storeName = $store->store_name;
        $store->delete();

        ActivityLog::log(auth()->user(), 'store_rejected', "تم رفض المحل #{$store->id} - {$storeName}. السبب: {$request->rejection_reason}", 'store', $store->id);

        return redirect()->route('admin.stores.index')
            ->with('success', 'تم رفض المحل');
    }

    /**
     * تبديل حالة المحل (تفعيل/تعطيل)
     */
    public function toggleStatus($id)
    {
        $store = Store::withTrashed()->findOrFail($id);
        $this->ensureSupportCanManageStore($store);
        
        if ($store->trashed()) {
            $store->restore();
            $status = 'تفعيل';
            $message = 'تم تفعيل المحل بنجاح';
        } else {
            $store->delete();
            $status = 'تعطيل';
            $message = 'تم تعطيل المحل بنجاح';
        }

        ActivityLog::log(auth()->user(), 'store_toggled', "تم {$status} المحل #{$store->id} - {$store->store_name}", 'store', $store->id);

        return redirect()->back()
            ->with('success', $message);
    }

    /**
     * عرض منتجات المحل
     */
    public function products($id)
    {
        $store = Store::findOrFail($id);
        $this->ensureSupportCanManageStore($store);
        
        $query = $store->products()->with('offers');
        
        if (request()->has('search') && request()->search != '') {
            $query->where('name', 'like', '%' . request()->search . '%');
        }
        
        if (request()->has('is_available') && request()->is_available != '') {
            $query->where('is_available', request()->is_available);
        }
        
        $products = $query->orderBy('name')->paginate(15);
        
        return view('admin.stores.products', compact('store', 'products'));
    }

    /**
     * عرض طلبات المحل
     */
    public function orders($id)
    {
        $store = Store::findOrFail($id);
        $this->ensureSupportCanManageStore($store);
        
        $query = $store->orders()->with(['orderDetails.product', 'paymentMethod', 'grocery']);
        
        if (request()->has('status') && request()->status != '') {
            $query->where('status', request()->status);
        }
        
        if (request()->has('date_from') && request()->date_from != '') {
            $query->whereDate('created_at', '>=', request()->date_from);
        }
        
        if (request()->has('date_to') && request()->date_to != '') {
            $query->whereDate('created_at', '<=', request()->date_to);
        }
        
        $orders = $query->latest()->paginate(15);
        
        return view('admin.stores.orders', compact('store', 'orders'));
    }

    /**
     * عرض فواتير المحل
     */
    public function invoices($id)
    {
        $store = Store::findOrFail($id);
        $this->ensureSupportCanManageStore($store);
        
        $sentInvoices = $store->invoicesSent()->with('customer')->latest()->paginate(10, ['*'], 'sent');
        $receivedInvoices = $store->invoicesReceived()->with('merchant')->latest()->paginate(10, ['*'], 'received');
        
        return view('admin.stores.invoices', compact('store', 'sentInvoices', 'receivedInvoices'));
    }

    /**
     * التحقق من صلاحية موظف الدعم لإدارة المحل
     */
    protected function ensureSupportCanManageStore(Store $store)
    {
        $me = Auth::user();
        if ($me && $me->isSupport()) {
            if ($me->area_id !== $store->area_id) {
                abort(403, 'غير مصرح لك بعرض هذا المحل');
            }
        }
    }
}