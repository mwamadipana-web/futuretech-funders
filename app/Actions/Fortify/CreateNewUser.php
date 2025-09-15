<?php

namespace App\Actions\Fortify;

use App\Models\User;
use App\Models\Student;
use App\Models\Mentor;
use App\Models\Investor;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Laravel\Fortify\Contracts\CreatesNewUsers;
use Laravel\Jetstream\Jetstream;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules;

    /**
     * Validate and create a newly registered user.
     *
     * @param  array<string, string>  $input
     */
    public function create(array $input): User
    {
        Validator::make($input, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'user_type' => ['required', 'string', 'in:student,mentor,investor'],
            'password' => $this->passwordRules(),
            'terms' => Jetstream::hasTermsAndPrivacyPolicyFeature() ? ['accepted', 'required'] : '',
        ])->validate();

        return DB::transaction(function () use ($input) {
            // Create the user
            $user = User::create([
                'name' => $input['name'],
                'email' => $input['email'],
                'password' => Hash::make($input['password']),
                'user_type' => $input['user_type'],
            ]);

            // Create the appropriate profile based on user type
            switch ($input['user_type']) {
                case 'student':
                    Student::create([
                        'user_id' => $user->id,
                        'first_name' => $input['name'],
                        'last_name' => '',
                        'bio' => 'Student profile - details to be completed',
                    ]);
                    break;
                    
                case 'mentor':
                    Mentor::create([
                        'user_id' => $user->id,
                        'first_name' => $input['name'],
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
                        'first_name' => $input['name'],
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

            return $user;
        });
    }
}
