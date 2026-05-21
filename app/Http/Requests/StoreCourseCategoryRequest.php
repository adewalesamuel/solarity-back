<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCourseCategoryRequest extends FormRequest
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
			'slug' => 'nullable|string|unique:course_categories',
			'name' => 'required|string',
			'description' => 'nullable|string',
			'course_category_id' => 'nullable|integer|exists:course_categories,id',

        ];
    }
}
