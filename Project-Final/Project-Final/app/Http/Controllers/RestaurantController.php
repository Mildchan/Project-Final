<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Support\Facades\Storage;
use Illuminate\Pagination\Paginator;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;
use App\Models\RestaurantModel;

class RestaurantController extends Controller
{
    public function __construct() { $this->middleware('auth'); }

    /* ==================== Restaurant (Backoffice CRUD) ==================== */
    public function index()
    {
        Paginator::useBootstrap();
        $restaurants = RestaurantModel::orderBy('id', 'desc')->paginate(5);
        return view('restaurants.list', compact('restaurants'));
    }

    public function adding()
    {
        return view('restaurants.create');
    }

    public function create(Request $request)
    {
        $messages = [
            'restaurant_name.required'   => 'กรุณากรอกชื่อร้านอาหาร',
            'restaurant_name.min'        => 'ต้องมีอย่างน้อย :min ตัวอักษร',
            'restaurant_detail.required' => 'กรุณากรอกรายละเอียดร้านอาหาร',
            'restaurant_detail.min'      => 'ต้องมีอย่างน้อย :min ตัวอักษร',
            'restaurant_price.required'  => 'ห้ามว่าง',
            'restaurant_price.integer'   => 'ใส่ตัวเลขเท่านั้น',
            'restaurant_price.min'       => 'ขั้นต่ำมากกว่า 1',
            'restaurant_img.mimes'       => 'รองรับ jpeg, png, jpg เท่านั้น !!',
            'restaurant_img.max'         => 'ขนาดไฟล์ไม่เกิน 5MB !!',
            'category.required'          => 'กรุณาเลือกประเภท',
            'category.in'                => 'ประเภทต้องเป็น บุฟเฟต์ หรือ ตามสั่ง',
            'phone.required'             => 'กรุณากรอกเบอร์โทร',
            'phone.min'                  => 'ต้องมีอย่างน้อย 8 ตัว',
            'phone.max'                  => 'ตัวเลขเกิน 10 ตัว',
            'phone.regex'                => 'อนุญาตเฉพาะตัวเลขเท่านั้น',
            'phone.unique'               => 'เบอร์โทรนี้ถูกใช้แล้ว',
            'map_location.url'           => 'กรุณากรอกเป็นลิงก์ URL (เช่น https://...)',
            'map_location.unique'        => 'ลิงก์แผนที่นี้ถูกใช้แล้ว',
        ];

        $validator = Validator::make($request->all(), [
            'restaurant_name'   => 'required|min:3',
            'restaurant_detail' => 'required|min:10',
            'restaurant_price'  => 'required|integer|min:1',
            'restaurant_img'    => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
            'category'          => 'required|in:บุฟเฟต์,ตามสั่ง',
            'phone' => [
                'required','min:8','max:10','regex:/^\d+$/',
                Rule::unique((new RestaurantModel)->getTable(), 'phone'),
            ],
            'map_location' => [
                'nullable','url','max:255',
                Rule::unique((new RestaurantModel)->getTable(), 'map_location'),
            ],
        ], $messages);

        if ($validator->fails()) {
            return redirect('restaurant/adding')->withErrors($validator)->withInput();
        }

        try {
            $imagePath = null;
            if ($request->hasFile('restaurant_img')) {
                $imagePath = $request->file('restaurant_img')->store('uploads/restaurant', 'public');
            }

            RestaurantModel::create([
                'restaurant_name'   => strip_tags($request->restaurant_name),
                'restaurant_detail' => strip_tags($request->restaurant_detail),
                'restaurant_price'  => $request->restaurant_price,
                'restaurant_img'    => $imagePath,
                'category'          => $request->category,
                'phone'             => $request->phone,
                'map_location'      => $request->map_location,
            ]);

            Alert::success('Insert Successfully');
            return redirect('/restaurant');

        } catch (QueryException $e) {
            return back()->withErrors(['db' => $e->getMessage()])->withInput();
        } catch (\Throwable $e) {
            return back()->withErrors(['error' => $e->getMessage()])->withInput();
        }
    }

    public function edit($id)
    {
        try {
            $restaurant = RestaurantModel::findOrFail($id);

            return view('restaurants.edit', [
                'id'                => $restaurant->id,
                'restaurant_name'   => $restaurant->restaurant_name,
                'restaurant_detail' => $restaurant->restaurant_detail,
                'restaurant_price'  => $restaurant->restaurant_price,
                'restaurant_img'    => $restaurant->restaurant_img,
                'category'          => $restaurant->category,
                'phone'             => $restaurant->phone,
                'map_location'      => $restaurant->map_location,
            ]);
        } catch (ModelNotFoundException $e) {
            return view('errors.404');
        }
    }

    public function update($id, Request $request)
    {
        $messages = [
            'restaurant_name.required'   => 'กรุณากรอกชื่อร้านอาหาร',
            'restaurant_name.min'        => 'ต้องมีอย่างน้อย :min ตัวอักษร',
            'restaurant_detail.required' => 'กรุณากรอกรายละเอียดร้านอาหาร',
            'restaurant_detail.min'      => 'ต้องมีอย่างน้อย :min ตัวอักษร',
            'restaurant_price.required'  => 'ห้ามว่าง',
            'restaurant_price.integer'   => 'ใส่ตัวเลขเท่านั้น',
            'restaurant_price.min'       => 'ขั้นต่ำมากกว่า 1',
            'restaurant_img.mimes'       => 'รองรับ jpeg, png, jpg เท่านั้น !!',
            'restaurant_img.max'         => 'ขนาดไฟล์ไม่เกิน 5MB !!',
            'category.required'          => 'กรุณาเลือกประเภท',
            'category.in'                => 'ประเภทต้องเป็น บุฟเฟต์ หรือ ตามสั่ง',
            'phone.required'             => 'กรุณากรอกเบอร์โทร',
            'phone.min'                  => 'ต้องมีอย่างน้อย 8 ตัว',
            'phone.max'                  => 'ตัวเลขเกิน 10 ตัว',
            'phone.regex'                => 'อนุญาตเฉพาะตัวเลขเท่านั้น',
            'phone.unique'               => 'เบอร์โทรนี้ถูกใช้แล้ว',
            'map_location.url'           => 'กรุณากรอกเป็นลิงก์ URL (เช่น https://...)',
            'map_location.unique'        => 'ลิงก์แผนที่นี้ถูกใช้แล้ว',
        ];

        $validator = Validator::make($request->all(), [
            'restaurant_name'   => 'required|min:3',
            'restaurant_detail' => 'required|min:3',
            'restaurant_price'  => 'required|integer|min:1',
            'restaurant_img'    => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
            'category'          => 'required|in:บุฟเฟต์,ตามสั่ง',
            'phone' => [
                'required','min:8','max:10','regex:/^\d+$/',
                Rule::unique((new RestaurantModel)->getTable(), 'phone')->ignore($id, 'id'),
            ],
            'map_location' => [
                'nullable','url','max:255',
                Rule::unique((new RestaurantModel)->getTable(), 'map_location')->ignore($id, 'id'),
            ],
        ], $messages);

        if ($validator->fails()) {
            return redirect('restaurant/' . $id)->withErrors($validator)->withInput();
        }

        try {
            $restaurant = RestaurantModel::findOrFail($id);

            if ($request->hasFile('restaurant_img')) {
                if ($restaurant->restaurant_img) {
                    Storage::disk('public')->delete($restaurant->restaurant_img);
                }
                $restaurant->restaurant_img =
                    $request->file('restaurant_img')->store('uploads/restaurant', 'public');
            }

            $restaurant->restaurant_name   = strip_tags($request->restaurant_name);
            $restaurant->restaurant_detail = strip_tags($request->restaurant_detail);
            $restaurant->restaurant_price  = $request->restaurant_price;
            $restaurant->category          = $request->category;
            $restaurant->phone             = $request->phone;
            $restaurant->map_location      = $request->map_location;
            $restaurant->save();

            Alert::success('Update Successfully');
            return redirect('/restaurant');

        } catch (ModelNotFoundException $e) {
            return view('errors.404');
        } catch (QueryException $e) {
            return back()->withErrors(['db' => $e->getMessage()])->withInput();
        } catch (\Throwable $e) {
            return back()->withErrors(['error' => $e->getMessage()])->withInput();
        }
    }

    public function remove($id)
    {
        try {
            $restaurant = RestaurantModel::find($id);
            if (!$restaurant) {
                Alert::error('Restaurant not found.');
                return redirect('restaurant');
            }

            if ($restaurant->restaurant_img &&
                Storage::disk('public')->exists($restaurant->restaurant_img)) {
                Storage::disk('public')->delete($restaurant->restaurant_img);
            }

            $restaurant->delete();
            Alert::success('Delete Successfully');
            return redirect('restaurant');

        } catch (\Throwable $e) {
            Alert::error('เกิดข้อผิดพลาด: ' . $e->getMessage());
            return redirect('restaurant');
        }
    }
}
