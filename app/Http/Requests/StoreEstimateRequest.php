<?php

namespace App\Http\Requests;

use App\Solarity\EstimateStatus;
use Illuminate\Foundation\Http\FormRequest;

class StoreEstimateRequest extends FormRequest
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
        $estimate_statues = join(',', EstimateStatus::getEstimateStatusList());

        return [
            'number' => 'nullable|string',
			'subject' => 'nullable|string',
			'date' => 'required|date',
			'footer' => 'nullable|string',
            'amount' => 'required|decimal:2',
			'description' => 'nullable|string',
			'status' => "nullable|string|in:$estimate_statues",
			'user_id' => 'required|integer|exists:users,id',
			'admin_id' => 'nullable|integer|exists:ædmins,id',

        ];
    }
}
