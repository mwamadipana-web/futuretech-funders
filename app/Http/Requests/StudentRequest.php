<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StudentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        // only allow updates if the user is logged in
        return backpack_auth()->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'user_id' => 'required|exists:users,id',
            'first_name' => 'required|min:2|max:255',
            'last_name' => 'required|min:2|max:255',
            'date_of_birth' => 'required|date',
            'gender' => 'required|in:Male,Female,Other',
            'education_level' => 'required|min:2|max:255',
            'field_of_study' => 'required|min:2|max:255',
            'university' => 'required|min:2|max:255',
            'graduation_year' => 'required|integer|min:1900|max:' . (date('Y') + 10),
            'bio' => 'nullable|string',
            'profile_picture' => 'nullable|url',
            'linkedin_profile' => 'nullable|url',
            'github_profile' => 'nullable|url',
            'website' => 'nullable|url',
            'skills' => 'nullable|array',
            'interests' => 'nullable|array',
        ];
    }

    /**
     * Get the validation attributes that apply to the request.
     *
     * @return array
     */
    public function attributes()
    {
        return [
            //
        ];
    }

    /**
     * Get the validation messages that apply to the request.
     *
     * @return array
     */
    public function messages()
    {
        return [
            //
        ];
    }
}
