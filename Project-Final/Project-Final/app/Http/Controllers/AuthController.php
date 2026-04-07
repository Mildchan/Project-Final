<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // หน้า login
    public function index()
    {
        if (Auth::check()) {
            return redirect()->intended('/dashboard');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'user_username' => 'required|string|max:200',
            'user_password' => 'required|string|min:3',
        ],[
            'user_username.required' => 'กรุณากรอกชื่อผู้ใช้',
            'user_password.required' => 'กรุณากรอกรหัสผ่าน',
            'user_password.min'      => 'กรอกข้อมูลขั้นต่ำ :min ตัว',
        ]);

        $ok = Auth::attempt([
            'user_username' => $request->input('user_username'),
            'password'      => $request->input('user_password'),
        ]);

        if ($ok) {
            $request->session()->regenerate();

            session([
                'user_id'   => Auth::user()->user_id,
                'user_name' => Auth::user()->user_name,
            ]);

            return redirect()->intended('/dashboard');
        }

        return back()->withErrors([
            'user_username' => 'ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง',
        ])->onlyInput('user_username');
    }

    public function logout(Request $request)
    {
        Auth::logout();                    
        $request->session()->invalidate(); 
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}
