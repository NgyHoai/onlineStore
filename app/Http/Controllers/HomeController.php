<?php

namespace App\Http\Controllers;

use App\Models\Sanpham;
use Illuminate\Contracts\View\View;
use Illuminate\Contracts\View\Factory;

class HomeController extends Controller
{
    public function index(): Factory|View
    {
        $sanpham = Sanpham::take(8)->get();
        return view('user.pages.index', compact('sanpham'));
    }
    // public function sale(): Factory|View
    // {
    //     $sanpham = Sanpham::take(2)->get();
    //     return view('user.index', compact('sanpham'));
    // }
}
