<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreArticleRequest extends FormRequest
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
			'title' => 'required|string',
			'slug' => 'nullable|string|unique:articles',
			'excerpt' => 'required|string',
			'content' => 'required|string',
			'time_estimate' => 'required|integer',
			'tag_list' => 'required|json',
			'blog_category_id' => 'required|integer|exists:blog_categories,id',
			'admin_id' => 'required|integer|exists:admins,id',

        ];
    }
}
