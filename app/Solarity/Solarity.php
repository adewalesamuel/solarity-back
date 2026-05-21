<?php

namespace App\Solarity;

use App\Models\Contract;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class Solarity
{
    const SOLARITY_PLUS_SLUG = 'solarity-plus';
    const SOLARITY_PLUS_X1_SLUG = 'solarity-plus-x1';
    const SOLARITY_PLUS_X2_SLUG = 'solarity-plus-x2';
    const SOLARITY_PLUS_X3_SLUG = 'solarity-plus-x3';
    const SOLARITY_PLUS_X4_SLUG = 'solarity-plus-x4';
    const SOLARITY_PLUS_X5_SLUG = 'solarity-plus-x5';
    const SOLARITY_PLUS_X6_SLUG = 'solarity-plus-x6';
    const SOLARITY_PLUS_X7_SLUG = 'solarity-plus-x7';
    const SOLARITY_PLUS_X8_SLUG = 'solarity-plus-x8';
    const SOLARITY_PLUS_X9_SLUG = 'solarity-plus-x9';
    const SOLARITY_PLUS_X10_SLUG = 'solarity-plus-x10';

    const SOLARITY_PLUS_PROXICE_SLUG = 'solarity-plus-proxice';

    const SOLARITY_ASSURE_SLUG = 'solarity-assure';

    const STRIPE_SUBSCRIPTION_NAME = "default";

    const STRIPE_SUBSCRIPTION_PRICE_ID = 'price_1PlD08DDw3y8tQtZeOOergWR';
    const STRIPE_SUBSCRIPTION_X1_PRICE_ID = 'price_1PlD08DDw3y8tQtZeOOergWR';
    const STRIPE_SUBSCRIPTION_X2_PRICE_ID = 'price_1Qw20HDDw3y8tQtZ4EEYHQ8c';
    const STRIPE_SUBSCRIPTION_X3_PRICE_ID = 'price_1Qw21LDDw3y8tQtZyBidIxKH';
    const STRIPE_SUBSCRIPTION_X4_PRICE_ID = 'price_1R3bLpDDw3y8tQtZW19i4y0L';
    const STRIPE_SUBSCRIPTION_X5_PRICE_ID = 'price_1R3bM8DDw3y8tQtZguMJsreW';
    const STRIPE_SUBSCRIPTION_X6_PRICE_ID = 'price_1R3bMMDDw3y8tQtZd89PikEN';
    const STRIPE_SUBSCRIPTION_X7_PRICE_ID = 'price_1R3bMaDDw3y8tQtZuCm2G2hK';
    const STRIPE_SUBSCRIPTION_X8_PRICE_ID = 'price_1R3bMxDDw3y8tQtZa33qsr4d';
    const STRIPE_SUBSCRIPTION_X9_PRICE_ID = 'price_1R3bNSDDw3y8tQtZH3iMR03f';
    const STRIPE_SUBSCRIPTION_X10_PRICE_ID = 'price_1R3bNfDDw3y8tQtZ4P1NTQxY';

    const STRIPE_PROXICE_SUBSCRIPTION_PRICE_ID = 'price_1PyByZDDw3y8tQtZB2xwBE5B';
    const STRIPE_TEST_SUBSCRIPTION_PRICE_ID = 'price_1Po8m2AoPuYAyHdPVd5vVTqf';
    const STRIPE_ASSURE_SUBSCRIPTION_PRICE_ID = 'price_1QLn9yDDw3y8tQtZBsnzlrrO';

    const SOLARITY_PLUS_CONTRACT_NAME = "Contrat Abonnement Station Solaire";
    const SOLARITY_ASSURE_CONTRACT_NAME = "Contrat Solarity Assurance";

    const SOLARITY_PLUS_CONTRACT_VIEW = 'contracts.solarity-plus';
    const SOLARITY_PLUS_ASSURE_VIEW = 'contracts.solarity-assure';

    const MAX_SOLARITY_PLUS_ORDER_QUANTITY = 10;
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
    }

    public static function generateContract_v2(
        Contract $contract,
        int $order_quantity,
        string $contract_view): string {

        $file_name = Str::random(30) . ".pdf";
        $pdf = Pdf::loadView($contract_view, [
            "user" => $contract->user,
            "order_quantity" => $order_quantity,
            "date" => Carbon::parse($contract->created_at)
            ->locale(config('app.locale'))->isoFormat('LL')
        ]);

        $pdf->save($file_name, 'public');

        return $file_name;
    }

    public static function generateContract(
        Contract $contract, string $contract_view): string {
        $file_name = Str::random(30) . ".pdf";
        $pdf = Pdf::loadView($contract_view, [
            "user" => $contract->user,
            "date" => Carbon::parse($contract->created_at)
            ->locale(config('app.locale'))->isoFormat('LL')
        ]);

        $pdf->save($file_name, 'public');

        return $file_name;
    }


    public static function getContractTypeName($slug): string {
        $contract_type_name = '';

        switch ($slug) {
            case self::SOLARITY_PLUS_SLUG:
                $contract_type_name = self::SOLARITY_PLUS_CONTRACT_NAME;
                break;
            case self::SOLARITY_ASSURE_SLUG:
                $contract_type_name = self::SOLARITY_ASSURE_CONTRACT_NAME;
                break;
            default:
                $contract_type_name = self::SOLARITY_PLUS_CONTRACT_NAME;
        }

        return $contract_type_name;
    }

    public static function getPriceId(string $slug): string {
        $price_id = '';

        switch ($slug) {
            case self::SOLARITY_PLUS_SLUG:
                $price_id = self::STRIPE_SUBSCRIPTION_PRICE_ID;
                break;
            case self::SOLARITY_PLUS_X1_SLUG:
                $price_id = self::STRIPE_SUBSCRIPTION_PRICE_ID;
                break;
            case self::SOLARITY_PLUS_X2_SLUG:
                $price_id = self::STRIPE_SUBSCRIPTION_X2_PRICE_ID;
                break;
            case self::SOLARITY_PLUS_X3_SLUG:
                $price_id = self::STRIPE_SUBSCRIPTION_X3_PRICE_ID;
                break;
            case self::SOLARITY_PLUS_X4_SLUG:
                $price_id = self::STRIPE_SUBSCRIPTION_X4_PRICE_ID;
                break;
            case self::SOLARITY_PLUS_X5_SLUG:
                $price_id = self::STRIPE_SUBSCRIPTION_X5_PRICE_ID;
                break;
            case self::SOLARITY_PLUS_X6_SLUG:
                $price_id = self::STRIPE_SUBSCRIPTION_X6_PRICE_ID;
                break;
            case self::SOLARITY_PLUS_X7_SLUG:
                $price_id = self::STRIPE_SUBSCRIPTION_X7_PRICE_ID;
                break;
            case self::SOLARITY_PLUS_X8_SLUG:
                $price_id = self::STRIPE_SUBSCRIPTION_X8_PRICE_ID;
                break;
            case self::SOLARITY_PLUS_X9_SLUG:
                $price_id = self::STRIPE_SUBSCRIPTION_X9_PRICE_ID;
                break;
            case self::SOLARITY_PLUS_X10_SLUG:
                $price_id = self::STRIPE_SUBSCRIPTION_X10_PRICE_ID;
                break;
            case self::SOLARITY_PLUS_PROXICE_SLUG:
                $price_id = self::STRIPE_PROXICE_SUBSCRIPTION_PRICE_ID;
                break;
            case self::SOLARITY_ASSURE_SLUG:
                $price_id = self::STRIPE_ASSURE_SUBSCRIPTION_PRICE_ID;
                break;
            default:
                $price_id = self::STRIPE_SUBSCRIPTION_PRICE_ID;
        }

        return $price_id;
    }

    public static function getContractViewName(string $slug): string  {
        $contract_view_name = '';

        switch ($slug) {
            case self::SOLARITY_PLUS_SLUG:
                $contract_view_name = self::SOLARITY_PLUS_CONTRACT_VIEW;
                break;
            case self::SOLARITY_PLUS_PROXICE_SLUG:
                $contract_view_name = self::SOLARITY_PLUS_CONTRACT_VIEW;
                break;
            case self::SOLARITY_ASSURE_SLUG:
                $contract_view_name = self::SOLARITY_PLUS_ASSURE_VIEW;
                break;
            default:
                $contract_view_name = self::SOLARITY_PLUS_CONTRACT_VIEW;
        }

        return $contract_view_name;
    }

    public static function getSolairtyPlusSlugByOrder(int $orderQuantity): string {
        $maxQuantity = self::MAX_SOLARITY_PLUS_ORDER_QUANTITY;
        $quantity = $orderQuantity > $maxQuantity ? $maxQuantity : $orderQuantity;

        return self::SOLARITY_PLUS_SLUG . "-x$quantity";
    }

    public static function getProductBaseSlug(string $category_slug): string {
        $batterie_type = ProductCategoryType::BATTERIE;

        if ($category_slug === $batterie_type) return "$batterie_type";
        return "produits";
    }
}
