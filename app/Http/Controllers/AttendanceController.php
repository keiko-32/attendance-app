<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AttendanceRecord;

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

    /**
     *
     * 打刻する（出勤・退勤・休憩）
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $user = auth()->user();

        // 今日の出勤簿を１件探す（なければ空っぽ）
        $record = $user->attendanceRecords()->whereDate('date', today())->first();

        // 出勤ボタンが押された時
        if ($request->action === 'clock_in') {
            // 今日の出勤簿がまだないときだけ（１日１回）
            if (!$record) {
                //　出勤簿を１行作る
                AttendanceRecord::create([
                    'user_id' => $user->id,
                    'date' => now()->toDateString(),
                    'clock_in' => now()->format('H:i'),

                ]);
            }
        }

        // 打刻画面に戻る
        return redirect('/attendance');
    }
}