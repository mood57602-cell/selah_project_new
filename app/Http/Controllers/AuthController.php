<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;
use App\Models\User;
use App\Models\ActivityLog;

class AuthController extends Controller
{
    /**
     * عرض صفحة تسجيل الدخول
     */
    public function showLoginForm()
    {
        return view('admin.auth.login');
    }

    /**
     * معالجة طلب تسجيل الدخول
     */
    public function login(Request $request)
    {
        // التحقق من صحة البيانات المدخلة
        $request->validate([
            'login' => 'required|string',
            'password' => 'required|string',
        ]);

        // تحديد ما إذا كان المدخل بريد إلكتروني أو هاتف
        $field = filter_var($request->login, FILTER_VALIDATE_EMAIL) ? 'email' : 'phone';

        $credentials = [
            $field => $request->login,
            'password' => $request->password,
        ];

        // محاولة تسجيل الدخول
        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            
            $user->last_activity = now();
            $user->is_online = true;
            $user->save();
            // التحقق من صلاحية المستخدم (مدير أو دعم فقط)
            if (!in_array($user->role, ['مدير', 'دعم'])) {
                Auth::logout();
                return back()->withErrors([
                    'login' => 'ليس لديك صلاحية الدخول للوحة التحكم',
                ]);
            }

            // التحقق من نشاط الحساب
            if (!$user->is_active) {
                Auth::logout();
                return back()->withErrors([
                    'login' => 'الحساب غير نشط. الرجاء التواصل مع الإدارة',
                ]);
            }

            // تسجيل نشاط تسجيل الدخول
            ActivityLog::log($user, 'login', 'تسجيل دخول إلى لوحة التحكم', 'user', $user->id, [
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent()
            ]);

            // توجيه المستخدم إلى لوحة التحكم
            return redirect()->intended(route('admin.dashboard'));
        }

        // فشل تسجيل الدخول
        return back()->withErrors([
            'login' => 'بيانات الدخول غير صحيحة',
        ]);
    }

    /**
     * تسجيل الخروج
     */
    public function logout(Request $request)
    {
        $user = Auth::user();
            
            
    
        // تسجيل نشاط تسجيل الخروج
        if ($user) {
            $user->is_online = false;
            $user->save();
            ActivityLog::log($user, 'logout', 'تسجيل خروج من لوحة التحكم', 'user', $user->id);
        }
        
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')->with('success', 'تم تسجيل الخروج بنجاح');
    }

    /**
     * عرض صفحة نسيت كلمة المرور
     */
    public function forgotPassword()
    {
        return view('admin.auth.forgot-password');
    }

    /**
     * إرسال رابط إعادة تعيين كلمة المرور
     */
    public function sendResetLink(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ]);

        $user = User::where('email', $request->email)
                    ->whereIn('role', ['مدير', 'دعم'])
                    ->first();

        if (!$user) {
            return back()->withErrors([
                'email' => 'لا يوجد حساب مسؤول بهذا البريد الإلكتروني',
            ]);
        }

        $status = Password::sendResetLink(
            $request->only('email')
        );

        return $status === Password::RESET_LINK_SENT
            ? back()->with('success', 'تم إرسال رابط إعادة تعيين كلمة المرور إلى بريدك الإلكتروني')
            : back()->withErrors(['email' => 'حدث خطأ، حاول مرة أخرى']);
    }

    /**
     * الحصول على إعدادات الوضع الليلي للمستخدم
     */
    public function getDarkModePreference(Request $request)
    {
        $darkMode = $request->cookie('dark_mode', 'false');
        return response()->json(['dark_mode' => $darkMode === 'true']);
    }

    /**
     * حفظ تفضيل الوضع الليلي
     */
    public function setDarkModePreference(Request $request)
    {
        $darkMode = $request->input('dark_mode', false);
        return response()->json(['success' => true])
                         ->cookie('dark_mode', $darkMode ? 'true' : 'false', 60 * 24 * 365);
    }
}