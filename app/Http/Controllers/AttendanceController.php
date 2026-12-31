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
        $formattedDate = now()->locale('ja')->isoFormat('YYYY年M月D日(ddd)');  // 日付・曜日を日本語にする
        $formattedTime = now()->format('H:i'); // 今の時刻

        return view('user.attendance-register', compact('user', 'formattedDate', 'formattedTime'));

       
    }
}