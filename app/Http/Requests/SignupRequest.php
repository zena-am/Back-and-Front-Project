<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SignupRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */

    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */

    protected function failedValidation(\Illuminate\Contracts\Validation\Validator $validator)
    {
        throw new \Illuminate\Http\Exceptions\HttpResponseException(
            response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ], 422)
        );
    }

    public function rules(): array
    {
        return [

            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'phone' => [
                'required',
                'string',
                'regex:/^09\d{8}$/',
                'unique:users,phone',
            ],
            'birth_date' => 'required|date',
            'password' => 'required|string|min:6|confirmed',
            'profile_image' => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'national_id_image' => 'required|image|mimes:jpg,jpeg,png|max:4096',
        ];


    }
    public function messages()
    {
        return [
            'phone.regex' => 'The phone number must start (09) and contain 10 digits.'
            ,
            'phone.unique' => 'The phone number has already used.',
            'password.min' => 'Password must be at least 6 characters',
            'password.confirmed' => 'The password confirmation does not match.',
            'profile_image.image' => 'Profile image must be a valid image file.',
            'profile_image.mimes' => 'Profile image must be a JPG or PNG file.',
            'profile_image.max' => 'Profile image must not exceed 2MB.',
            'national_id_image.image' => 'National ID image must be a valid image file.',
            'national_id_image.mimes' => 'National ID image must be a JPG or PNG file.',
            'national_id_image.max' => 'National ID image must not exceed 4MB.',
        ];
    }
}
