<?php

namespace App\Repository;

use App\Models\Contract;
use App\Models\ContractType;
use App\Models\Order;
use App\Models\User;
use App\Solarity\Solarity;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class ContractRepostory
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }


    public static function makeContractByOrder(User $auth_user, Order $order) {
        $contract_data = [];
        $contract_data['user_id'] = $auth_user->id;
        $product_slug = $order->product->slug;

        $contract_type = ContractType::where(
            'name', Solarity::getContractTypeName($product_slug))
            ->first();
        $contract_data['contract_type_id'] = $contract_type?->id;

        $contract = self::store_v2($contract_data);
        $file_name = Solarity::generateContract_v2(
            $contract,
            $order->quantity,
            Solarity::getContractViewName($product_slug)
        );
        $contract->file_url =  config('app.url') . '/storage/' . $file_name;

        $contract->save();

        return $contract;
    }

    public static function store_v2($validated): Contract {
        $contract = new Contract;

        $contract->contract_type_id = $validated['contract_type_id'] ?? null;
		$contract->user_id = $validated['user_id'] ?? null;
		$contract->file_url = 'http://';
		$contract->is_signed = $validated['is_signed'] ?? false;

        $contract->save();

        return $contract;

    }

    public static function store($validated): Contract {
        $contract = new Contract;

        $contract->contract_type_id = $validated['contract_type_id'] ?? null;
		$contract->user_id = $validated['user_id'] ?? null;
		$contract->file_url = 'http://';
		$contract->is_signed = $validated['is_signed'] ?? false;

        $contract->save();

        $file_name = Str::random(30) . ".pdf";
        $pdf = Pdf::loadView('contract', [
            "user" => $contract->user,
            "date" => Carbon::parse($contract->created_at)
            ->locale(config('app.locale'))->isoFormat('LL')
        ]);

        $pdf->save($file_name, 'public');

        $contract->file_url =  config('app.url') . '/storage/' . $file_name;

        $contract->save();

        return $contract;
    }
}
