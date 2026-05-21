<?php

namespace App\Models;

use App\Solarity\PeriodType;
use App\Solarity\Solarity;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use HasFactory, SoftDeletes;

	public function product()
	{
		return $this->belongsTo(Product::class);
	}
	public function user()
	{
		return $this->belongsTo(User::class);
	}

    /**
     * Get the invoice associated with the Order
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function invoice()
    {
        return $this->hasOne(Invoice::class);
    }

    /**
     * The products that belong to the Order
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function products()
    {
        return $this->belongsToMany(Product::class);
    }

    public function setQuantifiedAmount(float|null $price) {
        if ($price == null) $price = 0;
        $this->amount = $price * $this->quantity;
    }

    public function addFirstDepositAmount(Product $product) {
        $quantity = $product->slug === Solarity::SOLARITY_PLUS_SLUG ? 1 : $this->quantity;
        $this->amount += $product->first_deposit_amount * $quantity;
    }

    public function removeFirstDepositAmount(Product $product) {
        if (!$product->first_deposit_amount ||
        $product->first_deposit_amount < 1) return;
        
        $this->amount = $this->amount - $product->first_deposit_amount;
    }

    public function setSubscriptionAmountAndDate(string $period_type, Product $product) {
        switch ($period_type) {
            case PeriodType::FULL:
                $this->setQuantifiedAmount($product->full_price);

                break;
            case PeriodType::OTHER;
                $this->setQuantifiedAmount($product->other_price);
                $this->end_subscription_date = Carbon::today()
                ->addMonth($product->other_period);

                break;
            case PeriodType::PRIMARY:
                $this->setQuantifiedAmount($product->primary_price);
                $this->end_subscription_date = Carbon::today()
                ->addMonth($product->primary_period);

                break;
            default:
                $this->setQuantifiedAmount($product->primary_price);
                break;
        }
    }

    public function applyPromoCode(PromoCode $promoCode) {
        $this->amount -= ($promoCode->reduction_rate/100) * $this->amount;
    }

    public function attachProductList(array $product_id_list) {
        foreach ($product_id_list as $product_id) {
            $this->products()->attach($product_id);
        }
    }
}
