<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BreakTime extends Model
{

    protected $table = 'breaks';
    protected $fillable = [
        'attendance_record_id',
        'break_in',
        'break_out',

    ];

    protected $casts = [
        'break_in' => 'datetime',
        'break_out' => 'datetime',
    ];
    /**
     * この休憩が属する出勤記録
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function attendanceRecord()
    {
        return $this->belongsTo(AttendanceRecord::class);
    }
}
