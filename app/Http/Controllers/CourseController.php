<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Course;
use App\Http\Auth;
use App\Http\Requests\StoreCourseRequest;
use App\Http\Requests\UpdateCourseRequest;


class CourseController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
    	$courses = Course::with(['course_category', 'admin'])
        ->orderBy('created_at', 'desc');

        if ($request->input('page') == null ||
            $request->input('page') == '') {
            $courses = $courses->get();
        } else {
            $courses = $courses->paginate();
        }

        $data = [
            'success' => true,
            'courses' => $courses
        ];

        return response()->json($data);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreCourseRequest $request)
    {
        $validated = $request->validated();

        $course = new Course;

        $course->name = $validated['name'] ?? null;
		$course->slug = $validated['name'] ?? null;
		$course->description = $validated['description'] ?? null;
		$course->content = $validated['content'] ?? null;
		$course->duration = $validated['duration'] ?? null;
		$course->admin_id = $validated['admin_id'] ?? null;
		$course->display_img_url = $validated['display_img_url'] ?? null;
		$course->course_category_id = $validated['course_category_id'] ?? null;
		$course->video_url = $validated['video_url'] ?? null;
		$course->video_type = $validated['video_type'] ?? null;

        $course->save();

        $data = [
            'success'       => true,
            'course'   => $course
        ];

        return response()->json($data);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Course  $course
     * @return \Illuminate\Http\Response
     */
    public function show(Course $course)
    {
        $data = [
            'success' => true,
            'course' => $course
        ];

        return response()->json($data);
    }

    public function show_by_slug(string $slug)
    {
        $current_course = Course::where('slug', $slug)
        ->with(['admin','course_category'])->firstOrFail();
        $current_course['previous'] = $current_course->previous();
        $current_course['next'] = $current_course->next();

        $data = [
            'success' => true,
            'course' => $current_course
        ];

        return response()->json($data);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Course  $course
     * @return \Illuminate\Http\Response
     */
    public function edit(Course $course)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Course  $course
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateCourseRequest $request, Course $course)
    {
        $validated = $request->validated();

        $course->name = $validated['name'] ?? null;
		$course->slug = $validated['name'] ?? null;
		$course->description = $validated['description'] ?? null;
		$course->content = $validated['content'] ?? null;
		$course->duration = $validated['duration'] ?? null;
		$course->admin_id = $validated['admin_id'] ?? null;
		$course->display_img_url = $validated['display_img_url'] ?? null;
		$course->course_category_id = $validated['course_category_id'] ?? null;
		$course->video_url = $validated['video_url'] ?? null;
		$course->video_type = $validated['video_type'] ?? null;

        $course->save();

        $data = [
            'success'       => true,
            'course'   => $course
        ];

        return response()->json($data);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Course  $course
     * @return \Illuminate\Http\Response
     */
    public function destroy(Course $course)
    {
        $course->delete();

        $data = [
            'success' => true,
            'course' => $course
        ];

        return response()->json($data);
    }
}
