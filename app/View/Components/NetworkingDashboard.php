<?php

namespace App\View\Components;

use Illuminate\View\Component;
use App\Models\Student;
use App\Models\Mentor;
use App\Models\Investor;

class NetworkingDashboard extends Component
{
    public $userType;
    public $availableUsers;

    public function __construct()
    {
        $this->userType = auth()->user()->user_type ?? null;
        $this->availableUsers = $this->getAvailableUsers();
    }

    public function render()
    {
        return view('components.networking-dashboard');
    }

    private function getAvailableUsers()
    {
        switch ($this->userType) {
            case 'student':
                return [
                    'mentors' => Mentor::with('user')->take(5)->get(),
                    'investors' => Investor::with('user')->take(5)->get()
                ];
            
            case 'mentor':
                return [
                    'students' => Student::with('user')->take(5)->get(),
                    'investors' => Investor::with('user')->take(5)->get()
                ];
            
            case 'investor':
                return [
                    'students' => Student::with('user')->take(5)->get(),
                    'mentors' => Mentor::with('user')->take(5)->get()
                ];
            
            default:
                return [];
        }
    }
}
