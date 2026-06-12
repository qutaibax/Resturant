<?php

declare(strict_types=1);

namespace App\Http\Requests\Restaurant;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRestaurantRequest extends FormRequest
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
            'name' => ['sometimes', 'required', 'string', 'max:255'],

            'type_id' => [
                'sometimes',
                'required',
                'integer',
                'exists:types,id'
            ],

            'city_name' => [
                'sometimes',
                'required',
                'string',
                'max:255'
            ],

            'location' => [
                'sometimes',
                'required',
                'string',
                'max:500'
            ],

            'phone_number' => [
                'sometimes',
                'required',
                'string',
                'max:20'
            ],

            'initial_rating' => [
                'sometimes',
                'required',
                'numeric',
                'min:0',
                'max:5'
            ],

            'open_time' => [
                'sometimes',
                'required',
                'date_format:H:i'
            ],

            'close_time' => [
                'sometimes',
                'required',
                'date_format:H:i'
            ],

            'description' => [
                'nullable',
                'string'
            ],
        ];
    }
}
