<?php

namespace App\Http\Requests;

use App\Solarity\VariationType;
use Illuminate\Foundation\Http\FormRequest;

class StoreVariationRequest extends FormRequest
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
        $variation_types = join(',', VariationType::getVariationTypeList());

        return [
            'name' => 'required|string',
			'slug' => 'nullable|string|unique:variations',
			'type' => "nullable|string|in:$variation_types",
			'description' => 'nullable|string',
			'icon_img_url' => 'nullable|string',
			'display_img_url' => 'nullable|string',

        ];
    }
}
