<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductRequest extends FormRequest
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
            'img_url' => 'nullable|string',
			'img_url_list' => 'nullable|array',
			'img_url_list.*' => 'nullable|string',
			'name' => 'nullable|string',
			'slug' => 'nullable|string',
			'type' => 'nullable|string',
			'primary_price' => 'nullable|decimal:2',
			'other_price' => 'nullable|decimal:2',
			'full_price' => 'nullable|decimal:2',
			'first_deposit_amount' => 'nullable|decimal:2',
			'discount_amount' => 'nullable|decimal:2',
			'discount_end_date' => 'nullable|date',
			'primary_period' => 'nullable|integer',
			'other_period' => 'nullable|integer',
			'full_period' => 'nullable|integer',
			'details' => 'nullable|string',
			'description' => 'nullable|string',
			'excerpt' => 'nullable|string',
			'feature_list' => 'nullable|array',
            'amount_in_stock' => 'nullable|integer',
			'characteristic_list' => 'nullable|array',
			'has_documents' => 'nullable|boolean',
			'technical_doc_url' => 'nullable|string',
			'product_category_id' => 'nullable|integer|exists:product_categories,id',

        ];
    }
}
