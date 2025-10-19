<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;

Route::get('/index', [HomeController::class, 'index']);

Route::get('/', [HomeController::class, 'index']);
// Route::get('/index', function () {
//     return view('user.index');
// });
Route::get('/product', function () {
    return view('user.pages.product');
});

Route::get('/login', function () {
    return view('user.pages.login');
});

Route::get('/typo', function () {
    return view('user.pages.typo');
});
Route::get('/contact', function () {
    return view('user.pages.contact');
});
Route::get('/checkout', function () {
    return view('user.pages.checkout');
});
Route::get('/account', function () {
    return view('user.pages.account');
});
Route::get('/single', function () {
    return view('user.pages.single');
});
//Route admin
Route::get('/ad', function () {
    return view('admin.admin');
});
Route::get('/404', function () {
    return view('admin.404');
});
Route::get('/blank', function () {
    return view('admin.blank');
});
Route::get('/buttons', function () {
    return view('admin.buttons');
});
Route::get('/cards', function () {
    return view('admin.cards');
});
Route::get('/forgot-password', function () {
    return view('admin.forgot-password');
});
Route::get('/login', function () {
    return view('admin.login');
});
Route::get('/PRO_UPGRADE', function () {
    return view('admin.PRO_UPGRADE');
});
Route::get('/register', function () {
    return view('admin.register');
});
Route::get('/tables', function () {
    return view('admin.tables');
});
Route::get('/charts', function () {
    return view('admin.charts');
});
Route::get('/utilities-animation', function () {
    return view('admin.utilities-animation');
});
Route::get('/utilities-color', function () {
    return view('admin.utilities-color');
});
Route::get('/utilities-border', function () {
    return view('admin.utilities-border');
});
Route::get('/utilities-other', function () {
    return view('admin.utilities-other');
});

//add product
Route::get('/addproduct', function () {
    return view('admin.addproduct');
});

Route::get('/test-ip', function (Illuminate\Http\Request $request) {
    return "IP của bạn là: " . $request->attributes->get('client_ip');
})->middleware('log.ip');


use App\Http\Controllers\UserController;

//Route::get('/user',[UserController::class, 'show']);