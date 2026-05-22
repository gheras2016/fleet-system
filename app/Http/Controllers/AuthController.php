<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    /**
     * 🔹 عرض صفحة تسجيل الدخول
     */
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * 🔹 تنفيذ تسجيل الدخول
     * - التحقق من البيانات
     * - محاولة تسجيل الدخول
     * - إعادة التوجيه حسب الدور
     * - إجبار تغيير كلمة المرور لأول مرة
     */
    public function login(Request $request)
    {
        // ✅ التحقق من صحة البيانات
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|min:4',
        ], [
            'email.required'    => 'يرجى إدخال البريد الإلكتروني',
            'email.email'       => 'صيغة البريد الإلكتروني غير صحيحة',
            'password.required' => 'يرجى إدخال كلمة المرور',
            'password.min'      => 'كلمة المرور يجب أن تكون 4 أحرف على الأقل',
        ]);

        // 🔐 محاولة تسجيل الدخول
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {

            // 🔄 تجديد السيشن لمنع مشاكل 419
            $request->session()->regenerate();

            // 🔥 إذا كانت أول مرة يدخل فيها المستخدم → يجبر على تغيير كلمة المرور
            if (auth()->user()->remember_token === null) {
                return redirect()->route('password.force');
            }

            // 🎯 إعادة التوجيه حسب الدور
            $role = auth()->user()->role;

            // 🔥 الموظف → يذهب مباشرة إلى صفحة الغياب
            if ($role === 'employee') {
                return redirect()->route('attendance.dashboard');
            }

            // 🔥 الأدمن والمشرف → يذهبون للداشبورد
            return redirect()->route('dashboard');
        }

        // ❌ في حالة فشل تسجيل الدخول
        return back()
            ->with('error', 'بيانات الدخول غير صحيحة')
            ->withInput();
    }

    /**
     * 🔹 تسجيل الخروج
     * - حذف الجلسة
     * - تجديد CSRF Token
     */
    public function logout(Request $request)
    {
        Auth::logout();

        // ❌ إلغاء الجلسة القديمة
        $request->session()->invalidate();

        // 🔄 تجديد التوكن لمنع 419
        $request->session()->regenerateToken();

        return redirect('/login');
    }

    /**
     * 🔹 صفحة إجبار تغيير كلمة المرور لأول مرة
     */
    public function forcePassword()
    {
        return view('auth.force-password');
    }

    /**
     * 🔹 تنفيذ تغيير كلمة المرور لأول مرة
     */
    public function forcePasswordUpdate(Request $request)
    {
        // التحقق من صحة كلمة المرور الجديدة
        $request->validate([
            'password' => 'required|confirmed|min:6',
        ], [
            'password.required' => 'يرجى إدخال كلمة المرور الجديدة',
            'password.confirmed' => 'كلمتا المرور غير متطابقتين',
            'password.min' => 'كلمة المرور يجب أن تكون 6 أحرف على الأقل',
        ]);

        $user = auth()->user();

        // 🔐 تحديث كلمة المرور
        $user->password = bcrypt($request->password);

        // 🔥 وضع علامة أنه غيّر كلمة المرور (لن يجبر مرة أخرى)
        $user->remember_token = Str::random(40);

        $user->save();

        // بعد التغيير → يذهب للداشبورد
        return redirect()->route('dashboard');
    }
}
