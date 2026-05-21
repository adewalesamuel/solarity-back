<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EstimateProduct extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'estimate_product';

	public function product()
	{
		return $this->belongsTo(Product::class);
	}
	public function estimate()
	{
		return $this->belongsTo(Estimate::class);
	}
}
