<?php

namespace App\Http\Requests;

use App\Solarity\PeriodType;
use Illuminate\Foundation\Http\FormRequest;

class StoreOrderRequest extends FormRequest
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
        $full = PeriodType::FULL;
        $other = PeriodType::OTHER;
        $primary = PeriodType::PRIMARY;

        return [
            'product_id' => 'nullable|integer|exists:products,id',
            'estimate_id' => 'nullable|integer|exists:estimates,id',
			'user_id' => 'nullable|integer|exists:users,id',
			'amount' => 'nullable|decimal:2',
			'status' => 'nullable|string',
			'type' => 'nullable|string',
            'quantity' => 'nullable|integer',
            'end_subscription_date' => 'nullable|date',
            'period_type' => "nullable|string|in:$full,$other,$primary",
            'promo_code' => 'nullable|string|exists:promo_codes,code'
        ];
    }
}
