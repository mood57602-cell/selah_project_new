<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Store;
use App\Models\User;
use App\Models\Product;
use App\Models\Delivery;
use App\Models\Invoice;
use App\Models\DeliveryFeeRule;
use App\Models\Notification;
use App\Models\ActivityLog;
use App\Models\SystemSetting;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Carbon\Carbon;

class OrdersController extends Controller
{ 
    
    public function index(Request $request)
    {
        $query = Order::with(['grocery', 'orderDetails', 'paymentMethod', 'delivery']);
        $me = Auth::user();
        if ($me && $me->isSupport()) {
            $query->whereHas('grocery', function($q) use ($me) {
                $q->where('area_id', $me->area_id);
            });
        }
        
        // تصفية حسب الحالة
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }
        
        // تصفية حسب طريقة الدفع
        if ($request->has('payment_method_id') && $request->payment_method_id != '') {
            $query->where('payment_method_id', $request->payment_method_id);
        }
        
        // تصفية حسب حالة الدفع
        if ($request->has('payment_status') && $request->payment_status != '') {
            $query->where('payment_status', $request->payment_status);
        }
        
        // تصفية حسب تدفق الموافقة
        if ($request->has('approval_flow') && $request->approval_flow != '') {
            $query->where('approval_flow', $request->approval_flow);
        }
        
        // تصفية حسب المحل (البقالة)
        if ($request->has('store_id') && $request->store_id != '') {
            $query->where('store_id', $request->store_id);
        }
        
        // تصفية حسب فريق الدعم
        if ($request->has('support_team_id') && $request->support_team_id != '') {
            $query->where('support_team_id', $request->support_team_id);
        }
        
        // تصفية حسب التاريخ
        if ($request->has('date_from') && $request->date_from != '') {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        
        if ($request->has('date_to') && $request->date_to != '') {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        
        // البحث
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('id', 'like', "%{$search}%")
                  ->orWhere('delivery_address', 'like', "%{$search}%")
                  ->orWhereHas('grocery', function($storeQuery) use ($search) {
                      $storeQuery->where('store_name', 'like', "%{$search}%");
                  });
            });
        }
        
        // الترتيب
        $query->latest();
        
        $orders = $query->paginate(15);
        
        $me = Auth::user();
        $statsQuery = Order::query();
        if ($me && $me->isSupport()) {
            $statsQuery->whereHas('grocery', fn($q) => $q->where('area_id', $me->area_id));
        }

        $totalOrders = (clone $statsQuery)->count();
        $totalAmount = (clone $statsQuery)->sum('total_amount');
        $cancelledCount = (clone $statsQuery)->where('status', 'ملغي')->count();
        $rejectedCount = (clone $statsQuery)->where('status', 'مرفوض')->count();

        $stats = [
            'total' => $totalOrders,
            'pending' => (clone $statsQuery)->where('status', 'قيد_الانتظار')->count(),
            'processing' => (clone $statsQuery)->where('status', 'قيد_المعالجة')->count(),
            'completed' => (clone $statsQuery)->where('status', 'مكتمل')->count(),
            'cancelled' => $cancelledCount,
            'rejected' => $rejectedCount,
            'total_amount' => $totalAmount,
            'total_delivery_fee' => (clone $statsQuery)->sum('delivery_fee'),
            // متوسط قيمة الطلب (تفادي القسمة على صفر)
            'avg_order_value' => $totalOrders > 0 ? ($totalAmount / $totalOrders) : 0,
            // نسبة الرفض/الإلغاء
            'rejection_rate' => $totalOrders > 0 ? round((($cancelledCount + $rejectedCount) / $totalOrders) * 100, 2) : 0,
        ];
        
        $stores = Store::where('store_type', 'بقالة')->where('is_approved', true)->get();
        $paymentMethods = \App\Models\PaymentMethod::all();
        
        return view('admin.orders.index', compact('orders', 'stats', 'stores', 'paymentMethods'));
    }

    
    public function export(Request $request)
    {
        $format = $request->get('format', 'excel');

        if ($format === 'pdf') {
            $report = new \App\Http\Controllers\ReportController();
            return $report->exportPDF('orders', $request);
        }

        $report = new \App\Http\Controllers\ReportController();
        return $report->exportExcel('orders', $request);
    }

    
    public function create(Request $request)
    {
        $me = Auth::user();

        $storesQuery = Store::where('store_type', 'بقالة')->where('is_approved', true);
        if ($me && $me->isSupport()) {
            $storesQuery->where('area_id', $me->area_id);
        }
        $stores = $storesQuery->orderBy('store_name')->get();

        $productsQuery = Product::with('store')->where('is_available', true)->orderBy('name');
        if ($me && $me->isSupport()) {
            $productsQuery->whereHas('store', fn($q) => $q->where('area_id', $me->area_id));
        }
        $products = $productsQuery->get();

        $paymentMethods = \App\Models\PaymentMethod::all();

        return view('admin.orders.create', compact('stores', 'products', 'paymentMethods'));
    }

    public function store(Request $request)
    {
        $me = Auth::user();

        $validator = Validator::make($request->all(), [
            'store_id' => 'required|exists:stores,id',
            'delivery_address' => 'required|string|max:1000',
            'payment_method_id' => 'nullable|exists:payment_methods,id',
            'product_id' => 'required|array|min:1',
            'product_id.*' => 'required|exists:products,id',
            'quantity' => 'required|array',
            'quantity.*' => 'required|numeric|min:0.01',
            'notes' => 'nullable|string|max:2000',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $store = Store::findOrFail($request->store_id);

        if ($me && $me->isSupport()) {
            if ($store->area_id !== $me->area_id) {
                abort(403, 'غير مصرح بإنشاء طلب في هذه المنطقة');
            }
        }

        DB::beginTransaction();
        try {
            $order = Order::create([
                'store_id' => $store->id,
                'total_amount' => 0,
                'delivery_fee' => 0,
                'status' => 'قيد_الانتظار',
                'payment_method_id' => $request->payment_method_id,
                'payment_status' => $request->payment_method_id ? 'بانتظار_الدفع' : 'مدفوع',
                'approval_flow' => 'support',
                'merchant_approval_status' => null,
                'customer_visible' => false,
                'delivery_address' => $request->delivery_address,
                'notes' => $request->notes,
            ]);

            $total = 0;
            foreach ($request->product_id as $idx => $pid) {
                $product = Product::findOrFail($pid);
                $qty = (float) $request->quantity[$idx];
                $price = $product->price;
                $subtotal = $price * $qty;

                OrderDetail::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'store_id' => $product->store_id,
                    'quantity' => $qty,
                    'price_at_time' => $price,
                    'subtotal' => $subtotal,
                ]);

                $total += $subtotal;
            }

            $order->total_amount = $total;

            $team = \App\Models\SupportTeam::where('area_id', $store->area_id)->with('user')->first();
            if ($team) {
                $order->support_team_id = $team->id;
            }

            $maxDistance = $this->calculateMaxDistance($order);
            $rule = $this->findDeliveryFeeRule($order, $maxDistance);
            if ($rule) {
                $deliveryFee = $rule->calculateFee($maxDistance);
                
                // التحقق من التوصيل المجاني
                $freeThreshold = SystemSetting::getValue('delivery_free_threshold', 50.00);
                if ($total >= $freeThreshold) {
                    $order->delivery_fee = 0; // توصيل مجاني
                } else {
                    $order->delivery_fee = $deliveryFee;
                }
            }

            $order->save();

            $order->setApprovalFlow();

            DB::commit();

            return redirect()->route('admin.orders.show', $order->id)->with('success', 'تم إنشاء الطلب بنجاح');

            // إرسال إشعار لموظفي الدعم في نفس المنطقة
            $supportTeams = SupportTeam::where('area_id', $store->area_id)->with('user')->get();
            foreach ($supportTeams as $team) {
                if ($team->user && SystemSetting::getValue('notify_new_order', true)) {
                    $this->sendNotification(
                        $team->user->id,
                        'طلب جديد #' . $order->id,
                        'تم إنشاء طلب جديد بقيمة ' . number_format($order->total_amount + $order->delivery_fee, 2) . ' ريال',
                        ['order_id' => $order->id, 'type' => 'new_order']
                    );
                }
            }

            // إرسال إشعار للمدير (إذا كان المدير مختلفاً)
            $admins = User::where('role', 'مدير')->where('is_active', true)->get();
            foreach ($admins as $admin) {
                $this->sendNotification(
                    $admin->id,
                    'طلب جديد #' . $order->id,
                    'تم إنشاء طلب جديد في منطقة ' . ($store->area->name ?? 'غير محددة'),
                    ['order_id' => $order->id, 'type' => 'new_order']
                );
            }

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'حدث خطأ أثناء إنشاء الطلب: ' . $e->getMessage())->withInput();
        }
    }

    

    
    public function show($id)
    {
        $order = Order::with([
            'grocery', 
            'grocery.owner',
            'paymentMethod', 
            'supportTeam',
            'supportApprover',
            'merchantApprover',
            'orderDetails.product',
            'orderDetails.store',
            'delivery',
            'delivery.deliveryMan',
            'invoices'
        ])->findOrFail($id);
        $this->ensureSupportCanManageOrder($order);
        
        $merchantProducts = $order->orderDetails->groupBy('store_id');
        
        //  حساب المسافة بين مواقع المحلات وموقع العميل
        $distance = $this->calculateMaxDistance($order);
        
        $deliveryFeeRules = DeliveryFeeRule::with(['fromArea', 'toArea'])->get();
        
        return view('admin.orders.show', compact('order', 'merchantProducts', 'distance', 'deliveryFeeRules'));
    }

    
    public function updateStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        $this->ensureSupportCanManageOrder($order);

        $validator = Validator::make($request->all(), [
            'status' => 'required|in:قيد_الانتظار,قيد_المعالجة,مكتمل,ملغي,مرفوض',
            'cancellation_reason' => 'required_if:status,ملغي,مرفوض|string|max:500',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $oldStatus = $order->status;
        $order->status = $request->status;
        
        if (in_array($request->status, ['ملغي', 'مرفوض'])) {
            $order->customer_visible = false;
        }
        
        $order->save();

        // إرسال إشعار للعميل
        if ($order->grocery && $order->grocery->owner) {
            $this->sendOrderStatusNotification($order, $oldStatus);
        }

        return redirect()->back()
            ->with('success', 'تم تحديث حالة الطلب بنجاح');
    }

    
    public function assignToSupportTeam(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        $this->ensureSupportCanManageOrder($order);

        $validator = Validator::make($request->all(), [
            'support_team_id' => 'required|exists:support_teams,id',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $order->support_team_id = $request->support_team_id;
        $order->save();

        try {
            ActivityLog::log(auth()->user(), 'order_assigned_to_support', "تم تعيين الطلب #{$order->id} إلى فريق الدعم #{$request->support_team_id}", 'order', $order->id, ['support_team_id' => $request->support_team_id]);
        } catch (\Exception $e) {
        }

        return redirect()->back()
            ->with('success', 'تم تعيين الطلب لفريق الدعم بنجاح');
    }


    public function approveBySupportAction($id)
    {
        $order = Order::findOrFail($id);
        $this->ensureSupportCanManageOrder($order);

        $order->approveBySupport(auth()->id());

        try {
            ActivityLog::log(auth()->user(), 'order_approved_by_support_manual', "تمت الموافقة يدوياً على الطلب #{$order->id}", 'order', $order->id, []);
        } catch (\Exception $e) {
            
        }

        return redirect()->back()->with('success', 'تمت الموافقة على الطلب');
    }

    
     // تفكيك الطلب إلى طلبات منفصلة حسب كل تاجر
     
    public function splitOrder(Request $request, $id)
    {
        $order = Order::with('orderDetails.product')->findOrFail($id);
        $this->ensureSupportCanManageOrder($order);
        
        if ($order->approval_flow != 'support' || $order->status != 'قيد_الانتظار') {
            return redirect()->back()
                ->with('error', 'لا يمكن تفكيك هذا الطلب');
        }
        
        $productsByStore = $order->orderDetails->groupBy('product.store_id');
        
        DB::beginTransaction();
        
        try {
            foreach ($productsByStore as $storeId => $items) {
                $store = Store::find($storeId);
                
                if (!$store) continue;
                
                // حساب إجمالي الطلب لهذا المحل
                $totalAmount = $items->sum('subtotal');
                
                // إنشاء طلب جديد للمحل 
                $merchantOrder = Order::create([
                    'store_id' => $storeId,
                    'total_amount' => $totalAmount,
                    'delivery_fee' => 0, // سيتم تحديدها فيما بغد
                    'status' => 'قيد_الانتظار',
                    'payment_method_id' => $order->payment_method_id,
                    'payment_status' => $order->payment_status,
                    'approval_flow' => 'merchant',
                    'merchant_approval_status' => 'بانتظار',
                    'customer_visible' => false,
                    'delivery_address' => $order->delivery_address,
                    'notes' => $order->notes . ' (طلب مجزأ من الطلب الأصلي #' . $order->id . ')',
                ]);
                
                foreach ($items as $item) {
                    OrderDetail::create([
                        'order_id' => $merchantOrder->id,
                        'product_id' => $item->product_id,
                        'store_id' => $storeId,
                        'quantity' => $item->quantity,
                        'price_at_time' => $item->price_at_time,
                        'subtotal' => $item->subtotal,
                    ]);
                }

                if ($request->has('merchant_fees') && is_array($request->merchant_fees)) {
                    $fees = $request->merchant_fees;
                    if (array_key_exists($storeId, $fees)) {
                        $merchantOrder->delivery_fee = (float) $fees[$storeId];
                        $merchantOrder->save();
                    }
                }

                // إرسال إشعار للتاجر
                $this->sendNewOrderNotificationToMerchant($merchantOrder);
            }
            
            $order->status = 'قيد_المعالجة';
            $order->customer_visible = false;
            $order->save();
            
            DB::commit();
            
            return redirect()->route('admin.orders.show', $order->id)
                ->with('success', 'تم تفكيك الطلب وإرساله للتجار بنجاح');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'حدث خطأ أثناء تفكيك الطلب: ' . $e->getMessage());
        }
    }

    
    public function calculateDeliveryFee(Request $request, $id)
    {
        $order = Order::with(['grocery', 'orderDetails.store'])->findOrFail($id);
        
        $maxDistance = $this->calculateMaxDistance($order);
        
        $rule = $this->findDeliveryFeeRule($order, $maxDistance);
        
        if (!$rule) {
            return response()->json([
                'success' => false,
                'message' => 'لا توجد قاعدة رسوم توصيل متاحة لهذه المنطقة'
            ]);
        }
        
        $fee = $rule->calculateFee($maxDistance);
        
        // التحقق من التوصيل المجاني
        $freeThreshold = SystemSetting::getValue('delivery_free_threshold', 50.00);
        $totalAmount = $order->total_amount;
        if ($totalAmount >= $freeThreshold) {
            $fee = 0; 
        }
        
        return response()->json([
            'success' => true,
            'distance' => round($maxDistance, 2),
            'fee' => round($fee, 2),
            'rule' => $rule instanceof DeliveryFeeRule ? $rule : null,
            'free_delivery' => $totalAmount >= $freeThreshold
        ]);
    }

    
    public function setDeliveryFee(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        $this->ensureSupportCanManageOrder($order);

        $validator = Validator::make($request->all(), [
            'delivery_fee' => 'required|numeric|min:0',
            'distance' => 'nullable|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $order->delivery_fee = $request->delivery_fee;
        
        if ($request->has('merchant_orders') && is_array($request->merchant_orders)) {
            foreach ($request->merchant_orders as $merchantOrderId => $fee) {
                $merchantOrder = Order::find($merchantOrderId);
                if ($merchantOrder) {
                    $merchantOrder->delivery_fee = $fee;
                    $merchantOrder->save();
                }
            }
        }
        
        $order->save();

        return redirect()->back()
            ->with('success', 'تم تحديد رسوم التوصيل بنجاح');
    }

    
    public function sendToMerchants($id)
    {
        $order = Order::findOrFail($id);
        $this->ensureSupportCanManageOrder($order);
        
        $merchantOrders = Order::where('notes', 'like', "%#{$order->id}%")
                               ->where('approval_flow', 'merchant')
                               ->get();
        
        foreach ($merchantOrders as $merchantOrder) {
            $merchantOrder->customer_visible = true;
            $merchantOrder->save();
            
            $this->sendNewOrderNotificationToMerchant($merchantOrder);
        }
        
        $order->customer_visible = true;
        $order->save();

        return redirect()->back()
            ->with('success', 'تم إرسال الطلبات للتجار بنجاح');
    }

    
    public function assignDeliveryMan(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        $this->ensureSupportCanManageOrder($order);

        $validator = Validator::make($request->all(), [
            'delivery_man_id' => 'nullable|exists:users,id',
            'delivery_man_name' => 'nullable|string|max:255',
            'delivery_man_phone' => 'required|string|max:20',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $assignedTo = $request->delivery_man_id ?: null;

        $data = [
            'assigned_to' => $assignedTo,
            'delivery_man_phone' => $request->delivery_man_phone,
            'status' => 'بانتظار',
        ];

        if (Schema::hasColumn('deliveries', 'delivery_man_name') && $request->delivery_man_name) {
            $data['delivery_man_name'] = $request->delivery_man_name;
        }

        $delivery = Delivery::updateOrCreate(
            ['order_id' => $order->id],
            $data
        );

        return redirect()->back()
            ->with('success', 'تم تعيين مندوب التوصيل بنجاح');
    }

    
    public function cancelOrder(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        $this->ensureSupportCanManageOrder($order);

        $validator = Validator::make($request->all(), [
            'cancellation_reason' => 'required|string|max:500',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $order->status = 'ملغي';
        $order->customer_visible = false;
        $order->save();

        $merchantOrders = Order::where('notes', 'like', "%#{$order->id}%")
                               ->where('approval_flow', 'merchant')
                               ->get();
        
        foreach ($merchantOrders as $merchantOrder) {
            $merchantOrder->status = 'ملغي';
            $merchantOrder->customer_visible = false;
            $merchantOrder->save();
        }

        return redirect()->back()
            ->with('success', 'تم إلغاء الطلب بنجاح');
    }

    
    public function orderTimeline($id)
    {
        $order = Order::findOrFail($id);
        $this->ensureSupportCanManageOrder($order);
        
        $timeline = [];
        
        // إنشاء الطلب
        $timeline[] = [
            'event' => 'تم إنشاء الطلب',
            'date' => $order->created_at,
            'icon' => 'fa-plus-circle',
            'color' => 'info'
        ];
        
        // تفكيك الطلب (إن وجد)
        if ($order->support_approved_at) {
            $timeline[] = [
                'event' => 'تمت مراجعة الطلب من فريق الدعم',
                'date' => $order->support_approved_at,
                'icon' => 'fa-check-circle',
                'color' => 'success'
            ];
        }
        
        // موافقة التاجر للطلبات الآجلة
        if ($order->merchant_approved_at) {
            $timeline[] = [
                'event' => 'تمت موافقة التاجر على الطلب',
                'date' => $order->merchant_approved_at,
                'icon' => 'fa-check',
                'color' => 'primary'
            ];
        }
        
        // التوصيل
        if ($order->delivery) {
            if ($order->delivery->picked_up_at) {
                $timeline[] = [
                    'event' => 'تم استلام الطلب من مندوب التوصيل',
                    'date' => $order->delivery->picked_up_at,
                    'icon' => 'fa-box-open',
                    'color' => 'warning'
                ];
            }
            
            if ($order->delivery->delivered_at) {
                $timeline[] = [
                    'event' => 'تم تسليم الطلب للعميل',
                    'date' => $order->delivery->delivered_at,
                    'icon' => 'fa-check-circle',
                    'color' => 'success'
                ];
            }
        }
        
        return view('admin.orders.timeline', compact('order', 'timeline'));
    }

    //  الدوال المساعدة  

    
    private function calculateMaxDistance($order)
    {
        if (!$order->grocery || !$order->grocery->latitude || !$order->grocery->longitude) {
            return 5.0; // قيمة افتراضية للتجربة
        }
        
        $customerLat = $order->grocery->latitude;
        $customerLng = $order->grocery->longitude;
        
        $maxDistance = 0;
        
        foreach ($order->orderDetails as $detail) {
            if ($detail->store && $detail->store->latitude && $detail->store->longitude) {
                $distance = $this->calculateDistance(
                    $customerLat, 
                    $customerLng,
                    $detail->store->latitude,
                    $detail->store->longitude
                );
                
                if ($distance > $maxDistance) {
                    $maxDistance = $distance;
                }
            }
        }
        
        return $maxDistance;
    }

    
    private function calculateDistance($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371; // نصف قطر  بالكيلومتر
        
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        
        $a = sin($dLat/2) * sin($dLat/2) +
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
             sin($dLon/2) * sin($dLon/2);
        
        $c = 2 * asin(sqrt($a));
        
        return $earthRadius * $c;
    }


    private function findDeliveryFeeRule($order, $distance)
    {
        // إذا كان للعميل منطقة محددة
        $customerAreaId = $order->grocery->area_id ?? null;
        
        if (!$customerAreaId) {
            return $this->getDefaultDeliveryFee($distance);
        }
        
        $rule = DeliveryFeeRule::where('to_area_id', $customerAreaId)
                               ->where('min_distance_km', '<=', $distance)
                               ->where('max_distance_km', '>=', $distance)
                               ->first();
        
        if (!$rule) {
            $rule = DeliveryFeeRule::where('min_distance_km', '<=', $distance)
                                   ->where('max_distance_km', '>=', $distance)
                                   ->first();
        }
        
        if (!$rule) {
            return $this->getDefaultDeliveryFee($distance);
        }
        
        return $rule;
    }

    
     
    private function getDefaultDeliveryFee($distance)
    {
        $baseFee = SystemSetting::getValue('delivery_base_fee', 5.00);
        $perKmFee = SystemSetting::getValue('delivery_price_per_km', 1.00);
        
        return (object) [
            'calculateFee' => function($dist) use ($baseFee, $perKmFee) {
                return $baseFee + ($dist * $perKmFee);
            }
        ];
    }

    
    private function sendOrderStatusNotification($order, $oldStatus)
    {
        if (!$order->grocery || !$order->grocery->owner) {
            return;
        }
        
        $user = $order->grocery->owner;
        
        $statusMessages = [
            'قيد_المعالجة' => 'طلبك قيد المعالجة حالياً',
            'مكتمل' => 'تم اكتمال طلبك بنجاح',
            'ملغي' => 'تم إلغاء طلبك',
            'مرفوض' => 'تم رفض طلبك',
        ];
        
        if (isset($statusMessages[$order->status])) {
            Notification::create([
                'user_id' => $user->id,
                'title' => 'تحديث حالة الطلب #' . $order->id,
                'body' => $statusMessages[$order->status],
                'data' => ['order_id' => $order->id, 'old_status' => $oldStatus, 'new_status' => $order->status],
                'is_read' => false,
            ]);
        }
    }

    
    private function sendNewOrderNotificationToMerchant($order)
    {
        if (!$order->grocery || !$order->grocery->owner) {
            return;
        }
        
        $user = $order->grocery->owner;
        
        Notification::create([
            'user_id' => $user->id,
            'title' => 'طلب جديد',
            'body' => 'لديك طلب جديد بقيمة ' . number_format($order->total_amount, 2) . ' ريال',
            'data' => ['order_id' => $order->id],
            'is_read' => false,
        ]);
    }

    protected function ensureSupportCanManageOrder(Order $order)
    {
        $me = Auth::user();
        if ($me && $me->isSupport()) {
            $areaId = $order->grocery->area_id ?? null;
            if ($areaId === null || $me->area_id !== $areaId) {
                abort(403, 'غير مصرح');
            }
        }
    }
}

    