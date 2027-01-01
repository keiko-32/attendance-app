<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AttendanceRecord;
use App\Models\BreakTime;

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

        // 休憩入りボタン
        if ($request->action === 'break_in') {
            // 出勤中の時だけ（１日に何回でもOK)
            if ($user->attendance_status === '出勤中') {
                // 休憩を１行作る
                BreakTime::create([
                    'attendance_record_id' => $record->id,
                    'break_in' => now()->format('H:i'),
                ]);
            }

        }

        // 休憩戻ボタンが押されたとき
        if ($request->action === 'break_out') {
            // 休憩中のときだけ
            if ($user->attendance_status === '休憩中') {
                // 終わっていない休憩（break_out が空っぽ）を1件探す
                $breakTime = $record->breakTimes()->whereNull('break_out')->first();

                // その休憩の break_out に、今の時刻を入れる
                $breakTime->update([
                    'break_out' => now()->format('H:i'),
                ]);
            }
        }

        // 退勤ボタンが押されたとき
        if ($request->action === 'clock_out') {
            // 出勤中の時だけ（１日１回）
            if ($user->attendance_status === '出勤中') {
                // 今日の出勤簿のclock_outに、今の時刻を入れる
                $record->update([
                    'clock_out' => now()->format('H:i')
                ]);
            }
        }


        // 打刻画面に戻る
        return redirect('/attendance');


    }
}
