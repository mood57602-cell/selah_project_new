<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Store;
use App\Models\Offer;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class ProductsController extends Controller
{
    /**
     * عرض قائمة المنتجات مع الفلاتر والإحصائيات
     */
    public function index(Request $request)
    {
        $query = Product::with(['store', 'offers']);
        $me = auth()->user();
        
        // فلتر المنطقة لموظف الدعم
        if ($me && method_exists($me, 'isSupport') && $me->isSupport()) {
            $areaId = $me->area_id;
            $query->whereHas('store', fn($q) => $q->where('area_id', $areaId));
        }
        
        // تطبيق الفلاتر
        if ($request->has('store_id') && $request->store_id != '') {
            $query->where('store_id', $request->store_id);
        }
        
        if ($request->has('is_available') && $request->is_available != '') {
            $query->where('is_available', $request->is_available);
        }
        
        if ($request->has('category') && $request->category != '') {
            $query->where('category', $request->category);
        }
        
        // البحث
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhereHas('store', function($storeQuery) use ($search) {
                      $storeQuery->where('store_name', 'like', "%{$search}%");
                  });
            });
        }
        
        // الترتيب
        $sort = $request->get('sort', 'newest');
        switch ($sort) {
            case 'oldest':
                $query->oldest();
                break;
            case 'price_asc':
                $query->orderBy('price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('price', 'desc');
                break;
            case 'name_asc':
                $query->orderBy('name', 'asc');
                break;
            case 'name_desc':
                $query->orderBy('name', 'desc');
                break;
            default:
                $query->latest();
                break;
        }
        
        $products = $query->paginate($request->get('per_page', 15));
        
        // الإحصائيات
        $prodQuery = Product::query();
        if ($me && method_exists($me, 'isSupport') && $me->isSupport()) {
            $prodQuery->whereHas('store', fn($q) => $q->where('area_id', $me->area_id));
        }

        $stats = [
            'total' => (clone $prodQuery)->count(),
            'available' => (clone $prodQuery)->where('is_available', true)->count(),
            'unavailable' => (clone $prodQuery)->where('is_available', false)->count(),
            'out_of_stock' => (clone $prodQuery)->where('quantity', '<=', 0)->count(),
            'low_stock' => (clone $prodQuery)->whereColumn('quantity', '<=', 'low_stock_threshold')->where('quantity', '>', 0)->count(),
            'with_offers' => (clone $prodQuery)->whereHas('offers', function($q) {
                $q->where('is_active', true)
                  ->where('start_date', '<=', now())
                  ->where('end_date', '>=', now());
            })->count(),
        ];
        
        $stores = Store::where('is_approved', true)->orderBy('store_name')->get();
        
        return view('admin.products.index', compact('products', 'stats', 'stores'));
    }

    /**
     * عرض نموذج إضافة منتج جديد
     */
    public function create(Request $request)
    {
        $storesQuery = Store::where('is_approved', true)
                      ->where('store_type', 'تاجر')
                      ->orderBy('store_name');
        
        $me = auth()->user();
        if ($me && method_exists($me, 'isSupport') && $me->isSupport()) {
            $storesQuery->where('area_id', $me->area_id);
        }
        
        $stores = $storesQuery->get();
        
        // إذا تم تمرير store_id في الطلب، نستخدمه كقيمة افتراضية
        $selectedStoreId = $request->get('store_id');
        
        return view('admin.products.create', compact('stores', 'selectedStoreId'));
    }

    /**
     * تخزين منتج جديد
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'store_id' => 'required|exists:stores,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'quantity' => 'nullable|integer|min:0',
            'low_stock_threshold' => 'nullable|integer|min:0',
            'unit_type' => 'nullable|string|max:50',
            'pieces_per_unit' => 'nullable|integer|min:1',
            'allow_partial_unit' => 'boolean',
            'min_order_quantity' => 'nullable|numeric|min:0',
            'is_available' => 'boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $allowed = [
            'store_id','name','description','price','quantity','low_stock_threshold',
            'unit_type','pieces_per_unit','allow_partial_unit','min_order_quantity','is_available'
        ];

        $data = $request->only($allowed);
        $data['quantity'] = $request->input('quantity', 0);
        $data['pieces_per_unit'] = $request->input('pieces_per_unit', 1);
        $data['low_stock_threshold'] = $request->input('low_stock_threshold', 0);
        $data['allow_partial_unit'] = $request->has('allow_partial_unit');
        $data['is_available'] = $request->has('is_available');

        $product = Product::create($data);

        // تسجيل النشاط
        ActivityLog::log(auth()->user(), 'product_created', "تم إضافة منتج جديد #{$product->id} - {$product->name}", 'product', $product->id);

        return redirect()->route('admin.products.show', $product->id)
            ->with('success', 'تم إضافة المنتج بنجاح');
    }

    /**
     * عرض تفاصيل المنتج مع الإحصائيات
     */
    public function show($id)
    {
        $product = Product::with(['store', 'offers'])->findOrFail($id);
        
        // التحقق من صلاحية المنطقة لموظف الدعم
        $me = auth()->user();
        if ($me && method_exists($me, 'isSupport') && $me->isSupport()) {
            if ($product->store->area_id !== $me->area_id) {
                abort(403, 'غير مصرح لك بعرض هذا المنتج');
            }
        }
        
        // العروض النشطة حالياً
        $activeOffers = $product->offers()
            ->where('is_active', true)
            ->where('start_date', '<=', now())
            ->where('end_date', '>=', now())
            ->get();
        
        // إحصائيات المبيعات
        $stats = [
            'total_orders' => $product->orderDetails()->count('order_id'),
            'total_quantity_sold' => $product->orderDetails()->sum('quantity'),
            'total_revenue' => $product->orderDetails()->sum('subtotal'),
        ];
        
        return view('admin.products.show', compact('product', 'activeOffers', 'stats'));
    }

    /**
     * عرض نموذج تعديل المنتج
     */
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        
        // التحقق من صلاحية المنطقة
        $me = auth()->user();
        if ($me && method_exists($me, 'isSupport') && $me->isSupport()) {
            if ($product->store->area_id !== $me->area_id) {
                abort(403, 'غير مصرح لك بتعديل هذا المنتج');
            }
        }
        
        $storesQuery = Store::where('is_approved', true)->orderBy('store_name');
        if ($me && method_exists($me, 'isSupport') && $me->isSupport()) {
            $storesQuery->where('area_id', $me->area_id);
        }
        $stores = $storesQuery->get();
        
        return view('admin.products.edit', compact('product', 'stores'));
    }

    /**
     * تحديث بيانات المنتج
     */
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'store_id' => 'required|exists:stores,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'quantity' => 'nullable|integer|min:0',
            'low_stock_threshold' => 'nullable|integer|min:0',
            'unit_type' => 'nullable|string|max:50',
            'pieces_per_unit' => 'nullable|integer|min:1',
            'allow_partial_unit' => 'boolean',
            'min_order_quantity' => 'nullable|numeric|min:0',
            'is_available' => 'boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $allowed = [
            'store_id','name','description','price','quantity','low_stock_threshold',
            'unit_type','pieces_per_unit','allow_partial_unit','min_order_quantity','is_available'
        ];

        $data = $request->only($allowed);
        if ($request->has('quantity')) $data['quantity'] = (int)$request->input('quantity');
        if ($request->has('pieces_per_unit')) $data['pieces_per_unit'] = (int)$request->input('pieces_per_unit', 1);
        $data['allow_partial_unit'] = $request->has('allow_partial_unit');
        $data['is_available'] = $request->has('is_available');

        $product->update($data);

        ActivityLog::log(auth()->user(), 'product_updated', "تم تحديث المنتج #{$product->id} - {$product->name}", 'product', $product->id);

        return redirect()->route('admin.products.show', $product->id)
            ->with('success', 'تم تحديث المنتج بنجاح');
    }

    /**
     * حذف المنتج
     */
    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        
        // التحقق من عدم وجود طلبات مرتبطة
        if ($product->orderDetails()->count() > 0) {
            return redirect()->back()
                ->with('error', 'لا يمكن حذف المنتج لأنه مرتبط بطلبات سابقة');
        }
        
        $productName = $product->name;
        $product->delete();

        ActivityLog::log(auth()->user(), 'product_deleted', "تم حذف المنتج #{$product->id} - {$productName}", 'product', $product->id);

        return redirect()->route('admin.products.index')
            ->with('success', 'تم حذف المنتج بنجاح');
    }

    /**
     * تبديل حالة توفر المنتج
     */
    public function toggleAvailability($id)
    {
        $product = Product::findOrFail($id);
        $product->is_available = !$product->is_available;
        $product->save();

        $status = $product->is_available ? 'متوفر' : 'غير متوفر';
        
        ActivityLog::log(auth()->user(), 'product_toggled', "تم تغيير حالة المنتج #{$product->id} إلى {$status}", 'product', $product->id);
        
        return redirect()->back()
            ->with('success', "تم تغيير حالة المنتج إلى {$status}");
    }

    /**
     * عرض العروض الخاصة بالمنتج
     */
    public function offers($id)
    {
        $product = Product::findOrFail($id);
        $offers = $product->offers()->orderBy('start_date', 'desc')->paginate(15);
        
        return view('admin.products.offers', compact('product', 'offers'));
    }

    /**
     * إضافة عرض للمنتج
     */
    public function addOffer(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'discount_type' => 'required|in:نسبة_مئوية,مبلغ_ثابت',
            'discount_value' => 'required|numeric|min:0',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'is_active' => 'boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $data = $request->all();
        $data['product_id'] = $product->id;
        $data['is_active'] = $request->has('is_active');

        $offer = Offer::create($data);

        ActivityLog::log(auth()->user(), 'offer_created', "تم إضافة عرض للمنتج #{$product->id} - {$product->name}", 'offer', $offer->id);

        return redirect()->route('admin.products.offers', $product->id)
            ->with('success', 'تم إضافة العرض بنجاح');
    }

    /**
     * تحديث عرض
     */
    public function updateOffer(Request $request, $offerId)
    {
        $offer = Offer::findOrFail($offerId);

        $validator = Validator::make($request->all(), [
            'discount_type' => 'required|in:نسبة_مئوية,مبلغ_ثابت',
            'discount_value' => 'required|numeric|min:0',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'is_active' => 'boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $data = $request->all();
        $data['is_active'] = $request->has('is_active');

        $offer->update($data);

        ActivityLog::log(auth()->user(), 'offer_updated', "تم تحديث العرض #{$offer->id}", 'offer', $offer->id);

        return redirect()->route('admin.products.offers', $offer->product_id)
            ->with('success', 'تم تحديث العرض بنجاح');
    }

    /**
     * حذف عرض
     */
    public function deleteOffer($offerId)
    {
        $offer = Offer::findOrFail($offerId);
        $productId = $offer->product_id;
        
        $offer->delete();

        ActivityLog::log(auth()->user(), 'offer_deleted', "تم حذف العرض #{$offerId}", 'offer', $offerId);

        return redirect()->route('admin.products.offers', $productId)
            ->with('success', 'تم حذف العرض بنجاح');
    }

    /**
     * تحديث كمية المخزون (API)
     */
    public function updateStock(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        
        $validator = Validator::make($request->all(), [
            'quantity' => 'required|integer|min:0',
            'operation' => 'required|in:set,add,subtract'
        ]);
        
        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }
        
        $oldQuantity = $product->quantity;
        
        switch ($request->operation) {
            case 'add':
                $product->quantity += $request->quantity;
                break;
            case 'subtract':
                $product->quantity = max(0, $product->quantity - $request->quantity);
                break;
            default:
                $product->quantity = $request->quantity;
                break;
        }
        
        // تحديث حالة التوفر تلقائياً إذا نفذ المخزون
        if ($product->quantity <= 0 && $product->is_available) {
            $product->is_available = false;
        } elseif ($product->quantity > 0 && !$product->is_available) {
            $product->is_available = true;
        }
        
        $product->save();
        
        ActivityLog::log(auth()->user(), 'stock_updated', "تحديث مخزون المنتج #{$product->id} من {$oldQuantity} إلى {$product->quantity}", 'product', $product->id);
        
        return response()->json([
            'success' => true,
            'new_quantity' => $product->quantity,
            'is_available' => $product->is_available,
            'message' => 'تم تحديث المخزون بنجاح'
        ]);
    }

    /**
     * الحصول على المنتجات منخفضة المخزون (API)
     */
    public function getLowStockProducts(Request $request)
    {
        $me = auth()->user();
        $query = Product::whereColumn('quantity', '<=', 'low_stock_threshold')
                        ->where('quantity', '>', 0)
                        ->with('store');
        
        if ($me && method_exists($me, 'isSupport') && $me->isSupport()) {
            $query->whereHas('store', fn($q) => $q->where('area_id', $me->area_id));
        }
        
        $products = $query->limit($request->get('limit', 10))->get();
        
        return response()->json($products);
    }
}