<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PengaduanController;
use App\Http\Controllers\AdminPengaduanController;

Route::get('/login',[AuthController::class,'showLogin']);
Route::post('/login',[AuthController::class,'login']);
Route::get('/register',[AuthController::class,'showRegister']);
Route::post('/register',[AuthController::class,'register']);
Route::get('/logout',[AuthController::class,'logout']);

Route::middleware('siswa')->group(function(){
    Route::get('/siswa/dashboard',[PengaduanController::class,'dashboard']);
    Route::get('/siswa/pengaduan',[PengaduanController::class,'index']);
    Route::get('/siswa/pengaduan/create',[PengaduanController::class,'create']);
    Route::post('/siswa/pengaduan/store',[PengaduanController::class,'store']);
    Route::get('/siswa/pengaduan/{id}',[PengaduanController::class,'show']);
});

Route::middleware('admin')->group(function(){
    Route::get('/admin/dashboard',[AdminPengaduanController::class,'dashboard']);
    Route::get('/admin/pengaduan',[AdminPengaduanController::class,'index']);
    Route::get('/admin/pengaduan/{id}',[AdminPengaduanController::class,'show']);
    Route::post('/admin/pengaduan/{id}/balas',[AdminPengaduanController::class,'balas']);
    Route::post('/admin/pengaduan/{id}/status',[AdminPengaduanController::class,'updateStatus']);
});