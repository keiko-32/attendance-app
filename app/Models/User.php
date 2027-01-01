<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'email_verified_at',
        'admin_status',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'admin_status' => 'boolean',
    ];

    /**
     * ユーザーが管理者かどうかを判定する
     *
     * @return bool 管理者なら true、一般ユーザーなら false
     */
    public function isAdmin(): bool
    {
        return $this->admin_status;
    }

    /**
     * このユーザーが持つ複数の出勤記録
     * 
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function attendanceRecords()
    {
        return $this->hasMany(AttendanceRecord::class);
    }
    /**
     * このユーザーがもつ複数の修正申請
     * 
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function attendanceCorrectRequests()
    {
        return $this->hasMany(AttendanceCorrectRequest::class);
    }

    /**
     * 今日の勤怠ステータスを返す（$user->attendance_statusで呼べる)
     *
     * @return string 勤務外・出勤中・休憩中・退勤済 のどれか
     */
    public function getAttendanceStatusAttribute(): string
    {
        // 今日の勤怠レコードを１件取得
        $record = $this->attendanceRecords()->whereDate('date', today())->first();

        // 今日の出勤簿がない → 勤務外
        if (!$record) {
            return '勤務外';
        }

        // 退勤時刻が入っている → 退勤済
        if (!is_null($record->clock_out)) {
            return '退勤済';
        }

        // 終わっていない休憩がある → 休憩中
        if ($record->breakTimes()->whereNull('break_out')->exists()) {
            return '休憩中';
        }

        // どれでもない → 出勤中
        return '出勤中';


    }
}