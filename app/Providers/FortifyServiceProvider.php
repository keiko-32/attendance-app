<?php

namespace App\Providers;
use Laravel\Fortify\Http\Requests\LoginRequest as FortifyLoginRequest;
use App\Http\Requests\LoginRequest;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

use App\Actions\Fortify\CreateNewUser;
use App\Actions\Fortify\ResetUserPassword;
use App\Actions\Fortify\UpdateUserPassword;
use App\Actions\Fortify\UpdateUserProfileInformation;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Laravel\Fortify\Actions\RedirectIfTwoFactorAuthenticatable;
use Laravel\Fortify\Fortify;
use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;
use App\Http\Responses\LoginResponse;
use App\Http\Responses\LogoutResponse;
use Laravel\Fortify\Contracts\LogoutResponse as LogoutResponseContract;

class FortifyServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // FortifyのLoginRequestを自作のLoginRequestに差し替える
        $this->app->bind(FortifyLoginRequest::class, LoginRequest::class);

        // Fortifyのログイン後の案内係を、自作のLoginResponseに差し替える
        $this->app->bind(LoginResponseContract::class, LoginResponse::class);

        // Fortifyのログアウト後の案内係を、自作のLogoutResponseに差し替える
        $this->app->bind(LogoutResponseContract::class, LogoutResponse::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // 会員登録の画面
        Fortify::registerView(
            function () {
                return view('user.register');
            }
        );
        // ログインの画面
        Fortify::loginView(
            function () {
                return view('user.user-login');
            }
        );

        Fortify::createUsersUsing(CreateNewUser::class);
        Fortify::updateUserProfileInformationUsing(UpdateUserProfileInformation::class);
        Fortify::updateUserPasswordsUsing(UpdateUserPassword::class);
        Fortify::resetUserPasswordsUsing(ResetUserPassword::class);
        Fortify::redirectUserForTwoFactorAuthenticationUsing(RedirectIfTwoFactorAuthenticatable::class);

        RateLimiter::for('login', function (Request $request) {
            $throttleKey = Str::transliterate(Str::lower($request->input(Fortify::username())) . '|' . $request->ip());

            return Limit::perMinute(5)->by($throttleKey);
        });

        RateLimiter::for('two-factor', function (Request $request) {
            return Limit::perMinute(5)->by($request->session()->get('login.id'));
        });

        // ログイン時の本人確認（一般・管理者の両方で使われる）
        Fortify::authenticateUsing(function (Request $request) {
            // 入力されたメールで名簿から1人探す
            $user = User::where('email', $request->email)->first();


            // 名簿にいない、またはパスワードがちがう→ログイン失敗
            if (!$user || !Hash::check($request->password, $user->password)) {
                return null;
            }

            // 管理者ログイン（/admin/login）から来たのに、管理者ではない → ログイン失敗
            if ($request->is('admin/login') && !$user->isAdmin()) {
                return null;
            }

            // すべて通過→ログイン成功（この人を返す）
            return $user;
        });

    }

}
