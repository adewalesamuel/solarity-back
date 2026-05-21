<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePromoCodeRequest extends FormRequest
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
            'code' => 'nullable|string|unique:promo_codes',
			'reduction_rate' => 'nullable|decimal:2',
			'expiration_date' => 'nullable|date',
			'num_use' => 'nullable|integer',
			
        ];
    }
}