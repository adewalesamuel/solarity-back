<?php

namespace App\Http\Controllers;

use App\Models\Device;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Solarity\OrderStatusType;
use App\Solarity\ProductType;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function app_analytics(Request $request) {
        $data = [
            'user_count' => User::count(),
            'product_count' => Product::where('type', ProductType::PRODUCT)->count(),
            'service_count' => Product::where('type', ProductType::SERVICE)->count(),
            'order_validated_count' => Order::where('status', OrderStatusType::VALIDATED)
            ->orWhere('status', OrderStatusType::IN_DELIVERY)->count(),
            'order_delivered_count' => Order::where('status', OrderStatusType::DELIVERED)->count(),
            'device_count' => Device::count(),
            'revenu_amount' => Order::where('status', OrderStatusType::VALIDATED)
            ->orWhere('status', OrderStatusType::IN_DELIVERY)
            ->orWhere('status', OrderStatusType::DELIVERED)->sum('amount'),
        ];

        return response()->json($data, 200);
    }
}
