<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Cart extends Model
{
    use HasFactory, SoftDeletes;

    /**
    * The attributes that aren't mass assignable.
    *
    * @var array<string>|bool
    */
    protected $guarded = [];

	public function product()
	{
		return $this->belongsTo(Product::class);
	}
	public function user()
	{
		return $this->belongsTo(User::class);
	}

    public function setQuantifiedAmount(float $price) {
        $this->amount = $price * $this->quantity;
    }

    public function addFirstDepositAmount(Product $product) {
        $this->amount += $product->first_deposit_amount * $this->quantity;
    }

}
