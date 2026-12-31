<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AttendanceController;
use Laravel\Fortify\Http\Controllers\AuthenticatedSessionController;



// 管理者ログイン画面（ログインしていない人も見られるようにauthの外に置く）
Route::get('/admin/login', function () {
    return view('admin.admin-login');
});
Route::post('/admin/login',[AuthenticatedSessionController::class, 'store']);

// ===========ログインした人だけ=============
Route::middleware('auth')->group(function () {
    Route::get('/attendance', [AttendanceController::class, 'index']); // 打刻画面（一般ユーザー） 
    Route::post('/attendance', [AttendanceController::class, 'store']); // 打刻する（出勤・退勤・休憩）


});
