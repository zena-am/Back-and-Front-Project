<?php

namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
class ApartmentRequest extends FormRequest
{
    protected function failedValidation(\Illuminate\Contracts\Validation\Validator $validator)
    {
        throw new \Illuminate\Http\Exceptions\HttpResponseException(
            response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ], 422)
        );
    }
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
    public function rules(): array
    {//
        return [

            'governorate' => 'required|string',
            'city' => 'required|string',
            'area' => 'string',
            'image' => 'image|mimes:jpg,jpeg,png|max:2048',
            'monthly_rent' => 'required|string',
            'available_from' => 'required|date|after_or_equal:today',
            'available_to' => 'required|date|after:start_date',
        ];
    }
    public function messages()
    {
        return [
            'governorate.required' => 'the governorate is required.',
            'city.required' => 'The city is required field.',
            'image.image' => 'image must be a valid image file.',
            'monothly_rent' => 'monothly rent is required be helpful ser.',
            'available_from.date' => 'please enter a valid date.',
            'available_from.after_or_equal' => 'Start date must be today or later.',
            'available_to.date' => 'please enter a valid date.',
            'available_to.after' => 'End date must be after the start date.',

        ];




    }
}
