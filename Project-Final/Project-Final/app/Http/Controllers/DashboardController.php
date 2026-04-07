<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use App\Models\RestaurantModel;
use App\Models\UserModel;
use App\Models\CounterModel;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        try {
            // ===== Metrics หลัก =====
            $countRestaurant = RestaurantModel::count();
            $countUser       = UserModel::count();
            $countView       = CounterModel::count();

            $countReview = DB::table('tbl_review')->count();

            // ===== สถิติ 12 เดือนล่าสุด (เข้าชม) =====
            // ใช้ YEAR/MONTH เพื่อ sort ถูกต้อง 100%
            $monthlyVisits = DB::table('tbl_counter')
                ->selectRaw('YEAR(c_date) as yy, MONTH(c_date) as mm, DATE_FORMAT(c_date, "%M-%Y") as ym, COUNT(*) as total')
                ->groupBy('yy', 'mm', 'ym')
                ->orderBy('yy', 'desc')
                ->orderBy('mm', 'desc')
                ->limit(12)
                ->get();

            $label = $monthlyVisits->pluck('ym')->toArray();
            $data  = $monthlyVisits->pluck('total')->toArray();

            return view('dashboard.index', [
                'countReview'    => $countReview,  
                'countRestaurant' => $countRestaurant,
                'countUser'       => $countUser,
                'countView'       => $countView,
                'label'           => $label,
                'data'            => $data,
            ]);

        } catch (\Exception $e) {
            // \Log::error('Dashboard error: '.$e->getMessage());
            return view('errors.404');
        }
    }
}
