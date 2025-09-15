<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InvestorDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $investor = $user->investor;
        
        // Get all available projects for investment
        $projects = Project::with(['student.user'])
            ->where('status', 'active')
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        
        // Get investor's profile
        $profile = $investor;
        
        // Get available students
        $students = Student::all();

        return view('admin.investor.dashboard', compact('projects', 'profile', 'students'));
    }

    public function projects()
    {
        $projects = Project::with(['student.user'])
            ->where('status', 'active')
            ->orderBy('created_at', 'desc')
            ->paginate(15);
        
        return view('admin.investor.projects', compact('projects'));
    }

    public function profile()
    {
        $user = Auth::user();
        $investor = $user->investor;
        
        return view('admin.investor.profile', compact('investor'));
    }

    public function interestedProjects()
    {
        $user = Auth::user();
        $investor = $user->investor;
        
        // Get projects the investor has shown interest in
        // This would require a pivot table or relationship
        $interestedProjects = collect(); // Placeholder
        
        return view('admin.investor.interested-projects', compact('interestedProjects'));
    }
}
