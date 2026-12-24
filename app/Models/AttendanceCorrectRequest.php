<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AttendanceCorrectRequest extends Model
{
    protected $fillable = [
        'user_id',
        'attendance_record_id',
        'clock_in',
        'clock_out',
        'comment',
        'status',
    ];
    protected $casts = [
        'clock_in' => 'datetime',
        'clock_out' => 'datetime',
    ];
    /**
     * この修正申請をもつユーザー
     * 
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
     public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * この修正申請が直そうとしている出勤記録
     * 
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
     public function attendanceRecord()
    {
        return $this->belongsTo(AttendanceRecord::class);
    }
        /**
     * この修正申請は複数の修正申請の休憩をもつ
     * 
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
     public function correctRequestBreaks()
    {
        return $this->hasMany(CorrectRequestBreak::class);
    }
}

