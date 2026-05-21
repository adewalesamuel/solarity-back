<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCountryRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'flag_icon_url' => 'nullable|string',
			'name' => 'required|string',
			'slug' => 'nullable|string|unique:countries',
			'phone_code' => 'required|string|unique:countries',

        ];
    }
}
