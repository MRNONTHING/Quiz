<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showAdminLogin()
    {
        return view('admin.login');
    }

    public function showSuperLogin()
    {
        return view('super.login');
    }

    public function AdminLogin(Request $request)
    {
        return $this->attemptRoleLogin($request, 'admin', 'admin.dashboard');
    }

    public function superLogin(Request $request)
    {
        return $this->attemptRoleLogin($request, 'super_admin', 'super.dashboard');
    }

    // public function login(Request $request)
    // {
    //     $credentials = $request->validate([
    //         'username' => ['required', 'string'],
    //         'password' => ['required', 'string'],
    //     ]);

    //     if (Auth::attempt($credentials)) {
    //         $request->session()->regenerate();

    //         return auth()->user()->role === 'super_admin'
    //             ? redirect()->route('super.dashboard')
    //             : redirect()->route('admin.dashboard');
    //     }

    //     return back()->withErrors(['username' => 'نام کاربری یا رمز عبور اشتباه است.']);
    // }

    private function attemptRoleLogin(Request $request, string $requiredRole, string $redirectRoute)
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::attempt($credentials)) {
            if (auth()->user()->role !== $requiredRole) {
                $currentLocale = session('locale', 'fa');
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                session(['locale' => $currentLocale]);

                return back()->withErrors(['username' => __('این حساب کاربری مجوز ورود به این پنل را ندارد.')]);
            }

            $request->session()->regenerate();
            return redirect()->route($redirectRoute);
        }

        return back()->withErrors(['username' => __('نام کاربری یا رمز عبور اشتباه است.')]);
    }

    public function logout(Request $request)
{
    $isSuper = auth()->check() && auth()->user()->role === 'super_admin';
    $currentLocale = session('locale', 'fa');

    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    session(['locale' => $currentLocale]);

    return redirect()->route($isSuper ? 'super.login' : 'admin.login');
}


}
