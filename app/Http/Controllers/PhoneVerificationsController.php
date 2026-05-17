<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PhoneVerification;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Auth;

class PhoneVerificationsController extends Controller
{
    /**
     * عرض قائمة طلبات تحقق الهاتف
     */
    public function index(Request $request)
    {
        if (!Gate::allows('view_phone_verifications')) abort(403);

        $query = PhoneVerification::query()->orderBy('created_at', 'desc');
        
        if ($request->filled('phone')) {
            $query->where('phone', 'like', '%' . $request->phone . '%');
        }
        
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        $verifications = $query->paginate(25);
        
        return view('admin.phone_verifications.index', compact('verifications'));
    }

    /**
     * عرض تفاصيل طلب التحقق
     */
    public function show($id)
    {
        if (!Gate::allows('view_phone_verifications')) abort(403);
        
        $v = PhoneVerification::findOrFail($id);
        return view('admin.phone_verifications.show', compact('v'));
    }

    /**
     * تأكيد التحقق يدوياً
     */
    public function verify(Request $request, $id)
    {
        if (!Gate::allows('manage_phone_verifications')) abort(403);
        
        $v = PhoneVerification::findOrFail($id);
        $v->markAsVerified();
        
        ActivityLog::log(auth()->user(), 'phone_verification_verified', "تم تأكيد تحقق الهاتف #{$v->id} - {$v->phone}", 'phone_verification', $v->id);
        
        return redirect()->route('admin.phone-verifications.show', $v->id)
            ->with('success', 'تم تأكيد التحقق بنجاح');
    }

    /**
     * حظر طلب التحقق
     */
    public function block(Request $request, $id)
    {
        if (!Gate::allows('manage_phone_verifications')) abort(403);
        
        $v = PhoneVerification::findOrFail($id);
        $v->status = 'blocked';
        $v->save();
        
        ActivityLog::log(auth()->user(), 'phone_verification_blocked', "تم حظر طلب تحقق الهاتف #{$v->id} - {$v->phone}", 'phone_verification', $v->id);
        
        return redirect()->route('admin.phone-verifications.show', $v->id)
            ->with('success', 'تم حظر طلب التحقق');
    }

    /**
     * إعادة إرسال رمز التحقق (API)
     */
    public function resendCode($id)
    {
        if (!Gate::allows('manage_phone_verifications')) abort(403);
        
        $v = PhoneVerification::findOrFail($id);
        
        if ($v->status === 'blocked') {
            return redirect()->back()->with('error', 'لا يمكن إعادة الإرسال، الطلب محظور');
        }
        
        // تحديث الرمز
        $v->code = PhoneVerification::generateCode();
        $v->expires_at = now()->addMinutes(5);
        $v->attempts = 0;
        $v->save();
        
        // هنا يمكن إضافة إرسال SMS فعلي
        
        ActivityLog::log(auth()->user(), 'phone_verification_resend', "تم إعادة إرسال رمز التحقق للهاتف {$v->phone}", 'phone_verification', $v->id);
        
        return redirect()->back()->with('success', 'تم إعادة إرسال رمز التحقق بنجاح');
    }
}