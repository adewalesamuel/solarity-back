<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMenuItemRequest extends FormRequest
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
			'name' => 'required|string',
			'slug' => 'nullable|string|unique:menu_items',
			'type' => 'required|string',
			'menu_item_id' => 'required|integer|exists:menu_items,id',
			'menu_id' => 'required|integer|exists:menus,id',

        ];
    }
}
