<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Store;
use App\Models\Order;
use App\Models\Product;
use App\Models\Invoice;
use App\Models\Transaction;
use App\Models\UserUploadedDocument;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * عرض لوحة التحكم الرئيسية
     */
    public function index()
    {
        $stats = $this->getStats();
        $recentOrders = $this->getRecentOrders();
        $pendingApprovals = $this->getPendingApprovals();
        $onlineUsers = $this->getOnlineUsersCount();
        $todayOrders = $this->getTodayOrdersStats();

        return view('admin.dashboard.index', compact('stats', 'recentOrders', 'pendingApprovals', 'onlineUsers', 'todayOrders'));
    }

    /**
     * الحصول على الإحصائيات الرئيسية (مع تخزين مؤقت)
     */
    public function getStats()
    {
        $today = Carbon::today();
        $thisMonth = Carbon::now()->startOfMonth();
        $me = Auth::user();

        // استخدام Cache لتحسين الأداء (تحديث كل 5 دقائق)
        $cacheKey = 'dashboard_stats_' . ($me && $me->isSupport() ? $me->area_id : 'admin');
        
        return Cache::remember($cacheKey, 300, function() use ($me, $today, $thisMonth) {
            if ($me && $me->isSupport()) {
                $areaId = $me->area_id;
                return [
                    'total_users' => User::where('area_id', $areaId)->count(),
                    'new_users_today' => User::where('area_id', $areaId)->whereDate('created_at', $today)->count(),
                    'total_stores' => Store::where('area_id', $areaId)->count(),
                    'pending_stores' => Store::where('is_approved', false)->where('area_id', $areaId)->count(),
                    'total_orders' => Order::whereHas('grocery', fn($q) => $q->where('area_id', $areaId))->count(),
                    'orders_today' => Order::whereHas('grocery', fn($q) => $q->where('area_id', $areaId))->whereDate('created_at', $today)->count(),
                    'total_products' => Product::whereHas('store', fn($q) => $q->where('area_id', $areaId))->count(),
                    'total_invoices' => Invoice::whereHas('order.grocery', fn($q) => $q->where('area_id', $areaId))->count(),
                    'pending_invoices' => Invoice::where('invoice_status', 'بانتظار')->whereHas('order.grocery', fn($q) => $q->where('area_id', $areaId))->count(),
                    'revenue_this_month' => Invoice::where('invoice_status', 'مدفوعة')
                                            ->whereMonth('created_at', Carbon::now()->month)
                                            ->whereHas('order.grocery', fn($q) => $q->where('area_id', $areaId))
                                            ->sum('total_amount'),
                ];
            }

            // إحصائيات المدير العام
            return [
                'total_users' => User::count(),
                'new_users_today' => User::whereDate('created_at', $today)->count(),
                'total_stores' => Store::count(),
                'pending_stores' => Store::where('is_approved', false)->count(),
                'total_orders' => Order::count(),
                'orders_today' => Order::whereDate('created_at', $today)->count(),
                'total_products' => Product::count(),
                'total_invoices' => Invoice::count(),
                'pending_invoices' => Invoice::where('invoice_status', 'بانتظار')->count(),
                'revenue_this_month' => Invoice::where('invoice_status', 'مدفوعة')
                                        ->whereMonth('created_at', Carbon::now()->month)
                                        ->sum('total_amount'),
            ];
        });
    }

    /**
     * الحصول على إشعارات المستخدم حسب صلاحياته ومنطقته
     */
    public function getNotifications(Request $request)
    {
        $user = Auth::user();
        $query = Notification::where('user_id', $user->id);
        
        // فلترة حسب المقروءية
        if ($request->has('unread_only') && $request->unread_only) {
            $query->where('is_read', false);
        }
        
        // فلترة حسب النوع
        if ($request->has('type') && $request->type) {
            $query->whereJsonContains('data->type', $request->type);
        }
        
        $notifications = $query->latest()->paginate($request->get('per_page', 20));
        
        // إضافة معلومات إضافية لكل إشعار
        foreach ($notifications as $notification) {
            $notification->time_ago = $notification->created_at->diffForHumans();
            $notification->icon = $this->getNotificationIcon($notification);
            $notification->icon_color = $this->getNotificationColor($notification);
            $notification->url = $this->getNotificationUrl($notification);
        }
        
        return response()->json([
            'notifications' => $notifications,
            'unread_count' => Notification::where('user_id', $user->id)->where('is_read', false)->count(),
            'total_count' => Notification::where('user_id', $user->id)->count()
        ]);
    }

    /**
     * تحديد أيقونة الإشعار حسب نوعه
     */
    private function getNotificationIcon($notification)
    {
        $type = data_get($notification->data, 'type', 'general');
        
        $icons = [
            'new_order' => 'fa-shopping-cart',
            'order_status' => 'fa-truck',
            'order_approved' => 'fa-check-circle',
            'order_rejected' => 'fa-times-circle',
            'new_user' => 'fa-user-plus',
            'new_store' => 'fa-store',
            'payment' => 'fa-credit-card',
            'delivery' => 'fa-box',
            'delivery_status' => 'fa-truck',
            'low_stock' => 'fa-exclamation-triangle',
            'document_approved' => 'fa-file-check',
            'document_rejected' => 'fa-file-exclamation',
            'registration_approved' => 'fa-user-check',
            'promotion_created' => 'fa-ad',
            'general' => 'fa-bell'
        ];
        
        return $icons[$type] ?? 'fa-bell';
    }

    /**
     * تحديد لون أيقونة الإشعار
     */
    private function getNotificationColor($notification)
    {
        $type = data_get($notification->data, 'type', 'general');
        
        $colors = [
            'new_order' => 'text-emerald-500',
            'order_status' => 'text-blue-500',
            'order_approved' => 'text-emerald-500',
            'order_rejected' => 'text-rose-500',
            'new_user' => 'text-primary-500',
            'new_store' => 'text-emerald-500',
            'payment' => 'text-emerald-500',
            'delivery' => 'text-amber-500',
            'delivery_status' => 'text-info-500',
            'low_stock' => 'text-rose-500',
            'document_approved' => 'text-emerald-500',
            'document_rejected' => 'text-rose-500',
            'registration_approved' => 'text-emerald-500',
            'promotion_created' => 'text-purple-500',
            'general' => 'text-secondary-500'
        ];
        
        return $colors[$type] ?? 'text-secondary-500';
    }

    /**
     * تحديد رابط الإشعار
     */
    private function getNotificationUrl($notification)
    {
        $type = data_get($notification->data, 'type', 'general');
        $data = $notification->data;
        
        $urls = [
            'new_order' => route('admin.orders.show', data_get($data, 'order_id', 0)),
            'order_status' => route('admin.orders.show', data_get($data, 'order_id', 0)),
            'order_approved' => route('admin.orders.show', data_get($data, 'order_id', 0)),
            'order_rejected' => route('admin.orders.show', data_get($data, 'order_id', 0)),
            'new_user' => route('admin.users.show', data_get($data, 'user_id', 0)),
            'new_store' => route('admin.stores.show', data_get($data, 'store_id', 0)),
            'payment' => route('admin.invoices.show', data_get($data, 'invoice_id', 0)),
            'delivery' => route('admin.deliveries.show', data_get($data, 'delivery_id', 0)),
            'delivery_status' => route('admin.deliveries.show', data_get($data, 'delivery_id', 0)),
            'low_stock' => route('admin.products.index', ['filter' => 'low_stock']),
            'document_approved' => route('admin.users.documents', data_get($data, 'user_id', 0)),
            'document_rejected' => route('admin.users.documents', data_get($data, 'user_id', 0)),
            'registration_approved' => '#',
            'promotion_created' => route('admin.promotions.show', data_get($data, 'promotion_id', 0)),
            'general' => '#'
        ];
        
        return $urls[$type] ?? '#';
    }

    /**
     * تحديد الإشعار كمقروء
     */
    public function markNotificationAsRead($id)
    {
        $notification = Notification::where('user_id', Auth::id())->findOrFail($id);
        $notification->markAsRead();
        
        return response()->json(['success' => true]);
    }

    /**
     * تحديد جميع الإشعارات كمقروءة
     */
    public function markAllNotificationsAsRead()
    {
        Notification::where('user_id', Auth::id())->where('is_read', false)->update(['is_read' => true]);
        
        return response()->json(['success' => true]);
    }

    /**
     * حذف إشعار
     */
    public function deleteNotification($id)
    {
        $notification = Notification::where('user_id', Auth::id())->findOrFail($id);
        $notification->delete();
        
        return response()->json(['success' => true]);
    }

    /**
     * إرسال إشعار (دالة مساعدة)
     */
    public static function sendNotification($userId, $title, $body, $data = [])
    {
        return Notification::create([
            'user_id' => $userId,
            'title' => $title,
            'body' => $body,
            'data' => $data,
            'is_read' => false,
        ]);
    }

    /**
     * إرسال إشعار جماعي لكل المستخدمين
     */
    public static function sendBulkNotification($userIds, $title, $body, $data = [])
    {
        $notifications = [];
        foreach ($userIds as $userId) {
            $notifications[] = [
                'user_id' => $userId,
                'title' => $title,
                'body' => $body,
                'data' => json_encode($data),
                'is_read' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
        
        return Notification::insert($notifications);
    }

    /**
     * الحصول على آخر الطلبات
     */
    public function getRecentOrders()
    {
        $me = Auth::user();
        $query = Order::with(['grocery', 'orderDetails'])->latest();
        
        if ($me && $me->isSupport()) {
            $areaId = $me->area_id;
            $query->whereHas('grocery', fn($q) => $q->where('area_id', $areaId));
        }

        return $query->limit(10)->get();
    }

    /**
     * الحصول على عدد الطلبات اليوم
     */
    public function getTodayOrdersStats()
    {
        $today = Carbon::today();
        $me = Auth::user();
        
        $query = Order::whereDate('created_at', $today);
        if ($me && $me->isSupport()) {
            $query->whereHas('grocery', fn($q) => $q->where('area_id', $me->area_id));
        }
        
        return [
            'count' => $query->count(),
            'total_amount' => $query->sum('total_amount') + $query->sum('delivery_fee')
        ];
    }

    /**
     * الحصول على عدد المستخدمين المتصلين (مع التحقق من وجود العمود)
     */
    public function getOnlineUsersCount()
    {
        // التحقق من وجود عمود last_activity في جدول users
        if (!Schema::hasColumn('users', 'last_activity')) {
            return 0; // إرجاع 0 إذا كان العمود غير موجود
        }
        
        $me = Auth::user();
        // وقت انتهاء الجلسة 5 دقائق
        $threshold = Carbon::now()->subMinutes(5);
        
        $query = User::where('last_activity', '>=', $threshold);
        if ($me && $me->isSupport()) {
            $query->where('area_id', $me->area_id);
        }
        
        return $query->count();
    }

    /**
     * الحصول على طلبات الموافقة المعلقة
     */
    public function getPendingApprovals()
    {
        $me = Auth::user();
        
        if ($me && $me->isSupport()) {
            $areaId = $me->area_id;
            return [
                'users' => User::where('registration_status', 'قيد_المراجعة')->where('area_id', $areaId)->count(),
                'stores' => Store::where('is_approved', false)->where('area_id', $areaId)->count(),
                'documents' => UserUploadedDocument::whereHas('user', function($q) use ($areaId) { 
                    $q->where('area_id', $areaId); 
                })->where('verification_status', 'بانتظار')->count(),
            ];
        }

        return [
            'users' => User::where('registration_status', 'قيد_المراجعة')->count(),
            'stores' => Store::where('is_approved', false)->count(),
            'documents' => UserUploadedDocument::where('verification_status', 'بانتظار')->count(),
        ];
    }

    /**
     * الحصول على إحصائيات الطلبات للرسم البياني (JSON)
     */
    public function getOrdersStatsJson(Request $request)
    {
        $view = $request->get('view', 'daily');
        $orders = [];
        $revenue = [];
        $labels = [];
        $me = Auth::user();
        $areaId = $me && $me->isSupport() ? $me->area_id : null;

        if ($view === 'weekly') {
            $periods = 12;
            for ($i = $periods - 1; $i >= 0; $i--) {
                $start = Carbon::now()->startOfWeek()->subWeeks($i)->startOfDay();
                $end = (clone $start)->endOfWeek()->endOfDay();
                $labels[] = $start->format('d M');
                
                $ordersQuery = Order::whereBetween('created_at', [$start, $end]);
                $revenueQuery = Invoice::where('invoice_status', 'مدفوعة')->whereBetween('created_at', [$start, $end]);
                
                if ($areaId) {
                    $ordersQuery->whereHas('grocery', fn($q) => $q->where('area_id', $areaId));
                    $revenueQuery->whereHas('order.grocery', fn($q) => $q->where('area_id', $areaId));
                }

                $orders[] = $ordersQuery->count();
                $revenue[] = $revenueQuery->sum('total_amount');
            }
        } elseif ($view === 'monthly') {
            $periods = 12;
            for ($i = $periods - 1; $i >= 0; $i--) {
                $start = Carbon::now()->startOfMonth()->subMonths($i)->startOfDay();
                $end = (clone $start)->endOfMonth()->endOfDay();
                $labels[] = $start->format('M Y');
                
                $ordersQuery = Order::whereBetween('created_at', [$start, $end]);
                $revenueQuery = Invoice::where('invoice_status', 'مدفوعة')->whereBetween('created_at', [$start, $end]);
                
                if ($areaId) {
                    $ordersQuery->whereHas('grocery', fn($q) => $q->where('area_id', $areaId));
                    $revenueQuery->whereHas('order.grocery', fn($q) => $q->where('area_id', $areaId));
                }

                $orders[] = $ordersQuery->count();
                $revenue[] = $revenueQuery->sum('total_amount');
            }
        } else { // daily
            $days = 30;
            for ($i = $days - 1; $i >= 0; $i--) {
                $date = Carbon::today()->subDays($i);
                $labels[] = $date->format('d M');
                
                $ordersQuery = Order::whereDate('created_at', $date);
                $revenueQuery = Invoice::where('invoice_status', 'مدفوعة')->whereDate('created_at', $date);
                
                if ($areaId) {
                    $ordersQuery->whereHas('grocery', fn($q) => $q->where('area_id', $areaId));
                    $revenueQuery->whereHas('order.grocery', fn($q) => $q->where('area_id', $areaId));
                }

                $orders[] = $ordersQuery->count();
                $revenue[] = $revenueQuery->sum('total_amount');
            }
        }

        return response()->json([
            'labels' => $labels,
            'dates' => $labels,
            'orders' => $orders,
            'revenue' => $revenue,
        ]);
    }

    /**
     * الحصول على توزيع الطلبات حسب الحالة (JSON)
     */
    public function getOrderStatusJson()
    {
        $me = Auth::user();
        $areaId = $me && $me->isSupport() ? $me->area_id : null;

        $statuses = ['قيد_الانتظار', 'قيد_المعالجة', 'مكتمل', 'ملغي', 'مرفوض'];
        $values = [];
        
        foreach ($statuses as $status) {
            $query = Order::where('status', $status);
            if ($areaId) {
                $query->whereHas('grocery', fn($q) => $q->where('area_id', $areaId));
            }
            $values[] = $query->count();
        }

        return response()->json([
            'values' => $values,
            'labels' => $statuses,
            'total' => array_sum($values),
        ]);
    }

    /**
     * الحصول على أفضل المتاجر (JSON)
     */
    public function getTopStoresJson()
    {
        $me = Auth::user();
        $query = Store::withCount('orders')->orderBy('orders_count', 'desc');
        
        if ($me && $me->isSupport()) {
            $query->where('area_id', $me->area_id);
        }

        $stores = $query->limit(7)->get();

        return response()->json([
            'labels' => $stores->pluck('store_name')->map(function($n) { 
                return $n ?? 'بدون اسم'; 
            })->toArray(),
            'values' => $stores->pluck('orders_count')->toArray(),
        ]);
    }

    /**
     * الحصول على بيانات Sparkline (JSON)
     */
    public function getSparklineJson(Request $request)
    {
        $type = $request->get('type', 'users');
        $series = [];
        $me = Auth::user();
        $areaId = $me && $me->isSupport() ? $me->area_id : null;

        $days = 30;
        for ($i = $days - 1; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            
            switch ($type) {
                case 'users':
                    $q = User::whereDate('created_at', $date);
                    if ($areaId) $q->where('area_id', $areaId);
                    $series[] = $q->count();
                    break;
                case 'stores':
                    $q = Store::whereDate('created_at', $date);
                    if ($areaId) $q->where('area_id', $areaId);
                    $series[] = $q->count();
                    break;
                case 'orders':
                    $q = Order::whereDate('created_at', $date);
                    if ($areaId) $q->whereHas('grocery', fn($g) => $g->where('area_id', $areaId));
                    $series[] = $q->count();
                    break;
                case 'revenue':
                    $q = Invoice::where('invoice_status', 'مدفوعة')->whereDate('created_at', $date);
                    if ($areaId) $q->whereHas('order.grocery', fn($g) => $g->where('area_id', $areaId));
                    $series[] = $q->sum('total_amount');
                    break;
            }
        }

        return response()->json($series);
    }

    /**
     * الحصول على نشاط المستخدمين (JSON)
     */
    public function getActivityJson()
    {
        $activities = [];
        $me = Auth::user();
        $areaId = $me && $me->isSupport() ? $me->area_id : null;

        // آخر الطلبات كنشاط
        $ordersQuery = Order::with('grocery')->latest();
        if ($areaId) {
            $ordersQuery->whereHas('grocery', fn($q) => $q->where('area_id', $areaId));
        }
        $orders = $ordersQuery->limit(10)->get();

        foreach ($orders as $order) {
            $activities[] = [
                'time' => $order->created_at->diffForHumans(),
                'message' => 'تم إنشاء الطلب #' . $order->id . ' بواسطة ' . ($order->grocery->store_name ?? 'مستخدم'),
                'user' => $order->grocery->owner->full_name ?? 'نظام',
                'icon' => 'fa-shopping-cart',
                'iconColor' => 'text-primary-500'
            ];
        }
        
        // آخر المستخدمين المسجلين
        $usersQuery = User::latest();
        if ($areaId) {
            $usersQuery->where('area_id', $areaId);
        }
        $users = $usersQuery->limit(5)->get();
        
        foreach ($users as $user) {
            $activities[] = [
                'time' => $user->created_at->diffForHumans(),
                'message' => 'تسجيل مستخدم جديد: ' . $user->full_name,
                'user' => 'نظام',
                'icon' => 'fa-user-plus',
                'iconColor' => 'text-emerald-500'
            ];
        }
        
        // ترتيب النشاطات حسب التاريخ (الأحدث أولاً)
        $activities = collect($activities)->sortByDesc('time')->values()->take(10)->all();

        return response()->json($activities);
    }

    /**
     * الحصول على عدد المستخدمين المتصلين (JSON) - مع التحقق من وجود العمود
     */
    public function getOnlineUsersJson()
    {
        // التحقق من وجود عمود last_activity في جدول users
        if (!Schema::hasColumn('users', 'last_activity')) {
            return response()->json(['count' => 0]);
        }
        
        $threshold = Carbon::now()->subMinutes(5);
        $me = Auth::user();
        
        if ($me && $me->isSupport()) {
            $areaId = $me->area_id;
            $count = User::where('area_id', $areaId)->where('last_activity', '>=', $threshold)->count();
        } else {
            $count = User::where('last_activity', '>=', $threshold)->count();
        }

        return response()->json(['count' => $count]);
    }

    /**
     * مسح ذاكرة التخزين المؤقت للوحة التحكم
     */
    public function clearDashboardCache()
    {
        $me = Auth::user();
        $cacheKey = 'dashboard_stats_' . ($me && $me->isSupport() ? $me->area_id : 'admin');
        Cache::forget($cacheKey);
        
        return response()->json(['success' => true, 'message' => 'تم تحديث البيانات بنجاح']);
    }
}