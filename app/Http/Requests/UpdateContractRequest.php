<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateContractRequest extends FormRequest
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
            'contract_type_id' => 'nullable|integer|exists:contract_types,id',
			'user_id' => 'nullable|integer|exists:users,id',
			'file_url' => 'nullable|string',
			'is_signed' => 'nullable|boolean',
			
        ];
    }
}