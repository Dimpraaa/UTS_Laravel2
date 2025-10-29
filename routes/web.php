<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\UserController;

Route::get('/', function(){ return redirect('/dashboard'); });

// Auth
Route::get('/login', [AuthController::class,'showLogin'])->name('login');
Route::post('/login', [AuthController::class,'login']);
Route::get('/register', [AuthController::class,'showRegister'])->name('register');
Route::post('/register', [AuthController::class,'register']);
Route::post('/logout', [AuthController::class,'logout'])->name('logout');

// Dashboard -> **middleware hanya dipakai di sini sesuai permintaan**
Route::get('/dashboard', [DashboardController::class, 'index'])->middleware('auth')->name('dashboard');

// Barang CRUD (tidak pakai middleware di route; controller yang handle check)
Route::get('/barang', [BarangController::class,'index'])->name('barang.index');
Route::get('/barang/create', [BarangController::class,'create'])->name('barang.create');
Route::post('/barang', [BarangController::class,'store'])->name('barang.store');
Route::get('/barang/{id}/edit', [BarangController::class,'edit'])->name('barang.edit');
Route::put('/barang/{id}', [BarangController::class,'update'])->name('barang.update');
Route::delete('/barang/{id}', [BarangController::class,'destroy'])->name('barang.destroy');

Route::get('/users', [UserController::class,'index'])->name('user.index');
Route::get('/users/create', [UserController::class,'create'])->name('user.create');
Route::post('/users', [UserController::class,'store'])->name('user.store');
Route::delete('/users/{id}', [UserController::class,'destroy'])->name('user.destroy');
Route::get('/users/{id}/edit', [UserController::class,'edit'])->name('user.edit');
Route::put('/users/{id}', [UserController::class,'update'])->name('user.update');