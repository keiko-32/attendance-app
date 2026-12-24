<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AttendanceRecord extends Model
{
    protected $fillable = [
        'user_id',
        'date',
        'clock_in',
        'clock_out',
        'comment',
    ];
    protected $casts = [
        'date' => 'date',
        'clock_in' => 'datetime',
        'clock_out' => 'datetime',
    ];

    /**
     * この出勤簿をもっているユーザー
     * 
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    /**
     * この出勤記録が持つ複数の休憩
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function breakTimes()
    {
        return $this->hasMany(BreakTime::class);
    }
    /**
     * この出勤記録が持つ複数の修正申請
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function attendanceCorrectRequests()
    {
        return $this->hasMany(AttendanceCorrectRequest::class);
    }
}
