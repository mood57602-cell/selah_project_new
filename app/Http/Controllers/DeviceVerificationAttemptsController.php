<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DeviceVerificationAttempt;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Auth;

class DeviceVerificationAttemptsController extends Controller
{
    /**
     * عرض قائمة محاولات تحقق الأجهزة
     */
    public function index(Request $request)
    {
        if (!Gate::allows('view_device_verifications')) abort(403);
        
        $query = DeviceVerificationAttempt::with('user')->orderBy('created_at', 'desc');
        
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }
        
        if ($request->filled('device_id')) {
            $query->where('device_id', 'like', '%' . $request->device_id . '%');
        }
        
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        $items = $query->paginate(25);
        
        return view('admin.device_verification_attempts.index', compact('items'));
    }

    /**
     * عرض تفاصيل محاولة التحقق
     */
    public function show($id)
    {
        if (!Gate::allows('view_device_verifications')) abort(403);
        
        $item = DeviceVerificationAttempt::with('user')->findOrFail($id);
        return view('admin.device_verification_attempts.show', compact('item'));
    }

    /**
     * حظر محاولة التحقق
     */
    public function block(Request $request, $id)
    {
        if (!Gate::allows('manage_device_verifications')) abort(403);
        
        $item = DeviceVerificationAttempt::findOrFail($id);
        $item->status = 'blocked';
        $item->save();
        
        ActivityLog::log(auth()->user(), 'device_verification_blocked', "تم حظر محاولة تحقق الجهاز #{$item->id} - {$item->device_id}", 'device_verification', $item->id);
        
        return redirect()->route('admin.device-verification-attempts.show', $item->id)
            ->with('success', 'تم حظر المحاولة بنجاح');
    }

    /**
     * الموافقة على الجهاز تلقائياً (API)
     */
    public function approve($id)
    {
        if (!Gate::allows('manage_device_verifications')) abort(403);
        
        $item = DeviceVerificationAttempt::findOrFail($id);
        
        if ($item->user) {
            $device = $item->user->devices()->firstOrCreate(
                ['device_id' => $item->device_id],
                ['device_name' => $item->device_name]
            );
            $device->approve(auth()->id());
        }
        
        $item->status = 'verified';
        $item->verified_at = now();
        $item->save();
        
        ActivityLog::log(auth()->user(), 'device_verification_approved', "تمت الموافقة على جهاز {$item->device_id} للمستخدم #{$item->user_id}", 'device_verification', $item->id);
        
        return redirect()->back()->with('success', 'تمت الموافقة على الجهاز بنجاح');
    }
}