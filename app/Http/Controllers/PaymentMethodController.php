<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PaymentMethod;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class PaymentMethodController extends Controller
{
    /**
     * عرض قائمة طرق الدفع
     */
    public function index()
    {
        if (!Gate::allows('view_payment_methods')) abort(403);
        
        $methods = PaymentMethod::withCount(['orders', 'transactions'])
                                ->orderBy('name')
                                ->paginate(15);
        
        return view('admin.payment-methods.index', compact('methods'));
    }

    /**
     * عرض نموذج إضافة طريقة دفع جديدة
     */
    public function create()
    {
        if (!Gate::allows('create_payment_methods')) abort(403);
        
        return view('admin.payment-methods.create');
    }

    /**
     * تخزين طريقة دفع جديدة
     */
    public function store(Request $request)
    {
        if (!Gate::allows('create_payment_methods')) abort(403);
        
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:payment_methods',
            'is_active' => 'boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $method = PaymentMethod::create([
            'name' => $request->name,
            'is_active' => $request->has('is_active'),
        ]);

        ActivityLog::log(auth()->user(), 'payment_method_created', "تم إضافة طريقة دفع جديدة #{$method->id} - {$method->name}", 'payment_method', $method->id);

        return redirect()->route('admin.payment-methods.index')
            ->with('success', 'تم إضافة طريقة الدفع بنجاح');
    }

    /**
     * عرض تفاصيل طريقة الدفع
     */
    public function show($id)
    {
        if (!Gate::allows('view_payment_methods')) abort(403);
        
        $method = PaymentMethod::withCount(['orders', 'transactions'])->findOrFail($id);
        
        $stats = [
            'total_orders' => $method->orders()->count(),
            'total_transactions' => $method->transactions()->count(),
            'total_amount' => $method->transactions()->where('status', 'ناجحة')->sum('amount'),
        ];
        
        return view('admin.payment-methods.show', compact('method', 'stats'));
    }

    /**
     * عرض نموذج تعديل طريقة الدفع
     */
    public function edit($id)
    {
        if (!Gate::allows('manage_payment_methods')) abort(403);
        
        $method = PaymentMethod::findOrFail($id);
        return view('admin.payment-methods.edit', compact('method'));
    }

    /**
     * تحديث طريقة الدفع
     */
    public function update(Request $request, $id)
    {
        if (!Gate::allows('manage_payment_methods')) abort(403);
        
        $method = PaymentMethod::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:payment_methods,name,' . $id,
            'is_active' => 'boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $method->update([
            'name' => $request->name,
            'is_active' => $request->has('is_active'),
        ]);

        ActivityLog::log(auth()->user(), 'payment_method_updated', "تم تحديث طريقة الدفع #{$method->id} - {$method->name}", 'payment_method', $method->id);

        return redirect()->route('admin.payment-methods.index')
            ->with('success', 'تم تحديث طريقة الدفع بنجاح');
    }

    /**
     * حذف طريقة الدفع
     */
    public function destroy($id)
    {
        if (!Gate::allows('manage_payment_methods')) abort(403);
        
        $method = PaymentMethod::findOrFail($id);
        
        if ($method->orders()->count() > 0) {
            return redirect()->back()
                ->with('error', 'لا يمكن حذف طريقة الدفع لوجود طلبات مرتبطة بها');
        }
        
        $methodName = $method->name;
        $method->delete();

        ActivityLog::log(auth()->user(), 'payment_method_deleted', "تم حذف طريقة الدفع #{$method->id} - {$methodName}", 'payment_method', $method->id);

        return redirect()->route('admin.payment-methods.index')
            ->with('success', 'تم حذف طريقة الدفع بنجاح');
    }

    /**
     * تبديل حالة طريقة الدفع (تفعيل/تعطيل)
     */
    public function toggleStatus($id)
    {
        if (!Gate::allows('manage_payment_methods')) abort(403);
        
        $method = PaymentMethod::findOrFail($id);
        $method->is_active = !$method->is_active;
        $method->save();

        $status = $method->is_active ? 'تفعيل' : 'تعطيل';
        
        ActivityLog::log(auth()->user(), 'payment_method_toggled', "تم {$status} طريقة الدفع #{$method->id} - {$method->name}", 'payment_method', $method->id);
        
        return redirect()->back()
            ->with('success', "تم {$status} طريقة الدفع بنجاح");
    }

    /**
     * الحصول على طرق الدفع النشطة (API)
     */
    public function getActiveMethods()
    {
        $methods = PaymentMethod::where('is_active', true)->get();
        
        return response()->json($methods);
    }
}