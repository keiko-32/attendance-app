<?php

namespace Database\Seeders;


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
        // 一般ユーザー1を取得
        $user = User::where('email', 'user1@example.com')->first();

        // 5日分の日付のリスト
        if ($user) {
            $dates = [
                '2026-12-01',
                '2026-12-02',
                '2026-12-03',
                '2026-12-04',
                '2026-12-05',

            ];

            foreach ($dates as $date) {
                // 取り出した1日分($date)をセット
                $record = AttendanceRecord::create([
                    'user_id' => $user->id,
                    'date' => $date,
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