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

}
