<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;

class HomeController extends Controller{
    public function dashboard (){ //fungsi dashboard yang dijalankan di web.php
        return view ('home'); //nama blade.php
    }
}