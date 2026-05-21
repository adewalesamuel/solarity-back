<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateUserRequest extends FormRequest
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
            'profile_img_url' => 'nullable|string',
			'name' => 'nullable|string',
			'phone_number' => 'nullable|string',
			'email' => 'nullable|string',
			'address' => 'nullable|string',
			'street' => 'nullable|string',
			'postal_code' => 'nullable|string',
			'city' => 'nullable|string',
			'referral_code' => 'nullable|string',
			'type' => 'nullable|string',
			'is_active' => 'nullable|boolean',
			'can_receive_mail' => 'nullable|boolean',
			'password' => 'nullable|string',
			'city_id' => 'nullable|integer|exists:cities,id',
            'id_card_img_url' => 'nullable|string',
            'proof_of_residence_doc_url' => 'nullable|string'

        ];
    }
}
