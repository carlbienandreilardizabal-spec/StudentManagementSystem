<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreStudentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Allow any authenticated user to make this request
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
   public function rules(): array
{
    return [
        'student_number' => 'required|string|max:20|unique:students,student_number',
        'first_name'     => 'required|string|max:255',
        'last_name'      => 'required|string|max:255',
        'dob'            => 'required|date',
        'gender'         => 'required|in:male,female,other',
        'photo'          => 'nullable|image|max:2048',
    ];
}

}
