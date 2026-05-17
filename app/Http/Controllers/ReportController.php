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
use App\Models\Delivery;
use App\Models\Area;
use App\Models\PaymentMethod;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    /**
     * عرض صفحة التقارير الرئيسية
     */
    public function index()
    {
        return view('admin.reports.index');
    }

    /**
     * تقرير المستخدمين
     */
    public function usersReport(Request $request)
    {
        $validator = $this->validateDateRange($request);
        if ($validator) return $validator;

        $query = User::with('area');
        $me = Auth::user();
        
        if ($me && $me->isSupport()) {
            $query->where('area_id', $me->area_id);
        }

        // تطبيق الفلاتر
        if ($request->has('date_from') && $request->date_from) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->has('date_to') && $request->date_to) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        
        if ($request->has('role') && $request->role != '') {
            $query->where('role', $request->role);
        }
        
        if ($request->has('registration_status') && $request->registration_status != '') {
            $query->where('registration_status', $request->registration_status);
        }
        
        $users = $query->orderBy('created_at', 'desc')->get();
        
        $stats = [
            'total' => $users->count(),
            'by_role' => $users->groupBy('role')->map->count(),
            'by_status' => $users->groupBy('registration_status')->map->count(),
            'active' => $users->where('is_active', true)->count(),
            'inactive' => $users->where('is_active', false)->count(),
        ];
        
        if ($request->has('export')) {
            return $this->exportUsersReport($users, $request->export);
        }
        
        return view('admin.reports.users', compact('users', 'stats', 'request'));
    }

    /**
     * تقرير المحلات
     */
    public function storesReport(Request $request)
    {
        $validator = $this->validateDateRange($request);
        if ($validator) return $validator;

        $query = Store::with(['owner', 'area']);
        $me = Auth::user();
        
        if ($me && $me->isSupport()) {
            $query->where('area_id', $me->area_id);
        }
        
        if ($request->has('date_from') && $request->date_from) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->has('date_to') && $request->date_to) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        
        if ($request->has('store_type') && $request->store_type != '') {
            $query->where('store_type', $request->store_type);
        }
        
        if ($request->has('area_id') && $request->area_id != '') {
            $query->where('area_id', $request->area_id);
        }
        
        if ($request->has('is_approved') && $request->is_approved != '') {
            $query->where('is_approved', $request->is_approved);
        }
        
        $stores = $query->get();
        
        // إضافة إحصائيات لكل محل
        foreach ($stores as $store) {
            $store->products_count = $store->products()->count();
            $store->orders_count = $store->orders()->count();
            $store->total_sales = $store->orders()->sum('total_amount') + $store->orders()->sum('delivery_fee');
        }
        
        $stats = [
            'total' => $stores->count(),
            'merchants' => $stores->where('store_type', 'تاجر')->count(),
            'groceries' => $stores->where('store_type', 'بقالة')->count(),
            'approved' => $stores->where('is_approved', true)->count(),
            'pending' => $stores->where('is_approved', false)->count(),
            'total_products' => $stores->sum('products_count'),
            'total_orders' => $stores->sum('orders_count'),
            'total_sales' => $stores->sum('total_sales'),
        ];
        
        $areas = Area::all();
        
        if ($request->has('export')) {
            return $this->exportStoresReport($stores, $request->export);
        }
        
        return view('admin.reports.stores', compact('stores', 'stats', 'areas', 'request'));
    }

    /**
     * تقرير الطلبات
     */
    public function ordersReport(Request $request)
    {
        $validator = $this->validateDateRange($request);
        if ($validator) return $validator;

        $query = Order::with(['grocery', 'paymentMethod']);
        $me = Auth::user();
        
        if ($me && $me->isSupport()) {
            $query->whereHas('grocery', fn($q) => $q->where('area_id', $me->area_id));
        }
        
        if ($request->has('date_from') && $request->date_from) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->has('date_to') && $request->date_to) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }
        
        if ($request->has('payment_method_id') && $request->payment_method_id != '') {
            $query->where('payment_method_id', $request->payment_method_id);
        }
        
        if ($request->has('store_id') && $request->store_id != '') {
            $query->where('store_id', $request->store_id);
        }
        
        $orders = $query->get();
        
        $stats = [
            'total' => $orders->count(),
            'total_amount' => $orders->sum('total_amount'),
            'total_delivery_fee' => $orders->sum('delivery_fee'),
            'grand_total' => $orders->sum('total_amount') + $orders->sum('delivery_fee'),
            'by_status' => $orders->groupBy('status')->map->count(),
            'by_payment_method' => $orders->groupBy('payment_method_id')->map(function($group) {
                $method = $group->first()->paymentMethod;
                return [
                    'method' => $method->name ?? 'غير معروف',
                    'count' => $group->count(),
                    'total' => $group->sum('total_amount')
                ];
            })->values(),
            'avg_order_value' => $orders->avg('total_amount'),
        ];
        
        $paymentMethods = PaymentMethod::all();
        
        if ($request->has('export')) {
            return $this->exportOrdersReport($orders, $request->export);
        }
        
        return view('admin.reports.orders', compact('orders', 'stats', 'paymentMethods', 'request'));
    }

    /**
     * تقرير مالي
     */
    public function financialReport(Request $request)
    {
        $validator = $this->validateDateRange($request);
        if ($validator) return $validator;

        $year = $request->get('year', date('Y'));
        $me = Auth::user();
        
        $invoicesQuery = Invoice::query();
        if ($me && $me->isSupport()) {
            $invoicesQuery->whereHas('order.grocery', fn($q) => $q->where('area_id', $me->area_id));
        }
        
        if ($request->has('date_from') && $request->date_from) {
            $invoicesQuery->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->has('date_to') && $request->date_to) {
            $invoicesQuery->whereDate('created_at', '<=', $request->date_to);
        }
        
        $invoices = $invoicesQuery->get();
        
        $transactionsQuery = Transaction::with('paymentMethod')->where('status', 'ناجحة');
        if ($me && $me->isSupport()) {
            $transactionsQuery->whereHas('invoice.order.grocery', fn($q) => $q->where('area_id', $me->area_id));
        }
        if ($request->has('date_from') && $request->date_from) {
            $transactionsQuery->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->has('date_to') && $request->date_to) {
            $transactionsQuery->whereDate('created_at', '<=', $request->date_to);
        }
        
        $transactions = $transactionsQuery->get();
        
        // إحصائيات شهرية
        $monthlyStats = $invoicesQuery->select(
            DB::raw('MONTH(created_at) as month'),
            DB::raw('YEAR(created_at) as year'),
            DB::raw('COUNT(*) as count'),
            DB::raw('SUM(total_amount) as total'),
            DB::raw('SUM(CASE WHEN invoice_status = "مدفوعة" THEN total_amount ELSE 0 END) as paid')
        )
        ->whereYear('created_at', $year)
        ->groupBy(DB::raw('YEAR(created_at)'), DB::raw('MONTH(created_at)'))
        ->orderBy(DB::raw('YEAR(created_at)'))
        ->orderBy(DB::raw('MONTH(created_at)'))
        ->get();
        
        $stats = [
            'total_invoices' => $invoices->count(),
            'paid_invoices' => $invoices->where('invoice_status', 'مدفوعة')->count(),
            'pending_invoices' => $invoices->where('invoice_status', 'بانتظار')->count(),
            'total_invoice_amount' => $invoices->sum('total_amount'),
            'paid_amount' => $invoices->where('invoice_status', 'مدفوعة')->sum('total_amount'),
            'pending_amount' => $invoices->where('invoice_status', 'بانتظار')->sum('total_amount'),
            'total_transactions' => $transactions->count(),
            'total_transactions_amount' => $transactions->sum('amount'),
            'by_payment_method' => $transactions->groupBy('payment_method_id')->map(function($group) {
                $method = $group->first()->paymentMethod;
                return [
                    'method' => $method->name ?? 'غير معروف',
                    'count' => $group->count(),
                    'total' => $group->sum('amount')
                ];
            })->values(),
        ];
        
        if ($request->has('export')) {
            return $this->exportFinancialReport($stats, $monthlyStats, $request->export);
        }
        
        return view('admin.reports.financial', compact('stats', 'monthlyStats', 'year', 'request'));
    }

    /**
     * تقرير المنتجات
     */
    public function productsReport(Request $request)
    {
        $query = Product::with(['store', 'offers']);
        $me = Auth::user();
        
        if ($me && $me->isSupport()) {
            $query->whereHas('store', fn($q) => $q->where('area_id', $me->area_id));
        }
        
        if ($request->has('store_id') && $request->store_id != '') {
            $query->where('store_id', $request->store_id);
        }
        
        if ($request->has('is_available') && $request->is_available != '') {
            $query->where('is_available', $request->is_available);
        }
        
        $products = $query->get();
        
        foreach ($products as $product) {
            $product->total_sold = $product->orderDetails()->sum('quantity');
            $product->total_revenue = $product->orderDetails()->sum('subtotal');
            $product->orders_count = $product->orderDetails()->distinct('order_id')->count('order_id');
        }
        
        $topProducts = $products->sortByDesc('total_sold')->take(10);
        
        $stats = [
            'total' => $products->count(),
            'available' => $products->where('is_available', true)->count(),
            'unavailable' => $products->where('is_available', false)->count(),
            'with_offers' => $products->filter(function($p) {
                return $p->offers()->where('is_active', true)->exists();
            })->count(),
            'total_sold' => $products->sum('total_sold'),
            'total_revenue' => $products->sum('total_revenue'),
        ];
        
        $stores = Store::where('is_approved', true)->get();
        
        if ($request->has('export')) {
            return $this->exportProductsReport($products, $topProducts, $request->export);
        }
        
        return view('admin.reports.products', compact('products', 'topProducts', 'stats', 'stores', 'request'));
    }

    /**
     * تقرير التوصيل
     */
    public function deliveryReport(Request $request)
    {
        $validator = $this->validateDateRange($request);
        if ($validator) return $validator;

        $query = Delivery::with(['order', 'order.grocery', 'deliveryMan']);
        $me = Auth::user();
        
        if ($me && $me->isSupport()) {
            $query->whereHas('order.grocery', fn($q) => $q->where('area_id', $me->area_id));
        }
        
        if ($request->has('date_from') && $request->date_from) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->has('date_to') && $request->date_to) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }
        
        if ($request->has('delivery_man_id') && $request->delivery_man_id != '') {
            $query->where('assigned_to', $request->delivery_man_id);
        }
        
        $deliveries = $query->get();
        
        $performanceByMan = $deliveries->where('status', 'تم_التسليم')
            ->groupBy('assigned_to')
            ->map(function($group) {
                $man = $group->first()->deliveryMan;
                $totalMinutes = 0;
                $completedCount = 0;
                
                foreach ($group as $delivery) {
                    if ($delivery->picked_up_at && $delivery->delivered_at) {
                        $totalMinutes += $delivery->picked_up_at->diffInMinutes($delivery->delivered_at);
                        $completedCount++;
                    }
                }
                
                return [
                    'name' => $man->full_name ?? 'غير معروف',
                    'phone' => $man->phone ?? null,
                    'total' => $group->count(),
                    'delivered' => $completedCount,
                    'avg_time' => $completedCount > 0 ? round($totalMinutes / $completedCount) : 0,
                ];
            })
            ->sortByDesc('total');
        
        $stats = [
            'total' => $deliveries->count(),
            'pending' => $deliveries->where('status', 'بانتظار')->count(),
            'picked_up' => $deliveries->where('status', 'تم_الاستلام')->count(),
            'on_way' => $deliveries->where('status', 'في_الطريق')->count(),
            'delivered' => $deliveries->where('status', 'تم_التسليم')->count(),
            'avg_delivery_time' => $this->calculateAverageDeliveryTime($deliveries->where('status', 'تم_التسليم')),
        ];
        
        $deliveryMen = User::where('role', 'مندوب_توصيل')->get();
        
        if ($request->has('export')) {
            return $this->exportDeliveryReport($deliveries, $performanceByMan, $request->export);
        }
        
        return view('admin.reports.delivery', compact('deliveries', 'performanceByMan', 'stats', 'deliveryMen', 'request'));
    }

    // ========== دوال مساعدة ==========

    /**
     * التحقق من صحة نطاق التاريخ
     */
    private function validateDateRange(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'date_from' => 'nullable|date',
            'date_to' => 'nullable|date|after_or_equal:date_from',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }
        
        return null;
    }

    /**
     * حساب متوسط وقت التوصيل
     */
    private function calculateAverageDeliveryTime($deliveries)
    {
        if ($deliveries->isEmpty()) return 0;
        
        $totalMinutes = 0;
        $count = 0;
        
        foreach ($deliveries as $delivery) {
            if ($delivery->picked_up_at && $delivery->delivered_at) {
                $minutes = $delivery->picked_up_at->diffInMinutes($delivery->delivered_at);
                $totalMinutes += $minutes;
                $count++;
            }
        }
        
        return $count > 0 ? round($totalMinutes / $count) : 0;
    }

    // ========== دوال التصدير (سيتم إكمالها لاحقاً) ==========
    
    private function exportUsersReport($users, $format)
    {
        // سيتم التنفيذ لاحقاً مع إنشاء فئات التصدير
        return Excel::download(new \App\Exports\UsersExport($users), 'users_report.' . ($format === 'excel' ? 'xlsx' : 'pdf'));
    }
    
    private function exportStoresReport($stores, $format)
    {
        return Excel::download(new \App\Exports\StoresExport($stores), 'stores_report.' . ($format === 'excel' ? 'xlsx' : 'pdf'));
    }
    
    private function exportOrdersReport($orders, $format)
    {
        return Excel::download(new \App\Exports\OrdersExport($orders), 'orders_report.' . ($format === 'excel' ? 'xlsx' : 'pdf'));
    }
    
    private function exportFinancialReport($stats, $monthlyStats, $format)
    {
        // سيتم إنشاء Export خاص بالتقارير المالية لاحقاً
        $data = ['stats' => $stats, 'monthlyStats' => $monthlyStats];
        $pdf = PDF::loadView('admin.reports.pdf.financial', $data);
        return $pdf->download('financial_report.pdf');
    }
    
    private function exportProductsReport($products, $topProducts, $format)
    {
        // سيتم إنشاء Export خاص بالمنتجات لاحقاً
        $data = ['products' => $products, 'topProducts' => $topProducts];
        $pdf = PDF::loadView('admin.reports.pdf.products', $data);
        return $pdf->download('products_report.pdf');
    }

    private function exportDeliveryReport($deliveries, $performance, $format)
    {
        $data = ['deliveries' => $deliveries, 'performance' => $performance];
        $pdf = PDF::loadView('admin.reports.pdf.delivery', $data);
        return $pdf->download('delivery_report.pdf');
    }
}