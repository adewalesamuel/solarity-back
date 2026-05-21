<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductVariationRequest extends FormRequest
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
            'product_id' => 'nullable|integer|exists:products,id',
			'variation_id' => 'nullable|integer|exists:variations,id',
			'value' => 'nullable|string',
			'details' => 'nullable|string',
			'unit_price' => 'nullable|integer',

        ];
    }
}
