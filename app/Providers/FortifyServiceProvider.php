<?php

namespace App\Providers;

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

class FortifyServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Fortify::createUsersUsing(CreateNewUser::class);
        Fortify::updateUserProfileInformationUsing(UpdateUserProfileInformation::class);
        Fortify::updateUserPasswordsUsing(UpdateUserPassword::class);
        Fortify::resetUserPasswordsUsing(ResetUserPassword::class);
        Fortify::redirectUserForTwoFactorAuthenticationUsing(RedirectIfTwoFactorAuthenticatable::class);

        // Custom login redirect based on user type
        Fortify::loginView(function () {
            return view('auth.login');
        });

        // Override the default home redirect to send users to their specific dashboard
        Fortify::redirects('login', function () {
            $user = auth()->user();
            
            if (!$user) {
                return '/dashboard';
            }

            // Redirect to appropriate dashboard based on user type
            switch ($user->user_type) {
                case 'student':
                    return route('student.dashboard');
                case 'mentor':
                    return route('mentor.dashboard');
                case 'investor':
                    return route('investor.dashboard');
                default:
                    // If no user type is set, redirect to profile to set it
                    return route('profile.edit');
            }
        });

        // Also handle registration redirect
        Fortify::redirects('register', function () {
            $user = auth()->user();
            
            if (!$user) {
                return '/dashboard';
            }

            // Redirect to appropriate dashboard based on user type
            switch ($user->user_type) {
                case 'student':
                    return route('student.dashboard');
                case 'mentor':
                    return route('mentor.dashboard');
                case 'investor':
                    return route('investor.dashboard');
                default:
                    // If no user type is set, redirect to profile to set it
                    return route('profile.edit');
            }
        });

        RateLimiter::for('login', function (Request $request) {
            $throttleKey = Str::transliterate(Str::lower($request->input(Fortify::username())).'|'.$request->ip());

            return Limit::perMinute(5)->by($throttleKey);
        });

        RateLimiter::for('two-factor', function (Request $request) {
            return Limit::perMinute(5)->by($request->session()->get('login.id'));
        });
    }
}
