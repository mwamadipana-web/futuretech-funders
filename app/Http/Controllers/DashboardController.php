<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Show the application dashboard.
     * Redirects users to their appropriate dashboard based on user type.
     * This serves as a fallback if the Fortify redirect doesn't work.
     *
     * @return \Illuminate\Contracts\Support\Renderable|\Illuminate\Http\RedirectResponse
     */
    public function index()
    {
        $user = Auth::user();
        
        // Redirect to appropriate dashboard based on user type
        switch ($user->user_type) {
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
