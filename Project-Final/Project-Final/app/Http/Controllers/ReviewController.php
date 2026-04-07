<?php
 
namespace App\Http\Controllers;
 
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Schema;
use RealRashid\SweetAlert\Facades\Alert; // ✅ เพิ่มเพื่อใช้ SweetAlert
use App\Models\RestaurantModel;
use App\Models\MemberModel;
use App\Models\ReviewModel;
 
class ReviewController extends Controller
{
    /* ==================== Reviews (Frontend per restaurant) ==================== */
 
    // หน้ารีวิวรายร้าน
    public function show($id)
    {
        $restaurant = RestaurantModel::findOrFail($id);
 
        // หมายเหตุ: FK ร้านใน tbl_review โปรเจกต์นี้ใช้คอลัมน์ 'id'
        // ถ้าของคุณใช้ 'restaurant_id' ให้แก้ where('restaurant_id', $id)
        $reviews = ReviewModel::with(['member', 'restaurant'])
            ->where('id', $id)
            ->orderByDesc('review_id')
            ->paginate(10);
 
        $summary = [
            'count' => ReviewModel::where('id', $id)->count(),
            'avg'   => round((float) ReviewModel::where('id', $id)->avg('review_rating'), 2),
        ];
 
        return view('restaurants.review_show', compact('restaurant', 'reviews', 'summary'));
    }
 
    // หน้าเริ่มรีวิวรายร้าน (กรอก Gmail + ชื่อ)
    public function startReview($id)
    {
        $restaurant = RestaurantModel::findOrFail($id);
        return view('restaurants.reviews_start', compact('restaurant'));
    }
 
    // รับข้อมูลเริ่มรีวิว -> สร้าง/หา member (no password) -> เก็บ session
    public function startReviewStore(Request $req, $id)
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
 
        $hasPwdCol = Schema::hasColumn((new MemberModel)->getTable(), 'member_password');
        if ($m && $hasPwdCol && !empty($m->member_password)) {
            return back()->withErrors([
                'member_username' => 'อีเมลนี้ถูกใช้งานแบบล็อกอินอยู่ โปรดเข้าสู่ระบบ',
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
            'review_member_id' => $m->member_id,
            'review_name'      => $m->member_name,
            'review_username'  => $m->member_username,
        ]);
 
        return redirect()->route('review.show', $id)->with('ok', 'เริ่มเขียนรีวิวได้เลย');
    }
 
    /* ==================== Reviews Center (Frontend) ==================== */
 
    public function reviewsIndex()
    {
        Paginator::useBootstrap();
 
        $reviews = ReviewModel::with(['member', 'restaurant'])
            ->orderByDesc('review_id')
            ->paginate(20);
 
        $restaurantOptions = RestaurantModel::select('id', 'restaurant_name')
            ->orderBy('restaurant_name')->get();
 
        return view('reviews.index', compact('reviews', 'restaurantOptions'));
    }
 
    // ลงทะเบียนแบบเร็วบนหน้า /reviews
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
 
        $hasPwdCol = Schema::hasColumn((new MemberModel)->getTable(), 'member_password');
        if ($m && $hasPwdCol && !empty($m->member_password)) {
            return back()->withErrors([
                'member_username' => 'อีเมลนี้ถูกใช้งานแบบล็อกอินอยู่ โปรดเข้าสู่ระบบ',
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
 
        return back()->with('ok', 'ลงทะเบียนเรียบร้อย เริ่มรีวิวได้เลย');
    }
 
    public function frontLogout(Request $req)
    {
        $req->session()->forget(['front_member_id', 'front_name', 'front_email']);
        return back()->with('ok', 'ออกจากระบบแล้ว');
    }
 
    // ส่งรีวิวจากหน้า /reviews (ต้องลงทะเบียนแบบ no-pass แล้ว)
    public function frontStoreReview(Request $req)
    {
        abort_unless($req->session()->has('front_member_id'), 403);
 
        $data = $req->validate([
            'restaurant_id'  => [
                'required','integer',
                Rule::exists(
                    (new RestaurantModel)->getTable(),
                    (new RestaurantModel)->getKeyName()
                ),
            ],
            'review_rating'  => 'required|integer|min:1|max:5',
            'review_comment' => 'required|string|min:5',
        ]);
 
        ReviewModel::create([
            'id'             => (int) $data['restaurant_id'], // ถ้า FK จริงชื่อ restaurant_id ให้แก้คอลัมน์ตรงนี้
            'member_id'      => (int) session('front_member_id'),
            'review_rating'  => (int) $data['review_rating'],
            'review_comment' => strip_tags($data['review_comment']),
        ]);
 
        return back()->with('ok', 'ขอบคุณสำหรับรีวิว!');
    }
 
    /* ==================== Reviews Backoffice Page ==================== */
 
    public function adminReviews()
    {
        Paginator::useBootstrap();
 
        $reviews = ReviewModel::with(['member', 'restaurant'])
            ->orderByDesc('review_id')
            ->paginate(20);
 
        return view('reviews.list', compact('reviews'));
    }
 
    /* ==================== Delete review (แบบเดียวกับที่จำ) ==================== */
 
    public function reviewRemove($id)
    {
        try {
            $r = ReviewModel::find($id);
            if (!$r) {
                Alert::error('Review not found.');
                return back();
            }
 
            $r->delete();
 
            Alert::success('Delete Successfully');
            return back();
 
        } catch (\Throwable $e) {
            Alert::error('เกิดข้อผิดพลาด: ' . $e->getMessage());
            return back();
        }
    }
}