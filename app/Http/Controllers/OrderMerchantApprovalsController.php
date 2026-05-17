<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\OrderMerchantApproval;
use App\Models\Order;
use App\Models\ActivityLog;
use App\Models\Notification;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Auth;

class OrderMerchantApprovalsController extends Controller
{
    /**
     * عرض قائمة طلبات موافقة التجار
     */
    public function index(Request $request)
    {
        if (!Gate::allows('view_order_merchant_approvals')) abort(403);
        
        $query = OrderMerchantApproval::with(['order', 'merchantStore', 'approvedBy']);
        
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        if ($request->filled('merchant_store_id')) {
            $query->where('merchant_store_id', $request->merchant_store_id);
        }
        
        $items = $query->orderBy('created_at', 'desc')->paginate(25);
        
        return view('admin.order_merchant_approvals.index', compact('items'));
    }

    /**
     * عرض تفاصيل طلب الموافقة
     */
    public function show($id)
    {
        if (!Gate::allows('view_order_merchant_approvals')) abort(403);
        
        $item = OrderMerchantApproval::with(['order', 'merchantStore', 'approvedBy'])->findOrFail($id);
        return view('admin.order_merchant_approvals.show', compact('item'));
    }

    /**
     * الموافقة على طلب التاجر
     */
    public function approve(Request $request, $id)
    {
        if (!Gate::allows('manage_order_merchant_approvals')) abort(403);
        
        $item = OrderMerchantApproval::findOrFail($id);
        $item->status = 'موافق';
        $item->approved_by = auth()->id();
        $item->approved_at = now();
        $item->save();

        // التحقق من اكتمال جميع موافقات التجار
        $order = $item->order;
        $totalApprovals = $order->merchantApprovals()->count();
        $approvedCount = $order->merchantApprovals()->where('status', 'موافق')->count();

        if ($approvedCount === $totalApprovals) {
            $order->merchant_approval_status = 'موافق';
            $order->customer_visible = true;
            $order->status = 'قيد_المعالجة';
            $order->save();
            
            // إشعار للعميل (البقالة) بأن الطلب تمت الموافقة عليه
            if ($order->grocery && $order->grocery->owner) {
                Notification::create([
                    'user_id' => $order->grocery->owner->id,
                    'title' => 'تمت الموافقة على الطلب #' . $order->id,
                    'body' => 'تمت موافقة جميع التجار على طلبك، الطلب الآن قيد المعالجة',
                    'data' => ['order_id' => $order->id, 'type' => 'order_approved'],
                    'is_read' => false,
                ]);
            }
        }

        ActivityLog::log(auth()->user(), 'order_merchant_approval_approved', "تمت الموافقة على طلب التاجر #{$item->id} للطلب #{$item->order_id}", 'order_merchant_approval', $item->id);

        return redirect()->route('admin.order-merchant-approvals.show', $item->id)
            ->with('success', 'تمت الموافقة بنجاح');
    }

    /**
     * رفض طلب التاجر
     */
    public function reject(Request $request, $id)
    {
        if (!Gate::allows('manage_order_merchant_approvals')) abort(403);
        
        $item = OrderMerchantApproval::findOrFail($id);
        $item->status = 'مرفوض';
        $item->approved_by = auth()->id();
        $item->approved_at = now();
        $item->save();

        // إلغاء الطلب بالكامل
        $order = $item->order;
        $order->merchant_approval_status = 'مرفوض';
        $order->customer_visible = false;
        $order->status = 'مرفوض';
        $order->save();
        
        // إشعار للعميل برفض الطلب
        if ($order->grocery && $order->grocery->owner) {
            Notification::create([
                'user_id' => $order->grocery->owner->id,
                'title' => 'تم رفض الطلب #' . $order->id,
                'body' => 'تم رفض طلبك من قبل أحد التجار',
                'data' => ['order_id' => $order->id, 'type' => 'order_rejected'],
                'is_read' => false,
            ]);
        }

        ActivityLog::log(auth()->user(), 'order_merchant_approval_rejected', "تم رفض طلب التاجر #{$item->id} للطلب #{$item->order_id}", 'order_merchant_approval', $item->id);

        return redirect()->route('admin.order-merchant-approvals.show', $item->id)
            ->with('success', 'تم الرفض وإلغاء الطلب بنجاح');
    }

    /**
     * الحصول على حالات الموافقة لطلب معين (API)
     */
    public function getForOrder($orderId)
    {
        $approvals = OrderMerchantApproval::with(['merchantStore', 'approvedBy'])
                    ->where('order_id', $orderId)
                    ->get();
                    
        return response()->json($approvals);
    }
}