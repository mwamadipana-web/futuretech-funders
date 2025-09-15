<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckUserType
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string  $userType
     * @return mixed
     */
    public function handle(Request $request, Closure $next, string $userType)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();
        
        // Check if user has the required user type
        if ($user->user_type !== $userType) {
            // Redirect to appropriate dashboard based on user's actual type
            return $this->redirectToUserDashboard($user->user_type);
        }

        return $next($request);
    }

    /**
     * Redirect user to their appropriate dashboard
     *
     * @param  string|null  $userType
     * @return \Illuminate\Http\RedirectResponse
     */
    private function redirectToUserDashboard($userType)
    {
        switch ($userType) {
            case 'student':
                return redirect()->route('student.dashboard');
            case 'mentor':
                return redirect()->route('mentor.dashboard');
            case 'investor':
                return redirect()->route('investor.dashboard');
            default:
                // If no user type is set, redirect to profile to set it
                return redirect()->route('profile.edit')->with('error', 'Please set your user type to access the platform.');
        }
    }
}
