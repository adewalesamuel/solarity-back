<?php

namespace App\Models;

use App\Casts\Slug;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Course extends Model
{
    use HasFactory, SoftDeletes;

	public function course_category()
	{
		return $this->belongsTo(CourseCategory::class);
	}

    /**
     * Get the admin that owns the Course
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function admin()
    {
        return $this->belongsTo(Admin::class);
    }

    public function previous() {
        return Course::latest()->where('id', '<', $this->id)->first();
    }

    public function next() {
        return Course::where('id', '>', $this->id)->first();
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
