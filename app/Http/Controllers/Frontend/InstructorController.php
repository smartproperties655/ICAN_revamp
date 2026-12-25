<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Instructor;

class InstructorController extends Controller
{
    /**
     * Instructor profile page  →  /instructors/{id}
     */



    public function index()
    {
        $instructors = Instructor::where('status', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('frontend.instructors.index', compact('instructors'));
    }

    public function show(Instructor $instructor)
    {
        // Only show active instructors on frontend
        if (!$instructor->status) {
            abort(404);
        }

        $instructor->load('courses');

        return view('frontend.instructors.show', compact('instructor'));
    }
}