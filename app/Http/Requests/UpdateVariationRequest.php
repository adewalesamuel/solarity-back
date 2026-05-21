<?php

namespace App\Http\Requests;

use App\Solarity\VariationType;
use Illuminate\Foundation\Http\FormRequest;

class UpdateVariationRequest extends FormRequest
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
        $variations = join(',', VariationType::getVariationTypeList());

        return [
            'name' => 'nullable|string',
			'slug' => 'nullable|string',
			'type' => "nullable|string|in:$variations",
			'description' => 'nullable|string',
			'icon_img_url' => 'nullable|string',
			'display_img_url' => 'nullable|string',

        ];
    }
}
