<?php

namespace App\Http\Controllers;

use App\Models\MemberModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;

class MemberController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    public function index()
    {
        $MemberList = MemberModel::orderByDesc('member_id')->paginate(10);
        return view('members.list', compact('MemberList'));
    }

    public function adding()
    {
        return view('members.create');
    }

    public function create(Request $req)
    {
        $data = $req->validate([
            'member_username' => 'required|email|max:200|unique:tbl_member,member_username',
            'member_name'     => 'required|string|min:3|max:200',
        ]);

        try {
            MemberModel::create([
                'member_username' => $data['member_username'],
                'member_name'     => $data['member_name'],
            ]);

            Alert::success('Insert Successfully', 'No password is used in this system');
            return redirect('/member');
        } catch (\Throwable $e) {
            Alert::error('เกิดข้อผิดพลาด', $e->getMessage());
            return back()->withInput();
        }
    }

    public function edit($id)
    {
        try {
            $m = MemberModel::findOrFail($id);
            return view('members.edit', [
                'member_id'       => $m->member_id,
                'member_name'     => $m->member_name,
                'member_username' => $m->member_username,
            ]);
        } catch (\Throwable $e) {
            Alert::error('ไม่พบข้อมูล', 'สมาชิกนี้ไม่มีอยู่');
            return redirect('/member');
        }
    }

    public function update(Request $req, $id)
    {
        $m = MemberModel::findOrFail($id);

        $data = $req->validate([
            'member_username' => 'required|email|max:200|unique:tbl_member,member_username,' . $m->member_id . ',member_id',
            'member_name'     => 'required|string|min:3|max:200',
        ]);

        try {
            $m->member_username = $data['member_username'];
            $m->member_name     = $data['member_name'];
            $m->save();

            Alert::success('Update Successfully');
            return redirect('/member');
        } catch (\Throwable $e) {
            Alert::error('ไม่สามารถอัปเดตได้', $e->getMessage());
            return back()->withInput();
        }
    }

    public function remove($id)
    {
        try {
            $m = MemberModel::findOrFail($id);
            $m->delete();

            Alert::success('Deleted Successfully');
            return redirect('/member');
        } catch (\Throwable $e) {
            Alert::error('ลบไม่ได้', 'มีข้อมูลที่เกี่ยวข้องหรือข้อจำกัดฐานข้อมูล');
            return back();
        }
    }

    public function reset($id)
    {
        Alert::info('ระบบนี้ไม่ใช้รหัสผ่านแล้ว');
        return redirect('/member');
    }

    public function resetPassword(Request $req, $id)
    {
        Alert::info('ระบบนี้ไม่ใช้รหัสผ่านแล้ว');
        return redirect('/member');
    }
}
