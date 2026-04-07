<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\RestaurantController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\ReviewController; // แยกรีวิวออกจาก Restaurant

// ===================== Home =====================
Route::get('/', [HomeController::class, 'index']);

// ===================== Authentication =====================
Route::get('/login', [AuthController::class, 'index'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ===================== Product (frontend) =====================
Route::get('/detail/{id}', [HomeController::class, 'detail'])
    ->whereNumber('id')->name('product.detail');
Route::get('/search', [HomeController::class, 'searchProduct'])->name('product.search');

// ---------- Front member (ไม่ใช้รหัสผ่าน) ----------
Route::post('/front/register', [ReviewController::class, 'frontRegister'])->name('front.register');
Route::post('/front/logout',   [ReviewController::class, 'frontLogout'])->name('front.logout');

// ===================== Reviews (Frontend) =====================
// ทั้งหมดชี้ไป ReviewController (แยกจาก Restaurant)
Route::get('/restaurant/review/{id}', [ReviewController::class, 'show'])
    ->whereNumber('id')->name('restaurant.review.show');
Route::get('/review/{id}', [ReviewController::class, 'show'])
    ->whereNumber('id')->name('review.show');

Route::get('/restaurant/{id}/reviews/start',  [ReviewController::class, 'startReview'])
    ->whereNumber('id')->name('reviews.start');
Route::post('/restaurant/{id}/reviews/start', [ReviewController::class, 'startReviewStore'])
    ->whereNumber('id')->name('reviews.start.store');

// ส่งรีวิวต่อร้าน (จากหน้า detail ร้าน)
Route::post('/restaurant/{id}/reviews', [ReviewController::class, 'storeReview'])
    ->whereNumber('id')->name('reviews.store');

// ---------- Reviews Center (หน้า frontend รวมรีวิว) ----------
Route::get('/reviews', [ReviewController::class, 'reviewsIndex'])->name('reviews.index');
Route::post('/front/reviews', [ReviewController::class, 'frontStoreReview'])->name('front.reviews.store');
Route::delete('/reviews/{id}', [ReviewController::class, 'reviewRemove'])
    ->whereNumber('id')->name('reviews.remove');

// ===================== Favorites (Frontend) =====================
Route::get('/favorites', [FavoriteController::class, 'index'])->name('favorites.index');
Route::get('/favorite', fn () => redirect()->route('favorites.index'))->name('favorite'); // alias เดินทางง่าย
Route::post('/favorites/toggle/{restaurant}', [FavoriteController::class, 'toggle'])
    ->whereNumber('restaurant')->name('favorites.toggle');

// ===================== Backoffice (ทั้งหมดต้องล็อกอิน) =====================
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // ---------- Backoffice: Reviews ----------
    Route::get('/admin/reviews',         [ReviewController::class, 'adminReviews'])->name('admin.reviews.index');
    Route::delete('/admin/reviews/{id}', [ReviewController::class, 'reviewRemove'])
        ->whereNumber('id')->name('admin.reviews.remove');

    // ---------- Backoffice: Favorites (ใหม่) ----------
    Route::get('/admin/favorites', [FavoriteController::class, 'adminIndex'])->name('admin.favorites.index');
    Route::delete('/admin/favorites/{id}', [FavoriteController::class, 'remove'])
        ->whereNumber('id')->name('admin.favorites.remove');

    // ===================== Member CRUD (no password) =====================
    Route::get('/member',                [MemberController::class, 'index'])->name('member.index');
    Route::get('/member/adding',         [MemberController::class, 'adding'])->name('member.adding');
    Route::post('/member',               [MemberController::class, 'create'])->name('member.create');
    Route::get('/member/{id}',           [MemberController::class, 'edit'])->whereNumber('id')->name('member.edit');
    Route::put('/member/{id}',           [MemberController::class, 'update'])->whereNumber('id')->name('member.update');
    Route::delete('/member/remove/{id}', [MemberController::class, 'remove'])->whereNumber('id')->name('member.remove');
    Route::get('/member/reset/{id}',     [MemberController::class, 'reset'])->whereNumber('id')->name('member.reset');
    Route::put('/member/reset/{id}',     [MemberController::class, 'resetPassword'])->whereNumber('id')->name('member.resetPassword');

    // ===================== User CRUD =====================
    Route::get('/user', [UserController::class, 'index']);
    Route::get('/user/adding',  [UserController::class, 'adding']);
    Route::post('/user',  [UserController::class, 'create']);
    Route::get('/user/{id}',  [UserController::class, 'edit']);
    Route::put('/user/{id}',  [UserController::class, 'update']);
    Route::delete('/user/remove/{id}',  [UserController::class, 'remove']);
    Route::get('/user/reset/{id}',  [UserController::class, 'reset']);
    Route::put('/user/reset/{id}',  [UserController::class, 'resetPassword']);

    // ===================== Restaurant (Backoffice CRUD) =====================
    Route::get('/restaurant', [RestaurantController::class, 'index']);
    Route::get('/restaurant/adding',  [RestaurantController::class, 'adding']);
    Route::post('/restaurant',  [RestaurantController::class, 'create']);
    Route::get('/restaurant/{id}',  [RestaurantController::class, 'edit'])->whereNumber('id');
    Route::put('/restaurant/{id}',  [RestaurantController::class, 'update'])->whereNumber('id');
    Route::delete('/restaurant/remove/{id}', [RestaurantController::class, 'remove'])
        ->whereNumber('id')->name('restaurant.remove');
});
