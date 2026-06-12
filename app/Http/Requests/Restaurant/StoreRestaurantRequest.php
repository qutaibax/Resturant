<?php

namespace App\Http\Requests\Restaurant;

use Illuminate\Foundation\Http\FormRequest;

class StoreRestaurantRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:255'],

            'type_id' => [
                'required',
                'integer',
                'exists:types,id'
            ],

            'city_name' => [
                'required',
                'string',
                'max:255'
            ],

            'location' => [
                'required',
                'string',
                'max:500'
            ],

            'phone_number' => [
                'required',
                'string',
                'max:20'
            ],

            'initial_rating' => [
                'required',
                'numeric',
                'min:0',
                'max:5'
            ],

            'open_time' => [
                'required',
                'date_format:H:i'
            ],

            'close_time' => [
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
