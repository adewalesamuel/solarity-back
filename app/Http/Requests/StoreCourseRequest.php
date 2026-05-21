<?php

namespace App\Http\Requests;

use App\Solarity\CourseVideoType;
use Illuminate\Foundation\Http\FormRequest;

class StoreCourseRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $youtube = CourseVideoType::YOUTUBE;
        $vimeo = CourseVideoType::VIMEO;
        $self_hosting = CourseVideoType::SELF_HOSTING;
        $other = CourseVideoType::OTHER;
        return [
            'name' => 'required|string',
			'slug' => 'nullable|string|unique:courses',
			'description' => 'nullable|string',
			'display_img_url' => 'nullable|string',
            'content' => 'nullable|string',
            'duration' => 'nullable|integer',
            'admin_id' => 'required|integer|exists:admins,id',
			'course_category_id' => 'required|integer|exists:course_categories,id',
            'video_url' => 'nullable|string',
            'video_type' => "nullable|string|in:$youtube,$vimeo,$self_hosting,$other",

        ];
    }
}
