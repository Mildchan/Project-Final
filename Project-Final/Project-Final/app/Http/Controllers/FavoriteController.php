<?php
 
namespace App\Http\Controllers;
 
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Database\QueryException;
use RealRashid\SweetAlert\Facades\Alert; 
use App\Models\FavoriteModel;
use App\Models\RestaurantModel;
 
class FavoriteController extends Controller
{
    public function index()
    {
        Paginator::useBootstrap();
        $memberId = session('front_member_id') ?? session('member_id');
        if (!$memberId) {
            return view('favorites.index'); 
        }
 
        $favTable  = (new FavoriteModel)->getTable();  
        $restModel = new RestaurantModel;
        $restTable = $restModel->getTable();            
        $restPK    = $restModel->getKeyName();          
 
        $favorites = RestaurantModel::select(
                "$restTable.*",
                "$favTable.favorite_id",
                "$favTable.created_at as favorited_at"
            )
            ->join($favTable, "$favTable.restaurant_id", '=', "$restTable.$restPK")
            ->where("$favTable.member_id", $memberId)
            ->orderByDesc("$favTable.favorite_id")
            ->paginate(12);
 
        return view('favorites.index', compact('favorites')); // <- frontend layout
    }
    public function toggle(Request $request, $restaurantId)
    {
        $memberId = session('front_member_id') ?? session('member_id');
 
        if (!$memberId) {
            return redirect()->route('favorites.index')
                ->withErrors(['auth' => 'กรุณาลงทะเบียนก่อน']);
        }
        $restaurant = RestaurantModel::find($restaurantId);
        if (!$restaurant) {
            return back()->withErrors(['favorite' => 'ไม่พบร้านที่ต้องการบันทึกรายการโปรด']);
        }
        // toggle
        $row = FavoriteModel::where('member_id', $memberId)
            ->where('restaurant_id', $restaurantId)
            ->first();
 
        if ($row) {
            $row->delete();
            $state = 'removed';
            $msg   = 'เอาออกจากร้านโปรดแล้ว';
            $type  = 'warning'; 
        } else {
            try {
                FavoriteModel::firstOrCreate([
                    'member_id'     => (int) $memberId,
                    'restaurant_id' => (int) $restaurantId,
                ]);
            } catch (QueryException $e) {
            }
            $state = 'added';
            $msg   = 'เพิ่มร้านโปรดแล้ว';
            $type  = 'success'; 
        }
        $redirect = url()->previous() ?: route('favorites.index');
 
        return redirect($redirect)->with([
            'flash_message'   => $msg,           
            'flash_type'      => $type,          
            'fav_state'       => $state,
            'fav_restaurant'  => (int) $restaurantId,
        ]);
    }
 
    public function adminIndex()
    {
        Paginator::useBootstrap();
 
        $favorites = FavoriteModel::with(['member','restaurant'])
            ->orderByDesc('favorite_id')
            ->paginate(20);
 
        return view('favorites.list', compact('favorites')); // <- backend layout
    }
 
    public function remove($id)
    {
        try {
            $fav = FavoriteModel::find($id);
            if (!$fav) {
                Alert::error('Favorite not found.');
                return back();
            }
 
            $fav->delete();
 
            Alert::success('Delete Successfully');
            return back();
 
        } catch (\Throwable $e) {
            Alert::error('เกิดข้อผิดพลาด: ' . $e->getMessage());
            return back();
        }
    }
}