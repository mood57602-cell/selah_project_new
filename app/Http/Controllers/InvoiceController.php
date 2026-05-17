<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Invoice;
use App\Models\Order;
use App\Models\Transaction;
use App\Models\Store;
use App\Models\PaymentMethod;
use App\Models\Notification;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class InvoiceController extends Controller
{
    /**
     * عرض قائمة الفواتير
     */
    public function index(Request $request)
    {
        $query = Invoice::with(['order', 'merchant', 'customer']);
        $me = auth()->user();
        
        // فلتر المنطقة لموظف الدعم
        if ($me && $me->isSupport()) {
            $query->whereHas('order.grocery', function($q) use ($me) {
                $q->where('area_id', $me->area_id);
            });
        }
        
        // تطبيق الفلاتر
        if ($request->has('invoice_type') && $request->invoice_type != '') {
            $query->where('invoice_type', $request->invoice_type);
        }
        
        if ($request->has('invoice_status') && $request->invoice_status != '') {
            $query->where('invoice_status', $request->invoice_status);
        }
        
        if ($request->has('merchant_id') && $request->merchant_id != '') {
            $query->where('store_id', $request->merchant_id);
        }
        
        if ($request->has('customer_id') && $request->customer_id != '') {
            $query->where('customer_store_id', $request->customer_id);
        }
        
        if ($request->has('order_id') && $request->order_id != '') {
            $query->where('order_id', $request->order_id);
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
                $q->where('id', 'like', "%{$search}%")
                  ->orWhereHas('order', function($orderQuery) use ($search) {
                      $orderQuery->where('id', 'like', "%{$search}%");
                  });
            });
        }
        
        $invoices = $query->latest()->paginate($request->get('per_page', 15));
        
        // إضافة المبالغ المدفوعة والمتبقية لكل فاتورة
        foreach ($invoices as $invoice) {
            $invoice->paid_amount = $invoice->paid_amount;
            $invoice->remaining_amount = $invoice->remaining_amount;
        }
        
        // الإحصائيات
        $statsQuery = Invoice::query();
        if ($me && $me->isSupport()) {
            $statsQuery->whereHas('order.grocery', fn($q) => $q->where('area_id', $me->area_id));
        }
        
        $stats = [
            'total' => (clone $statsQuery)->count(),
            'pending' => (clone $statsQuery)->where('invoice_status', 'بانتظار')->count(),
            'sent' => (clone $statsQuery)->where('invoice_status', 'مرسلة')->count(),
            'paid' => (clone $statsQuery)->where('invoice_status', 'مدفوعة')->count(),
            'total_amount' => (clone $statsQuery)->sum('total_amount'),
            'paid_amount' => (clone $statsQuery)->where('invoice_status', 'مدفوعة')->sum('total_amount'),
        ];
        
        $merchants = Store::where('store_type', 'تاجر')->where('is_approved', true)->get();
        $customers = Store::where('store_type', 'بقالة')->where('is_approved', true)->get();
        
        return view('admin.invoices.index', compact('invoices', 'stats', 'merchants', 'customers'));
    }

    /**
     * عرض تفاصيل الفاتورة
     */
    public function show($id)
    {
        $invoice = Invoice::with([
            'order', 
            'order.orderDetails.product',
            'order.orderDetails.store',
            'merchant', 
            'customer',
            'transactions.paymentMethod'
        ])->findOrFail($id);
        
        $paidAmount = $invoice->paid_amount;
        $remainingAmount = $invoice->remaining_amount;
        
        $paymentMethods = PaymentMethod::where('is_active', true)->get();
        
        return view('admin.invoices.show', compact('invoice', 'paidAmount', 'remainingAmount', 'paymentMethods'));
    }

    /**
     * إنشاء فاتورة لطلب معين
     */
    public function createForOrder($orderId)
    {
        $order = Order::with(['grocery', 'orderDetails.store'])->findOrFail($orderId);
        
        // التحقق من عدم وجود فاتورة سابقة
        $existingInvoice = Invoice::where('order_id', $orderId)->first();
        if ($existingInvoice) {
            return redirect()->route('admin.invoices.show', $existingInvoice->id)
                ->with('info', 'يوجد فاتورة بالفعل لهذا الطلب');
        }
        
        // إنشاء فاتورة رئيسية
        $invoice = Invoice::createMasterInvoice($order);
        
        ActivityLog::log(auth()->user(), 'invoice_created', "تم إنشاء فاتورة #{$invoice->id} للطلب #{$orderId}", 'invoice', $invoice->id);
        
        return redirect()->route('admin.invoices.show', $invoice->id)
            ->with('success', 'تم إنشاء الفاتورة بنجاح');
    }

    /**
     * دمج فواتير متعددة في فاتورة واحدة للعميل
     */
    public function mergeInvoices(Request $request, $orderId)
    {
        $order = Order::findOrFail($orderId);
        
        $merchantInvoices = Invoice::where('order_id', $orderId)
                                   ->where('invoice_type', 'merchant')
                                   ->where('invoice_status', '!=', 'مدفوعة')
                                   ->get();
        
        if ($merchantInvoices->isEmpty()) {
            return redirect()->back()
                ->with('error', 'لا توجد فواتير تجار لدمجها');
        }
        
        $totalAmount = $merchantInvoices->sum('total_amount') + ($order->delivery_fee ?? 0);
        
        $masterInvoice = Invoice::updateOrCreate(
            ['order_id' => $orderId, 'invoice_type' => 'master'],
            [
                'store_id' => null,
                'customer_store_id' => $order->store_id,
                'total_amount' => $totalAmount,
                'invoice_status' => 'بانتظار',
            ]
        );
        
        ActivityLog::log(auth()->user(), 'invoices_merged', "تم دمج الفواتير للطلب #{$orderId}", 'invoice', $masterInvoice->id);
        
        return redirect()->route('admin.invoices.show', $masterInvoice->id)
            ->with('success', 'تم دمج الفواتير بنجاح');
    }

    /**
     * إرسال الفاتورة للعميل
     */
    public function sendToCustomer($id)
    {
        $invoice = Invoice::findOrFail($id);
        
        $invoice->invoice_status = 'مرسلة';
        $invoice->sent_at = now();
        $invoice->save();
        
        ActivityLog::log(auth()->user(), 'invoice_sent', "تم إرسال الفاتورة #{$invoice->id} للعميل", 'invoice', $invoice->id);
        
        // إرسال إشعار للعميل
        if ($invoice->customer && $invoice->customer->owner) {
            Notification::create([
                'user_id' => $invoice->customer->owner->id,
                'title' => 'فاتورة جديدة',
                'body' => 'تم إرسال فاتورة جديدة بقيمة ' . number_format($invoice->total_amount, 2) . ' ريال',
                'data' => ['invoice_id' => $invoice->id, 'order_id' => $invoice->order_id, 'type' => 'new_invoice'],
                'is_read' => false,
            ]);
        }
        
        return redirect()->back()
            ->with('success', 'تم إرسال الفاتورة للعميل بنجاح');
    }

    /**
     * تحديث حالة الفاتورة إلى مدفوعة
     */
    public function markAsPaid($id)
    {
        $invoice = Invoice::findOrFail($id);
        
        $invoice->invoice_status = 'مدفوعة';
        $invoice->save();
        
        if ($invoice->order) {
            $order = $invoice->order;
            $order->payment_status = 'مدفوع';
            $order->save();
        }
        
        ActivityLog::log(auth()->user(), 'invoice_paid', "تم تحديث حالة الفاتورة #{$invoice->id} إلى مدفوعة", 'invoice', $invoice->id);
        
        return redirect()->back()
            ->with('success', 'تم تحديث حالة الفاتورة إلى مدفوعة');
    }

    /**
     * إضافة معاملة مالية للفاتورة
     */
    public function addTransaction(Request $request, $id)
    {
        $invoice = Invoice::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'amount' => 'required|numeric|min:0.01',
            'payment_method_id' => 'required|exists:payment_methods,id',
            'transaction_date' => 'required|date',
            'reference' => 'nullable|string|max:255',
            'status' => 'required|in:ناجحة,فشلت,قيد_الانتظار',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $paidAmount = $invoice->paid_amount;
        $remainingAmount = $invoice->remaining_amount;
        
        if ($request->amount > $remainingAmount && $request->status == 'ناجحة') {
            return redirect()->back()
                ->with('error', 'المبلغ المدخل يتجاوز المبلغ المتبقي (' . number_format($remainingAmount, 2) . ')');
        }

        $transaction = Transaction::create([
            'invoice_id' => $invoice->id,
            'amount' => $request->amount,
            'payment_method_id' => $request->payment_method_id,
            'transaction_date' => $request->transaction_date,
            'reference' => $request->reference,
            'status' => $request->status,
        ]);

        // إذا كانت المعاملة ناجحة والمبلغ المدفوع يساوي إجمالي الفاتورة، تحديث حالة الفاتورة
        if ($request->status == 'ناجحة') {
            $newPaidAmount = $paidAmount + $request->amount;
            if (abs($newPaidAmount - $invoice->total_amount) < 0.01) {
                $invoice->invoice_status = 'مدفوعة';
                $invoice->save();
                if ($invoice->order) {
                    $order = $invoice->order;
                    $order->payment_status = 'مدفوع';
                    $order->save();
                }
            }
        }

        ActivityLog::log(auth()->user(), 'transaction_added', "تم إضافة معاملة مالية بقيمة {$request->amount} للفاتورة #{$invoice->id}", 'transaction', $transaction->id);

        return redirect()->back()
            ->with('success', 'تم إضافة المعاملة المالية بنجاح');
    }

    /**
     * تحميل الفاتورة بصيغة PDF
     */
    public function downloadPDF($id)
    {
        $invoice = Invoice::with([
            'order', 
            'order.orderDetails.product',
            'order.orderDetails.store',
            'merchant', 
            'customer',
            'transactions.paymentMethod'
        ])->findOrFail($id);
        
        $pdf = PDF::loadView('admin.invoices.pdf', compact('invoice'));
        $pdf->setPaper('a4', 'portrait');
        
        return $pdf->download('فاتورة-#' . $invoice->id . '.pdf');
    }

    /**
     * عرض إحصائيات الفواتير
     */
    public function statistics(Request $request)
    {
        $year = $request->get('year', date('Y'));
        $me = auth()->user();
        
        $query = Invoice::query();
        if ($me && $me->isSupport()) {
            $query->whereHas('order.grocery', fn($q) => $q->where('area_id', $me->area_id));
        }
        
        $monthlyStats = (clone $query)->select(
            DB::raw('MONTH(created_at) as month'),
            DB::raw('COUNT(*) as count'),
            DB::raw('SUM(total_amount) as total'),
            DB::raw('SUM(CASE WHEN invoice_status = "مدفوعة" THEN total_amount ELSE 0 END) as paid')
        )
        ->whereYear('created_at', $year)
        ->groupBy(DB::raw('MONTH(created_at)'))
        ->orderBy(DB::raw('MONTH(created_at)'))
        ->get();
        
        $statusStats = (clone $query)->select(
            'invoice_status',
            DB::raw('COUNT(*) as count'),
            DB::raw('SUM(total_amount) as total')
        )
        ->groupBy('invoice_status')
        ->get();
        
        return view('admin.invoices.statistics', compact('monthlyStats', 'statusStats', 'year'));
    }

    /**
     * إلغاء الفاتورة (للفواتير غير المدفوعة)
     */
    public function cancel($id)
    {
        $invoice = Invoice::where('invoice_status', 'بانتظار')->findOrFail($id);
        
        $invoice->invoice_status = 'ملغية';
        $invoice->save();
        
        ActivityLog::log(auth()->user(), 'invoice_cancelled', "تم إلغاء الفاتورة #{$invoice->id}", 'invoice', $invoice->id);
        
        return redirect()->back()->with('success', 'تم إلغاء الفاتورة بنجاح');
    }
}