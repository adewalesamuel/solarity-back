<?php

namespace App\Models;

use App\Casts\Slug;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BlogCategory extends Model
{
    use HasFactory, SoftDeletes;

	public function blog_category()
	{
		return $this->belongsTo(BlogCategory::class);
	}

    /**
     * Get all of the blog_category for the BlogCategory
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function blog_categorys()
    {
        return $this->hasMany(BlogCategory::class);
    }

    /**
     * Get all of the articles for the BlogCategory
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function articles()
    {
        return $this->hasMany(Article::class);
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
        ];
    }
}
