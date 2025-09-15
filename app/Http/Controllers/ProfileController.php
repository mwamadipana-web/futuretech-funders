<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Student;
use App\Models\Mentor;
use App\Models\Investor;
use Illuminate\Support\Facades\DB;

class ProfileController extends Controller
{
    public function show()
    {
        $user = Auth::user();
        return view('profile.show', compact('user'));
    }

    public function edit()
    {
        $user = Auth::user();
        return view('profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        
        $request->validate([
            'name' => 'required|string|max:255',
            'user_type' => 'required|in:student,mentor,investor',
        ]);

        return DB::transaction(function () use ($request, $user) {
            // Update user basic info
            $user->update([
                'name' => $request->name,
                'user_type' => $request->user_type,
            ]);

            // Create profile if it doesn't exist
            if (!$user->profile()) {
                switch ($request->user_type) {
                    case 'student':
                        Student::create([
                            'user_id' => $user->id,
                            'first_name' => $user->name,
                            'last_name' => '',
                            'bio' => 'Student profile - details to be completed',
                        ]);
                        break;
                        
                    case 'mentor':
                        Mentor::create([
                            'user_id' => $user->id,
                            'first_name' => $user->name,
                            'last_name' => '',
                            'bio' => 'Mentor profile - details to be completed',
                            'company_name' => '',
                            'job_title' => '',
                            'areas_of_expertise' => [],
                            'industry_experience' => [],
                            'years_of_experience' => 0,
                            'availability' => 'available',
                        ]);
                        break;
                        
                    case 'investor':
                        Investor::create([
                            'user_id' => $user->id,
                            'first_name' => $user->name,
                            'last_name' => '',
                            'bio' => 'Investor profile - details to be completed',
                            'company_name' => '',
                            'job_title' => '',
                            'investment_focus' => [],
                            'investment_stage' => [],
                            'previously_invested_in' => [],
                        ]);
                        break;
                }
            }

            return redirect()->route('profile.show')->with('success', 'Profile updated successfully!');
        });
    }
}
