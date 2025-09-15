<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MentorDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $mentor = $user->mentor;
        
        // Get projects that match mentor's expertise
        $projects = Project::with(['student.user'])
            ->where('status', 'active')
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        
        // Get mentor's profile
        $profile = $mentor;
        
        // Get available students
        $students = Student::all();

        return view('admin.mentor.dashboard', compact('projects', 'profile', 'students'));
    }

    public function projects()
    {
        $projects = Project::with(['student.user'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);
        
        return view('admin.mentor.projects', compact('projects'));
    }

    public function profile()
    {
        $user = Auth::user();
        $mentor = $user->mentor;
        
        return view('admin.mentor.profile', compact('mentor'));
    }

    public function mentoringRequests()
    {
        $user = Auth::user();
        $mentor = $user->mentor;
        
        // Get mentoring requests for this mentor
        // This would require a pivot table or relationship
        $mentoringRequests = collect(); // Placeholder
        
        return view('admin.mentor.mentoring-requests', compact('mentoringRequests'));
    }
}
