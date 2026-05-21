<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateParamRequest extends FormRequest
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
            'site_name' => 'nullable|string',
			'site_logo' => 'nullable|string',
			'site_slogan' => 'nullable|string',
			'primary_color' => 'nullable|string',
			'secondary_color' => 'nullable|string',
			'default_color' => 'nullable|string',
			'accent_color' => 'nullable|string',
			'font_family' => 'nullable|string',
			'product_tax' => 'nullable|integer',
			'copy_text' => 'nullable|string',
			'max_gift_point' => 'nullable|integer',
			'single_gift_point' => 'nullable|integer',
			'state' => 'nullable|string',
			
        ];
    }
}