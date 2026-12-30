<?php

namespace App\Http\Responses;

use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;

class LoginResponse implements LoginResponseContract
{
    /**
     * ログイン後の行き先を決める
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function toResponse($request)
    {
        // ログインしたユーザーを取得
        $user = $request->user();
        // 管理者なら、勤怠一覧（管理者）へ
        if ($user->isAdmin()) {
            return redirect('/admin/attendance/list');
        }

        // 一般ユーザーなら、打刻画面へ
        return redirect('/attendance');
    }
}