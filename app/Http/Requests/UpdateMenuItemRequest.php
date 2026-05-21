<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMenuItemRequest extends FormRequest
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
            'icon_img_url' => 'nullable|string',
			'name' => 'nullable|string',
			'slug' => 'nullable|string',
			'type' => 'nullable|string',
			'menu_item_id' => 'nullable|integer|exists:menu_items,id',
			'menu_id' => 'nullable|integer|exists:menus,id',
			
        ];
    }
}