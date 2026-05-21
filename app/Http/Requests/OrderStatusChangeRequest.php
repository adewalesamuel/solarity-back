<?php

namespace App\Http\Requests;

use App\Solarity\OrderStatusType;
use Illuminate\Foundation\Http\FormRequest;

class OrderStatusChangeRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $pending = OrderStatusType::PENDING;
        $validated = OrderStatusType::VALIDATED;
        $delivered = OrderStatusType::DELIVERED;
        $canceled = OrderStatusType::CANCELED;
        $in_delivery = OrderStatusType::IN_DELIVERY;
        $rejected = OrderStatusType::REJECTED;
        $returned = OrderStatusType::RETURNED;

        return [
            'status' => "required|string|in:$pending,$validated,$delivered,$canceled,$in_delivery,$rejected,$returned"
        ];
    }
}
