<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $student = $user->student;
        
        // Get student's own projects
        $projects = $student ? $student->projects : collect();
        
        // Get student's profile data
        $profile = $student;
        
        // Get available mentors
        $mentors = Mentor::all();
        
        // Get available investors
        $investors = Investor::all();

        return view('admin.student.dashboard', compact('projects', 'profile', 'mentors', 'investors'));
    }

    public function projects()
    {
        $user = Auth::user();
        $student = $user->student;
        
        $projects = $student ? $student->projects()->paginate(10) : collect();
        
        return view('admin.student.projects', compact('projects'));
    }

    public function profile()
    {
        $user = Auth::user();
        $student = $user->student;
        
        return view('admin.student.profile', compact('student'));
    }
}
