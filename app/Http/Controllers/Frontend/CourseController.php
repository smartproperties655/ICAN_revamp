<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseCategory;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    /**
     * Course listing page  →  /courses-list
     */
    public function index(Request $request)
    {
        $categories = CourseCategory::where('status', true)
            ->orderBy('title')
            ->get();

        $courses = Course::with('course_category')
            ->published()
            ->when($request->category, fn($q) => $q->whereHas(
                'course_category',
                fn($q) => $q->where('slug', $request->category)
            ))
            ->when(
                $request->search,
                fn($q) => $q
                    ->where('title', 'like', "%{$request->search}%")
                    ->orWhere('short_description', 'like', "%{$request->search}%")
            )
            ->paginate(12);

        return view('frontend.courses.index', compact('courses', 'categories'));
    }

    /**
     * Single course page  →  /courses-list/{slug}
     */
   
    public function show(string $slug)
    {
        $course = Course::with(['course_category', 'instructor'])
            ->where('slug', $slug)
            ->published()
            ->firstOrFail();

        $related = $course->related_courses;

        return view('frontend.courses.show', compact('course', 'related'));
    }
}