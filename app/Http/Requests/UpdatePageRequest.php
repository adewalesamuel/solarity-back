<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePageRequest extends FormRequest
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
			'name' => 'nullable|string',
			'slug' => 'nullable|string',
			'keywords' => 'nullable|string',
			'description' => 'nullable|string',
			'content' => 'nullable|string',
			'is_published' => 'nullable|boolean',
			'page_id' => 'nullable|integer|exists:pages,id',
			
        ];
    }
}