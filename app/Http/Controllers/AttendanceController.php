<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AttendanceController extends Controller
{

    /**
     * 打刻画面を表示する
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $user = auth()->user(); // ログインしている人
        $formattedDate = now()->format('Y年n月j日'); // 今日の日付
        $formattedTime = now()->format('H:i'); // 今の時刻

        return view('user.attendance-register', compact('user', 'formattedDate', 'formattedTime'));
    }
}