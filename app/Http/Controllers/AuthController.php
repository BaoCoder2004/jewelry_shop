<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Auth\Events\Registered;

class AuthController extends Controller
{
    public function __construct()
    {
        // guard web (user)
        $this->middleware('guest')->only(['showLogin','login','showRegister','register']);
        $this->middleware('auth')->only(['logout','profile','updateProfile']);
    }

    /** Show login form */
    public function showLogin()
    {
        return view('auth.login');
    }

    /** Handle login (guard web) */
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|min:6',
        ]);

        if (Auth::guard('web')->attempt($request->only('email','password'), $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('home')); // mặc định về trang chủ
        }

        return back()->withErrors(['email' => 'Đăng nhập không thành công.'])->withInput();
    }

    /** Show registration form */
    public function showRegister()
    {
        return view('auth.register');
    }

    /** Handle registration -> về trang chủ */
    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'user',
        ]);

        event(new Registered($user));        // gửi email xác thực
        Auth::guard('web')->login($user);    // đăng nhập ngay

        return redirect()->route('home')
            ->with('success', 'Đăng ký thành công. Vui lòng kiểm tra email để xác thực.');
    }

    /** Logout (web guard) */
    public function logout(Request $request)
    {
        Auth::guard('web')->logout();

        // giữ phiên admin nếu có
        $request->session()->regenerate();      // rotate session id
        $request->session()->regenerateToken(); // refresh CSRF

        return redirect()->route('home');
    }

    /** Show user profile */
    public function profile()
    {
        return view('auth.profile', ['user' => Auth::guard('web')->user()]);
    }

    /** Update profile */
    public function updateProfile(Request $request)
    {
        $user = Auth::guard('web')->user();

        $rules = [
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255|unique:users,email,'.$user->id,
            'address' => 'nullable|string|max:500',
            'phone'   => 'nullable|string|max:20',
        ];
        if ($request->filled('password')) {
            $rules['password'] = 'required|string|min:8|confirmed';
        }

        $data = $request->validate($rules);

        $user->name    = $data['name'];
        $user->email   = $data['email'];
        $user->address = $data['address'] ?? $user->address;
        $user->phone   = $data['phone'] ?? $user->phone;

        if (isset($data['password'])) {
            $user->password = Hash::make($data['password']);
        }

        $user->save();

        return back()->with('success','Cập nhật hồ sơ thành công.');
    }
}
