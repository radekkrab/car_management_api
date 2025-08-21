<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CarUpdateRequest extends FormRequest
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
     */
    public function rules(): array
    {
        return [
            'car_brand_id' => ['required', 'integer', 'exists:car_brands,id'],
            'car_model_id' => ['required', 'integer', 'exists:car_models,id'],
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'year' => ['nullable', 'integer'],
            'mileage' => ['nullable', 'integer'],
            'color' => ['nullable', 'string'],
        ];
    }
}
