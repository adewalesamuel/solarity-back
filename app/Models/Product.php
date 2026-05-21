<?php

namespace App\Models;

use App\Casts\Slug;
use Illuminate\Database\Eloquent\Casts\AsArrayObject;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory, SoftDeletes;

	public function product_category()
	{
		return $this->belongsTo(ProductCategory::class);
	}

    /**
     * The variations that belong to the Product
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function variations()
    {
        return $this->belongsToMany(Variation::class)
        ->withPivot('value', 'details', 'unit_price');
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'slug' => Slug::class,
            'feature_list' => AsArrayObject::class,
            'img_url_list' => AsArrayObject::class,
            'characteristic_list' => AsArrayObject::class
        ];
    }


}
