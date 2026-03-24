<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\AuthController;

Route::get('/login', [AuthController::class, 'loginForm']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/logout', [AuthController::class, 'logout']);
Route::get('/delete/{id}', [MenuController::class, 'delete']);
Route::get('/edit/{id}', [MenuController::class, 'edit']);
Route::post('/update/{id}', [MenuController::class, 'update']);
Route::get('/', [MenuController::class, 'index']);
Route::get('/admin', [MenuController::class, 'admin']);
Route::post('/tambah', [MenuController::class, 'store']);