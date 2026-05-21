<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBlogCategoryRequest extends FormRequest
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
            'display_img_url' => 'nullable|string',
			'logo_img_url' => 'nullable|string',
			'name' => 'required|string',
			'description' => 'nullable|string',
			'slug' => 'nullable|string|unique:blog_categories',
			'blog_category_id' => 'required|integer|exists:blog_categories,id',

        ];
    }
}
