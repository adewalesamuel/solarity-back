<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreParamRequest extends FormRequest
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
            'site_name' => 'required|string',
			'site_logo' => 'required|string',
			'site_slogan' => 'required|string',
			'primary_color' => 'required|string',
			'secondary_color' => 'required|string',
			'default_color' => 'required|string',
			'accent_color' => 'required|string',
			'font_family' => 'required|string',
			'product_tax' => 'required|integer',
			'copy_text' => 'required|string',
			'max_gift_point' => 'required|integer',
			'single_gift_point' => 'required|integer',
			'state' => 'required|string',
			
        ];
    }
}