<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use RealRashid\SweetAlert\Facades\Alert;
use App\Models\UserModel;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    public function index()
    {
        try {
            Paginator::useBootstrap();
            $UserList = UserModel::orderBy('user_id', 'desc')->paginate(10);
            return view('user.list', compact('UserList'));
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function adding()
    {
        return view('user.create');
    }

    public function create(Request $request)
    {
        // messages
        $messages = [
            'user_username.required' => 'กรุณากรอกข้อมูล',
            'user_username.email'    => 'รูปแบบอีเมลไม่ถูกต้อง',
            'user_username.unique'   => 'อีเมลนี้ถูกใช้แล้ว',

            'user_password.required' => 'กรุณากรอกรหัสผ่าน',
            'user_password.min'      => 'กรอกข้อมูลขั้นต่ำ :min ตัว',

            'user_name.required'     => 'กรุณากรอกชื่อ',
            'user_name.min'          => 'กรอกข้อมูลขั้นต่ำ :min ตัว',

            // PHONE
            'user_phone.required'    => 'กรุณากรอกเบอร์โทร',
            'user_phone.digits'      => 'ต้องมีจำนวน 10 หลัก',
            'user_phone.unique'      => 'เบอร์โทรนี้ถูกใช้แล้ว',
        ];

        // rules
        $validator = Validator::make($request->all(), [
            'user_username' => 'required|email|unique:tbl_user,user_username',
            'user_password' => 'required|string|min:3',
            'user_name'     => 'required|string|min:3',
            'user_phone'    => 'required|digits:10|unique:tbl_user,user_phone',
        ], $messages);

        if ($validator->fails()) {
            return redirect('user/adding')
                ->withErrors($validator)
                ->withInput();
        }

        try {
            UserModel::create([
                'user_name'     => strip_tags($request->input('user_name')),
                'user_username' => strip_tags($request->input('user_username')),
                'user_password' => bcrypt($request->input('user_password')),
                'user_phone'    => strip_tags($request->input('user_phone')),
                // 'dateCreate'  => now(), // ถ้าไม่มี DEFAULT CURRENT_TIMESTAMP ให้เปิดบรรทัดนี้
            ]);

            Alert::success('Insert Successfully');
            return redirect('/user');
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function edit($id)
    {
        try {
            $user = UserModel::findOrFail($id);

            $user_id       = $user->user_id;
            $user_name     = $user->user_name;
            $user_username = $user->user_username;
            $user_phone    = $user->user_phone;

            return view('user.edit', compact('user_id', 'user_name', 'user_username', 'user_phone'));
        } catch (\Exception $e) {
            return view('errors.404');
        }
    }

    public function update($id, Request $request)
    {
        $messages = [
            'user_name.required'     => 'กรุณากรอกชื่อ',
            'user_name.min'          => 'กรอกข้อมูลขั้นต่ำ :min ตัว',

            'user_phone.required'    => 'กรุณากรอกเบอร์โทร',
            'user_phone.digits'      => 'ต้องมีจำนวน 10 หลัก',
            'user_phone.unique'      => 'เบอร์โทรนี้ถูกใช้แล้ว',

            'user_username.required' => 'กรุณากรอกอีเมล',
            'user_username.email'    => 'รูปแบบอีเมลไม่ถูกต้อง',
            'user_username.unique'   => 'อีเมลนี้ถูกใช้แล้ว',
        ];

        $validator = Validator::make($request->all(), [
            'user_name' => [
                'required',
                'string',
                'min:3',
            ],
            'user_phone' => [
                'required',
                'digits:10',
                Rule::unique('tbl_user', 'user_phone')->ignore($id, 'user_id'),
            ],
            'user_username' => [
                'required',
                'email',
                Rule::unique('tbl_user', 'user_username')->ignore($id, 'user_id'),
            ],
        ], $messages);

        if ($validator->fails()) {
            return redirect('user/' . $id)
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $user = UserModel::findOrFail($id);
            $user->update([
                'user_name'     => strip_tags($request->input('user_name')),
                'user_phone'    => strip_tags($request->input('user_phone')),
                'user_username' => strip_tags($request->input('user_username')),
            ]);

            Alert::success('Update Successfully');
            return redirect('/user');
        } catch (\Exception $e) {
            return view('errors.404');
        }
    }

    public function remove($id)
    {
        try {
            $user = UserModel::findOrFail($id);
            $user->delete();
            Alert::success('Deleted Successfully');
            return redirect('/user');
        } catch (\Exception $e) {
            return view('errors.404');
        }
    }

    public function reset($id)
    {
        try {
            $user = UserModel::findOrFail($id);

            $user_id       = $user->user_id;
            $user_name     = $user->user_name;
            $user_username = $user->user_username;

            return view('user.editPassword', compact('user_id', 'user_name', 'user_username'));
        } catch (\Exception $e) {
            return view('errors.404');
        }
    }

    public function resetPassword($id, Request $request)
    {
        $messages = [
            'password.required'              => 'กรุณากรอกรหัสผ่าน',
            'password.min'                   => 'กรอกข้อมูลขั้นต่ำ :min ตัวอักษร',
            'password.confirmed'             => 'รหัสผ่านไม่ตรงกัน',
            'password_confirmation.required' => 'กรุณากรอกยืนยันรหัสผ่าน',
            'password_confirmation.min'      => 'กรอกข้อมูลขั้นต่ำ :min ตัว',
        ];

        $validator = Validator::make($request->all(), [
            'password'              => 'required|string|min:3|confirmed',
            'password_confirmation' => 'required|string|min:3',
        ], $messages);

        if ($validator->fails()) {
            return redirect('user/reset/' . $id)
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $user = UserModel::findOrFail($id);
            $user->update([
                'user_password' => bcrypt($request->input('password')),
            ]);

            Alert::success('Reset Successfully');
            return redirect('/user');
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
