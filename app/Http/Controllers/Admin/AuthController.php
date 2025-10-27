<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        // Đã đăng nhập admin thì chuyển thẳng vào dashboard
        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.dashboard');
        }
        return view('admin.auth.login');
    }

    public function login(Request $request)
    {
        $cred = $request->validate([
            'email'    => ['required','email'],
            'password' => ['required'],
        ]);

        if (! Auth::guard('admin')->attempt($cred, $request->boolean('remember'))) {
            return back()->withErrors(['email' => 'Email hoặc mật khẩu không đúng.'])->withInput();
        }

        // Chỉ cho tài khoản có quyền admin
        $user = Auth::guard('admin')->user();
        $isAdmin = method_exists($user, 'isAdmin')
            ? $user->isAdmin()
            : ($user->role === 'admin' || (int)($user->is_admin ?? 0) === 1);

        if (! $isAdmin) {
            Auth::guard('admin')->logout();
            return back()->withErrors(['email' => 'Tài khoản không có quyền quản trị.'])->withInput();
        }

        // Không đụng tới guard 'web'
        $request->session()->regenerate();

        return redirect()->intended(route('admin.dashboard'));
    }

    public function logout(Request $request)
    {
        // Chỉ đăng xuất guard admin, KHÔNG ảnh hưởng phiên user (web)
        Auth::guard('admin')->logout();

        // Không invalidate toàn bộ session
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}
