<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateArticleRequest extends FormRequest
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
			'title' => 'nullable|string',
			'slug' => 'nullable|string',
			'excerpt' => 'nullable|string',
			'content' => 'nullable|string',
			'time_estimate' => 'nullable|integer',
			'tag_list' => 'nullable|json',
			'blog_category_id' => 'nullable|integer|exists:blog_categories,id',
			'admin_id' => 'nullable|integer|exists:admins,id',
			
        ];
    }
}