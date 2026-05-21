<?php

namespace App\Models;

use App\Casts\Slug;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Country extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * Get all of the citys for the Country
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function citys()
    {
        return $this->hasMany(City::class);
    }

}
