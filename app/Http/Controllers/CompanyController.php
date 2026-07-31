<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CompanyController extends Controller
{
    public function index() {
        return view('Company.index');
    }
    public function categoryProduct($Siy = null){
    return 'Ini Halaman Product: ' . $Siy;
    }
    public function news($Siu = null) {
    return 'Ini halaman News ' . $Siu;
    }
    public function program($slug = null) {
        return 'Ini halaman Program ' . $slug;
    }
    public function aboutUs() {
        return "<h1> Ini Tentang Kita    </h1>";

    }
}
