<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CorrectRequestBreak extends Model
{
    protected $fillable = [
        'attendance_correct_request_id',// どの修正申請の休憩か
        'break_in', //休憩の始まり
        'break_out' // 休憩の終わり
    ];
    protected $casts = [
        'break_in' => 'datetime',
        'break_out' => 'datetime',
    ];
     /**
     * この休憩が属する修正申請
     * 
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
     public function attendanceCorrectRequest()
    {
        return $this->belongsTo(AttendanceCorrectRequest::class);
    }
}