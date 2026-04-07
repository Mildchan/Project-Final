<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Models\RestaurantModel;
use App\Models\ReviewModel;
use App\Models\MemberModel;

class HomeController extends Controller
{
    
    public function index(Request $request){
        Paginator::useBootstrap();

        $category = $request->query('category');
        $sort     = strtolower($request->query('sort', '')); // '' | 'asc' | 'desc'

        $query = RestaurantModel::query();

        // Filter: category
        if (!empty($category)) {
            if ($category === 'บุฟเฟต์') {
                $query->where('category', 'บุฟเฟต์');
            } elseif ($category === 'ตามสั่ง') {
                $query->where('category', 'ตามสั่ง');
            }
        }

        // restaurant_price asc/desc
        if (in_array($sort, ['asc','desc'], true)) {
            $query->orderBy('restaurant_price', $sort);
        } else {
            $query->orderBy('id','desc');
        }

        $restaurants = $query->paginate(8)->withQueryString();

        // รีวิวล่าสุด
        $latestReviews = ReviewModel::with(['member','restaurant'])
                            ->orderByDesc('review_id')
                            ->limit(10)
                            ->get();

        // Counter
        DB::table('tbl_counter')->insert([
            'c_date' => now()
        ]);

        return view('home.product_index', compact('restaurants','latestReviews'));
    }

    /**
     * หน้า Detail
     */
    public function detail($id)
    {
        try {
            $restaurant = RestaurantModel::findOrFail($id);
            return view('home.product_detail', compact('restaurant'));
        } catch (\Exception $e) {
            return view('errors.404');
        }
    }

    public function searchProduct(Request $request)
    {
        Paginator::useBootstrap();

        $keyword  = $request->keyword;
        $category = $request->query('category');
        $sort     = strtolower($request->query('sort', ''));

        $query = RestaurantModel::query();

        if (!empty($keyword)) {
            $kw = trim($keyword);
            $query->where(function($q) use ($kw){
                $q->where('restaurant_name','like',"%{$kw}%")
                  ->orWhere('restaurant_detail','like',"%{$kw}%");
            });
        }

        if (!empty($category)) {
            if ($category === 'บุฟเฟต์') {
                $query->where('category', 'บุฟเฟต์');
            } elseif ($category === 'ตามสั่ง') {
                $query->where('category', 'ตามสั่ง');
            }
        }

        if (in_array($sort, ['asc','desc'], true)) {
            $query->orderBy('restaurant_price', $sort);
        } else {
            $query->orderBy('id','desc');
        }

        $restaurants = $query->paginate(8)->withQueryString();

        return view('home.product_index', compact('restaurants','keyword'));
    }

    // -------- Front member (register / logout) – ไม่ใช้รหัสผ่าน --------

    public function frontRegister(Request $req)
    {
        $data = $req->validate([
            'member_username' => ['required','email','max:200','regex:/@gmail\.com$/i'],
            'member_name'     => 'required|string|min:2|max:200',
        ], [
            'member_username.regex' => 'กรุณาใช้อีเมล Gmail (@gmail.com) เท่านั้น',
        ]);

        $email = strtolower(trim($data['member_username']));
        $name  = strip_tags($data['member_name']);

        $m = MemberModel::where('member_username', $email)->first();

        // เช็คคอลัมน์ member_password แบบปลอดภัย
        $hasPwdCol = Schema::hasColumn((new MemberModel)->getTable(), 'member_password');
        if ($m && $hasPwdCol && !empty($m->member_password)) {
            return back()->withErrors([
                'member_username' => 'อีเมลนี้ผูกกับบัญชีที่ต้องล็อกอินอยู่ โปรดเข้าสู่ระบบ',
            ])->withInput();
        }

        if (!$m) {
            $m = MemberModel::create([
                'member_username' => $email,
                'member_name'     => $name,
            ]);
        } elseif ($m->member_name !== $name) {
            $m->member_name = $name;
            $m->save();
        }

        session([
            'front_member_id' => $m->member_id,
            'front_name'      => $m->member_name,
            'front_email'     => $m->member_username,
        ]);

        return redirect()->route('reviews.index')->with('ok', 'ลงทะเบียนสำเร็จ! ส่งรีวิวได้เลย');
    }

    public function frontLogout(Request $req)
    {
        $req->session()->forget(['front_member_id','front_name','front_email']);
        return back()->with('ok','ออกจากระบบแล้ว');
    }
}

