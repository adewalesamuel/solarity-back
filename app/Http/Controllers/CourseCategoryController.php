<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\CourseCategory;
use App\Http\Auth;
use App\Http\Requests\StoreCourseCategoryRequest;
use App\Http\Requests\UpdateCourseCategoryRequest;


class CourseCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
    	$course_categorys = CourseCategory::with(['course_category'])
        ->orderBy('created_at', 'desc');

        if ($request->input('page') == null ||
            $request->input('page') == '') {
            $course_categorys = $course_categorys->get();
        } else {
            $course_categorys = $course_categorys->paginate();
        }

        $data = [
            'success' => true,
            'course_categorys' => $course_categorys
        ];

        return response()->json($data);
    }

    public function course_index(Request $request, CourseCategory $course_category) {
        $data = [
            'success' => true,
            'courses' => $course_category->courses()->with(['course_category'])
            ->orderBy('created_at', 'desc')->paginate()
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
    public function store(StoreCourseCategoryRequest $request)
    {
        $validated = $request->validated();

        $course_category = new CourseCategory;

        $course_category->display_img_url = $validated['display_img_url'] ?? null;
		$course_category->logo_img_url = $validated['logo_img_url'] ?? null;
		$course_category->slug = $validated['name'] ?? null;
		$course_category->name = $validated['name'] ?? null;
		$course_category->description = $validated['description'] ?? null;
		$course_category->course_category_id = $validated['course_category_id'] ?? null;

        $course_category->save();

        $data = [
            'success'       => true,
            'course_category'   => $course_category
        ];

        return response()->json($data);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\CourseCategory  $course_category
     * @return \Illuminate\Http\Response
     */
    public function show(CourseCategory $course_category)
    {
        $data = [
            'success' => true,
            'course_category' => $course_category
        ];

        return response()->json($data);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\CourseCategory  $course_category
     * @return \Illuminate\Http\Response
     */
    public function edit(CourseCategory $course_category)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\CourseCategory  $course_category
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateCourseCategoryRequest $request, CourseCategory $course_category)
    {
        $validated = $request->validated();

        $course_category->display_img_url = $validated['display_img_url'] ?? null;
		$course_category->logo_img_url = $validated['logo_img_url'] ?? null;
		$course_category->slug = $validated['name'] ?? null;
		$course_category->name = $validated['name'] ?? null;
		$course_category->description = $validated['description'] ?? null;
		$course_category->course_category_id = $validated['course_category_id'] ?? null;

        $course_category->save();

        $data = [
            'success'       => true,
            'course_category'   => $course_category
        ];

        return response()->json($data);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\CourseCategory  $course_category
     * @return \Illuminate\Http\Response
     */
    public function destroy(CourseCategory $course_category)
    {
        $course_category->delete();

        $data = [
            'success' => true,
            'course_category' => $course_category
        ];

        return response()->json($data);
    }
}
