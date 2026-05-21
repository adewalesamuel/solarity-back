<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePageRequest extends FormRequest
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
			'name' => 'required|string',
			'slug' => 'nullable|string|unique:pages',
			'keywords' => 'required|string',
			'description' => 'nullable|string',
			'content' => 'required|string',
			'is_published' => 'required|boolean',
			'page_id' => 'required|integer|exists:pages,id',

        ];
    }
}
