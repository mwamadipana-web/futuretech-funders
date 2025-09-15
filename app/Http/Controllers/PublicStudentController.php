<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class PublicStudentController extends Controller
{
    /**
     * Display a listing of all registered students.
     */
    public function index()
    {
        $students = Student::with('user')
            ->orderBy('first_name')
            ->paginate(12)
            ->withQueryString();
            
        return view('student.index', compact('students'));
    }

    /**
     * Display the specified student profile.
     */
    public function show(Student $student)
    {
        $student->load('user');
        return view('student.profile', compact('student'));
    }

    /**
     * Show the form for editing the specified student profile.
     */
    public function edit(Student $student)
    {
        // Check if the authenticated user owns this profile
        if (auth()->user()->id !== $student->user_id) {
            abort(403, 'Unauthorized action.');
        }

        $student->load('user');
        return view('student.edit', compact('student'));
    }

    /**
     * Update the specified student profile.
     */
    public function update(Request $request, Student $student)
    {
        // Check if the authenticated user owns this profile
        if (auth()->user()->id !== $student->user_id) {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'date_of_birth' => 'nullable|date',
            'gender' => 'nullable|string|max:50',
            'education_level' => 'required|string|max:255',
            'field_of_study' => 'required|string|max:255',
            'university' => 'required|string|max:255',
            'graduation_year' => 'required|integer|min:1900|max:2100',
            'bio' => 'nullable|string|max:1000',
            'linkedin_profile' => 'nullable|url|max:255',
            'github_profile' => 'nullable|url|max:255',
            'website' => 'nullable|url|max:255',
            'skills' => 'nullable|array',
            'skills.*' => 'string|max:255',
            'interests' => 'nullable|array',
            'interests.*' => 'string|max:255',
            'profile_picture' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->except(['profile_picture']);

        // Handle profile picture upload
        if ($request->hasFile('profile_picture')) {
            if ($student->profile_picture) {
                // Delete old profile picture
                \Storage::disk('public')->delete($student->profile_picture);
            }
            $data['profile_picture'] = $request->file('profile_picture')->store('profile-pictures', 'public');
        }

        $student->update($data);

        return redirect()->route('students.show', $student)
            ->with('success', 'Profile updated successfully!');
    }
}
