<?php
namespace App\Http\Controllers;

class DashboardController extends Controller
{
    public function index()
    {
        // tampilkan halaman dashboard dengan link ke menu Barang
        return view('dashboard');
    }
}
