<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Student;
use App\Models\Investor;
use App\Models\Mentor;

class ProfileCompletionController extends Controller
{
    public function showStudentForm()
    {
        return redirect()->route('dashboard');
    }

    public function showInvestorForm()
    {
        return redirect()->route('dashboard');
    }

    public function showMentorForm()
    {
        return redirect()->route('dashboard');
    }

    public function completeStudentProfile(Request $request)
    {
        return redirect()->route('dashboard');
    }

    public function completeInvestorProfile(Request $request)
    {
        return redirect()->route('dashboard');
    }

    public function completeMentorProfile(Request $request)
    {
        return redirect()->route('dashboard');
    }
}
