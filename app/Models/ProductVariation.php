<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProductVariation extends Model
{
    use HasFactory, SoftDeletes;
            
	public function product()
	{
		return $this->belongsTo(Product::class); 
	}
	public function variation()
	{
		return $this->belongsTo(Variation::class); 
	}
}