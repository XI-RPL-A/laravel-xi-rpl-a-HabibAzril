<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CompanyController extends Controller
{
    public function index() {
        return "<h1> Ini Educa Website </h1>";
    }
    public function categoryProduct($Siy){
    return 'Ini Halaman Product: ' . $Siy;
    }
    public function news($Siu = null) {
    return 'Ini halaman News ' . $Siu;
    }
    public function program($slug) {
        return 'Ini halaman Program ' . $slug;
    }
    public function aboutUs() {
        return "<h1> Ini Tentang Kita    </h1>";

    }
}
