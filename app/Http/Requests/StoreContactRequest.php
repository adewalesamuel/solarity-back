<?php

namespace App\Http\Requests;

use App\Brevo\Brevo;
use Illuminate\Foundation\Http\FormRequest;

class StoreContactRequest extends FormRequest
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
        $brevo_list = array_keys(Brevo::$listNameIdMap);

        return [
            'name' => 'nullable|string',
			'email' => 'required|string',
			'phone_number' => 'nullable|string',
			'type' => 'nullable|string',
			'address' => 'nullable|string',
			'city_id' => 'nullable|integer|exists:cities,id',
            'subject' => 'nullable|string',
            'message' => 'nullable|string',
            'brevo_type' => "nullable|string|in:$brevo_list[0],$brevo_list[1],$brevo_list[2],$brevo_list[3],$brevo_list[4]",

        ];
    }
}
