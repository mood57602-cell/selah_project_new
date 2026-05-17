<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Delivery;
use App\Models\Order;
use App\Models\User;
use App\Models\Notification;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class DeliveryController extends Controller
{
    /**
     * عرض قائمة التوصيلات مع الفلاتر والإحصائيات
     */
    public function index(Request $request)
    {
        $query = Delivery::with(['order', 'order.grocery', 'deliveryMan']);
        $me = Auth::user();
        
        // فلتر المنطقة لموظف الدعم
        if ($me && $me->isSupport()) {
            $query->whereHas('order.grocery', function($q) use ($me) {
                $q->where('area_id', $me->area_id);
            });
        }
        
        // تطبيق الفلاتر
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }
        
        if ($request->has('delivery_man_id') && $request->delivery_man_id != '') {
            $query->where('assigned_to', $request->delivery_man_id);
        }
        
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
                $q->whereHas('order', function($orderQuery) use ($search) {
                    $orderQuery->where('id', 'like', "%{$search}%");
                })->orWhereHas('deliveryMan', function($userQuery) use ($search) {
                    $userQuery->where(DB::raw("CONCAT(first_name, ' ', father_name, ' ', grandfather_name, ' ', last_name)"), 'like', "%{$search}%");
                });
            });
        }
        
        $query->latest();
        $deliveries = $query->paginate($request->get('per_page', 15));
        
        // الإحصائيات
        $statsQuery = Delivery::query();
        if ($me && $me->isSupport()) {
            $statsQuery->whereHas('order.grocery', fn($q) => $q->where('area_id', $me->area_id));
        }
        
        $stats = [
            'total' => (clone $statsQuery)->count(),
            'pending' => (clone $statsQuery)->where('status', 'بانتظار')->count(),
            'picked_up' => (clone $statsQuery)->where('status', 'تم_الاستلام')->count(),
            'on_way' => (clone $statsQuery)->where('status', 'في_الطريق')->count(),
            'delivered' => (clone $statsQuery)->where('status', 'تم_التسليم')->count(),
        ];
        
        $deliveryMen = User::where('role', 'مندوب_توصيل')->where('is_active', true)->get();
        
        return view('admin.deliveries.index', compact('deliveries', 'stats', 'deliveryMen'));
    }

    /**
     * عرض تفاصيل التوصيلة
     */
    public function show($id)
    {
        $delivery = Delivery::with(['order', 'order.grocery', 'order.orderDetails.product', 'order.orderDetails.store', 'deliveryMan'])->findOrFail($id);
        
        return view('admin.deliveries.show', compact('delivery'));
    }

    /**
     * تحديث حالة التوصيل
     */
    public function updateStatus(Request $request, $id)
    {
        $delivery = Delivery::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'status' => 'required|in:بانتظار,تم_الاستلام,في_الطريق,تم_التسليم',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $oldStatus = $delivery->status;
        $delivery->status = $request->status;
        
        if ($request->status == 'تم_الاستلام' && !$delivery->picked_up_at) {
            $delivery->picked_up_at = now();
        } elseif ($request->status == 'تم_التسليم' && !$delivery->delivered_at) {
            $delivery->delivered_at = now();
            
            if ($delivery->order) {
                $delivery->order->status = 'مكتمل';
                $delivery->order->save();
            }
        }
        
        $delivery->save();

        // تسجيل النشاط
        ActivityLog::log(auth()->user(), 'delivery_status_updated', "تحديث حالة التوصيل #{$delivery->id} من {$oldStatus} إلى {$request->status}", 'delivery', $delivery->id);

        // إرسال إشعار للعميل
        if ($delivery->order && $delivery->order->grocery && $delivery->order->grocery->owner) {
            $this->sendDeliveryStatusNotification($delivery, $oldStatus);
        }

        return redirect()->back()->with('success', 'تم تحديث حالة التوصيل بنجاح');
    }

    /**
     * تعيين مندوب توصيل
     */
    public function assignMan(Request $request, $id)
    {
        $delivery = Delivery::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'delivery_man_id' => 'required|exists:users,id',
            'delivery_man_phone' => 'required|string|max:20',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $delivery->assigned_to = $request->delivery_man_id;
        $delivery->delivery_man_phone = $request->delivery_man_phone;
        $delivery->save();

        ActivityLog::log(auth()->user(), 'delivery_man_assigned', "تعيين مندوب توصيل #{$request->delivery_man_id} للتوصيلة #{$delivery->id}", 'delivery', $delivery->id);

        $this->sendAssignmentNotification($delivery);

        return redirect()->back()->with('success', 'تم تعيين مندوب التوصيل بنجاح');
    }

    /**
     * تتبع التوصيل على الخريطة
     */
    public function trackDelivery($id)
    {
        $delivery = Delivery::with(['order', 'order.grocery', 'deliveryMan'])->findOrFail($id);
        
        return view('admin.deliveries.track', compact('delivery'));
    }

    /**
     * عرض سجل التوصيلات المكتملة
     */
    public function deliveryHistory(Request $request)
    {
        $query = Delivery::with(['order', 'order.grocery', 'deliveryMan'])
                        ->where('status', 'تم_التسليم');
        
        $me = Auth::user();
        if ($me && $me->isSupport()) {
            $query->whereHas('order.grocery', fn($q) => $q->where('area_id', $me->area_id));
        }
        
        if ($request->has('date_from') && $request->date_from != '') {
            $query->whereDate('delivered_at', '>=', $request->date_from);
        }
        
        if ($request->has('date_to') && $request->date_to != '') {
            $query->whereDate('delivered_at', '<=', $request->date_to);
        }
        
        if ($request->has('delivery_man_id') && $request->delivery_man_id != '') {
            $query->where('assigned_to', $request->delivery_man_id);
        }
        
        $deliveries = $query->latest('delivered_at')->paginate(15);
        
        $deliveryMen = User::where('role', 'مندوب_توصيل')->where('is_active', true)->get();
        
        return view('admin.deliveries.history', compact('deliveries', 'deliveryMen'));
    }

    /**
     * تقرير أداء مندوبي التوصيل
     */
    public function performanceReport(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'date_from' => 'required|date',
            'date_to' => 'required|date|after_or_equal:date_from',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $query = User::where('role', 'مندوب_توصيل');
        $me = Auth::user();
        
        if ($me && $me->isSupport()) {
            $query->where('area_id', $me->area_id);
        }
        
        $deliveryMen = $query->get();
        
        $report = $deliveryMen->map(function($user) use ($request) {
            $deliveries = $user->deliveries()
                ->whereBetween('delivered_at', [$request->date_from, $request->date_to])
                ->where('status', 'تم_التسليم')
                ->get();
            
            // حساب متوسط وقت التوصيل
            $totalMinutes = 0;
            $completedCount = 0;
            foreach ($deliveries as $delivery) {
                if ($delivery->picked_up_at && $delivery->delivered_at) {
                    $totalMinutes += $delivery->picked_up_at->diffInMinutes($delivery->delivered_at);
                    $completedCount++;
                }
            }
            
            return [
                'id' => $user->id,
                'name' => $user->full_name,
                'phone' => $user->phone,
                'total_deliveries' => $deliveries->count(),
                'completed_deliveries' => $completedCount,
                'avg_time' => $completedCount > 0 ? round($totalMinutes / $completedCount) : 0,
            ];
        })->sortByDesc('total_deliveries')->values();
        
        $stats = [
            'total_men' => $deliveryMen->count(),
            'total_deliveries' => $report->sum('total_deliveries'),
            'avg_delivery_time' => $report->avg('avg_time'),
        ];
        
        return view('admin.deliveries.performance', compact('report', 'stats', 'request'));
    }

    /**
     * إرسال إشعار تغيير حالة التوصيل للعميل
     */
    private function sendDeliveryStatusNotification($delivery, $oldStatus)
    {
        $user = $delivery->order->grocery->owner;
        
        $statusMessages = [
            'تم_الاستلام' => 'تم استلام طلبك من مندوب التوصيل',
            'في_الطريق' => 'طلبك في الطريق إليك',
            'تم_التسليم' => 'تم تسليم طلبك بنجاح',
        ];
        
        $statusTitles = [
            'تم_الاستلام' => 'تم استلام الطلب',
            'في_الطريق' => 'الطلب في الطريق',
            'تم_التسليم' => 'تم تسليم الطلب',
        ];
        
        if (isset($statusMessages[$delivery->status])) {
            Notification::create([
                'user_id' => $user->id,
                'title' => $statusTitles[$delivery->status] . ' للطلب #' . $delivery->order->id,
                'body' => $statusMessages[$delivery->status],
                'data' => [
                    'order_id' => $delivery->order->id,
                    'delivery_id' => $delivery->id,
                    'old_status' => $oldStatus,
                    'new_status' => $delivery->status,
                    'type' => 'delivery_status'
                ],
                'is_read' => false,
            ]);
        }
    }

    /**
     * إرسال إشعار تعيين مندوب توصيل
     */
    private function sendAssignmentNotification($delivery)
    {
        if (!$delivery->deliveryMan) {
            return;
        }
        
        Notification::create([
            'user_id' => $delivery->deliveryMan->id,
            'title' => 'طلب توصيل جديد #' . $delivery->order->id,
            'body' => 'تم تعيينك لتوصيل الطلب رقم ' . $delivery->order->id,
            'data' => [
                'order_id' => $delivery->order->id,
                'delivery_id' => $delivery->id,
                'customer_address' => $delivery->order->delivery_address,
                'type' => 'new_delivery'
            ],
            'is_read' => false,
        ]);
    }

    /**
     * الحصول على إحصائيات التوصيل (API)
     */
    public function getStatsJson()
    {
        $me = Auth::user();
        $query = Delivery::query();
        
        if ($me && $me->isSupport()) {
            $query->whereHas('order.grocery', fn($q) => $q->where('area_id', $me->area_id));
        }
        
        $stats = [
            'pending' => (clone $query)->where('status', 'بانتظار')->count(),
            'picked_up' => (clone $query)->where('status', 'تم_الاستلام')->count(),
            'on_way' => (clone $query)->where('status', 'في_الطريق')->count(),
            'delivered' => (clone $query)->where('status', 'تم_التسليم')->count(),
            'total' => (clone $query)->count(),
        ];
        
        return response()->json($stats);
    }

    /**
     * الحصول على بيانات تتبع التوصيل (API)
     */
    public function getTrackingData($id)
    {
        $delivery = Delivery::with(['order.grocery', 'deliveryMan'])->findOrFail($id);
        
        $data = [
            'delivery_id' => $delivery->id,
            'order_id' => $delivery->order_id,
            'status' => $delivery->status,
            'customer_location' => [
                'lat' => $delivery->order->grocery->latitude ?? null,
                'lng' => $delivery->order->grocery->longitude ?? null,
                'address' => $delivery->order->delivery_address,
            ],
            'delivery_man' => $delivery->deliveryMan ? [
                'name' => $delivery->deliveryMan->full_name,
                'phone' => $delivery->deliveryMan->phone,
                'location' => [
                    'lat' => $delivery->deliveryMan->current_latitude ?? null,
                    'lng' => $delivery->deliveryMan->current_longitude ?? null,
                ]
            ] : null,
            'timeline' => [
                'created_at' => $delivery->created_at,
                'picked_up_at' => $delivery->picked_up_at,
                'delivered_at' => $delivery->delivered_at,
            ]
        ];
        
        return response()->json($data);
    }
}