<?php

namespace Database\Seeders;

use Carbon\CarbonPeriod;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\AttendanceRecord;
use App\Models\BreakTime;
use Carbon\Carbon;

class AttendanceRecordSeeder extends Seeder
{
    /**
     * 勤怠と休憩のダミーデータを作成する
     */

    public function run(): void
    {
        // user2・user3：今月の平日ぜんぶ（user1 は特別データを別で作るため）
        $users = User::where('email', '!=', 'user1@example.com')->get();
        // 1か月分の期間を作成(開始日～終了日）
        $period = CarbonPeriod::create(now()->startOfMonth(), now()->endOfMonth());

        foreach ($users as $user) {
            foreach ($period as $date) {
                // 平日（月～金）のみ処理する（土日はスキップ）
                if ($date->isWeekday()) {
                    $record = AttendanceRecord::create([
                        'user_id' => $user->id,
                        'date' => $date, // Laravel が日付として保存する
                        'clock_in' => '09:00',
                        'clock_out' => '18:00',
                    ]);


                    // 作成したレコードのID($record->id)を紐づけて休憩レコードを作成する
                    BreakTime::create([
                        'attendance_record_id' => $record->id,
                        'break_in' => '12:00',
                        'break_out' => '13:00',
                    ]);
                }
            }
        }
        // ===== user1：過去5か月（各月15日・通常勤務） =====

        // user1を連れてくる（過去5か月・今月の両方で使う）
        $user = User::where('email', 'user1@example.com')->first();

        // 5か月前からのリスト（古い月から順につくる）
        $monthsAgo = [5, 4, 3, 2, 1];
        foreach ($monthsAgo as $monthAgo) {
            // 〇か月前の月を出す（NoOverflow：月末でも前の月にずれないように）
            $targetMonth = Carbon::now()
                ->subMonthsNoOverflow($monthAgo);

            // その月の1日と最後の日（copy()：$targetMonth そのものを書きかえないように）
            $startDate = $targetMonth->copy()->startOfMonth();
            $endDate = $targetMonth->copy()
                ->endOfMonth();

            $period = CarbonPeriod::create($startDate, $endDate);
            $count = 0; // この月に何日分作ったか（毎月０にもどす）

            // その月を1日ずつ見ていく
            foreach ($period as $date) {
                // 15日分作ったら、この月は終わり
                if ($count >= 15) {
                    break;
                }

                // 土日はスキップして次の日へ
                if (!$date->isWeekday()) {
                    continue;
                }
                // 出勤簿をつくる（通常勤務 9:00~18:00)
                $attendance = AttendanceRecord::create([
                    'user_id' => $user->id,
                    'date' => $date->format('Y-m-d'),
                    'clock_in' => '09:00',
                    'clock_out' => '18:00',
                ]);

                // つくった出勤簿に12:00~13:00の休憩をつける
                BreakTime::create([
                    'attendance_record_id' => $attendance->id,
                    'break_in' => '12:00',
                    'break_out' => '13:00',
                ]);

                $count++;
            }
        }


        // ===== user1：今月の意図的データ（17日分） =====

        // 17日分の平日を確保できるよう期間を指定
        $period = CarbonPeriod::create(now()->startOfMonth(), now()->endOfMonth());

        // 17日分の勤務スケジュール定義
        // 通常10日/残業3回/遅刻2回/早退1回/長時間労働1日(合計17日)
        $patterns = [
            ['in' => '09:00', 'out' => '18:00'],
            ['in' => '09:00', 'out' => '18:00'],
            ['in' => '09:00', 'out' => '18:00'],
            ['in' => '09:00', 'out' => '18:00'],
            ['in' => '09:00', 'out' => '18:00'],
            ['in' => '09:00', 'out' => '18:00'],
            ['in' => '09:00', 'out' => '18:00'],
            ['in' => '09:00', 'out' => '18:00'],
            ['in' => '09:00', 'out' => '18:00'],
            ['in' => '09:00', 'out' => '18:00'],
            ['in' => '09:00', 'out' => '20:00'],
            ['in' => '09:00', 'out' => '20:00'],
            ['in' => '09:00', 'out' => '20:00'],
            ['in' => '09:30', 'out' => '18:00'],
            ['in' => '09:30', 'out' => '18:00'],
            ['in' => '09:00', 'out' => '17:00'],
            ['in' => '08:00', 'out' => '21:00'],


        ];
        $count = 0; // 何日分作ったかを数える($patternsの何番目を使うかにもなる)


        foreach ($period as $date) {
            if ($date->isWeekday()) {
                $shift = $patterns[$count]; // 今日の時間

                // 勤怠レコードを作成して変数にいれる
                $attendance = AttendanceRecord::create([
                    'user_id' => $user->id,
                    'date' => $date->format('Y-m-d'),
                    'clock_in' => $shift['in'],
                    'clock_out' => $shift['out'],
                ]);

                // 作った勤怠レコードのIDを使って、12：00－13：00の休憩を作成
                BreakTime::create([
                    'attendance_record_id' => $attendance->id,
                    'break_in' => '12:00',
                    'break_out' => '13:00',
                ]);
                $count++;

                // 17日分作ったら、パターンを使い切ったので終わり
                if ($count === 17) {
                    break;
                }

            }


        }
    }
}