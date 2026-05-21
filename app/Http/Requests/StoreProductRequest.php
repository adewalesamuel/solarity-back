<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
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
            'img_url' => 'required|string',
			'img_url_list' => 'required|array',
			'img_url_list.*' => 'required|string',
			'name' => 'required|string',
			'slug' => 'nullable|string|unique:products',
			'type' => 'required|string',
			'primary_price' => 'required|decimal:2',
			'other_price' => 'nullable|decimal:2',
			'full_price' => 'nullable|decimal:2',
			'first_deposit_amount' => 'nullable|decimal:2',
			'discount_amount' => 'nullable|decimal:2',
			'discount_end_date' => 'nullable|date',
			'primary_period' => 'nullable|integer',
			'other_period' => 'nullable|integer',
			'full_period' => 'nullable|integer',
			'details' => 'required|string',
			'description' => 'nullable|string',
			'excerpt' => 'required|string',
			'feature_list' => 'nullable|array',
            'amount_in_stock' => 'nullable|integer',
			'characteristic_list' => 'nullable|array',
			'has_documents' => 'nullable|boolean',
			'technical_doc_url' => 'nullable|string',
			'product_category_id' => 'required|integer|exists:product_categories,id',

        ];
    }
}
