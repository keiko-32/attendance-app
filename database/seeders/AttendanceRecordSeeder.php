<?php

namespace Database\Seeders;

use Carbon\CarbonPeriod;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\AttendanceRecord;
use App\Models\BreakTime;

class AttendanceRecordSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */

    public function run(): void
    {
        //user1 以外の全ユーザーを取得（user1 は特別データを別で作るため）
        $users = User::where('email', '!=', 'user1@example.com')->get();
        // 1か月分の期間を作成(開始日～終了日）
        $period = CarbonPeriod::create('2026-12-01', '2026-12-31');

        foreach ($users as $user) {
            foreach ($period as $date) {
                // 平日（月～金）のみ処理す（土日はスキップ）
                if ($date->isWeekday()) {
                    $record = AttendanceRecord::create([
                        'user_id' => $user->id,
                        'date' => $date, // Laravel が日付として保存する
                        'clock_in' => '09:00',
                        'clock_out' => '18:00',
                    ]);



                    // 作成したレコードのID(attendance->id)を紐づけて休憩レコードを作成する
                    BreakTime::create([
                        'attendance_record_id' => $record->id,
                        'break_in' => '12:00',
                        'break_out' => '13:00',
                    ]);
                }
            }
        }
    }
}