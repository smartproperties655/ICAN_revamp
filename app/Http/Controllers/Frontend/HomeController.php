<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseCategory;
use App\Models\Instructor;
use App\Models\Blog;
use App\Models\Event;




class HomeController extends Controller
{
    public function index()
    {
        $latestBlogs = Blog::with('blog_category:id,title')
            ->published()
            ->latest('published_at')
            ->limit(3)
            ->get();

        $upcomingEvents = Event::with('event_category:id,title')
            ->published()
            ->where(function ($q) {
                $q->whereNull('event_date')
                    ->orWhere('event_date', '>=', now()->toDateString());
            })
            ->orderBy('event_date')
            ->limit(4)
            ->get();
        $announcements = \App\Models\Announcement::with('announcement_category')
            ->where('status', true)
            ->orderByDesc('announcement_date')
            ->orderByDesc('created_at')
            ->limit(4)
            ->get();

        $gallery = \App\Models\Gallery::where('is_active', true)->first();
        $partners = \App\Models\Partner::active()->get();

        return view('frontend.casht_welcome', compact('latestBlogs', 'upcomingEvents', 'gallery', 'partners','announcements'));
    }

    public function all_blogs()
    {
        $blogs = Blog::with('blog_category:id,title')
            ->published()
            ->paginate(9);

        return view('frontend.blogs', compact('blogs'));
    }

    public function single_blog($slug)
    {
        $blog = Blog::with('blog_category:id,title')
            ->where('slug', $slug)
            ->published()
            ->firstOrFail();

        // Related blogs from same category, excluding current
        $relatedBlogs = Blog::with('blog_category:id,title')
            ->published()
            ->where('id', '!=', $blog->id)
            ->when(
                $blog->blog_category_id,
                fn($q) =>
                $q->where('blog_category_id', $blog->blog_category_id)
            )
            ->limit(3)
            ->get();

        return view('frontend.blog', compact('blog', 'relatedBlogs'));
    }



    public function admission()
    {

        return view('frontend.admissions_page');
    }
    public function employer()
    {

        return view('frontend.employer');
    }
    public function about()
    {
        return view('frontend.about');
    }
    public function contact()
    {
        return view('frontend.contact');
    }
    public function ielts()
    {
        return view('frontend.ielts');
    }
    public function german()
    {
        return view('frontend.german');
    }
    public function japanese()
    {
        return view('frontend.japanese');
    }
    public function courses()
    {
        return view('frontend.courses');
    }
    public function finnish()
    {
        return view('frontend.finnish');
    }
    public function ins()
    {
        return view('frontend.ins');
    }
    // Function for Program Pages
    public function german_program()
    {
        $courses = Course::with('course_category')
            ->where('program_id', 3)
            ->where('is_published', true)
            ->orderBy('sort_order')
            ->get();

        return view('frontend.german_program', compact('courses'));
    }

    public function english_program()
    {
        $courses = Course::with('course_category')
            ->where('program_id', 1)
            ->where('is_published', true)
            ->orderBy('sort_order')
            ->get();

        return view('frontend.english_program', compact('courses'));
    }

    public function ielts_program()
    {
        $courses = Course::with('course_category')
            ->where('program_id', 2)
            ->where('is_published', true)
            ->orderBy('sort_order')
            ->get();
        return view('frontend.ielts_program', compact('courses'));
    }
    public function japanese_program()
    {
        $courses = Course::with('course_category')
            ->where('program_id', 4)
            ->where('is_published', true)
            ->orderBy('sort_order')
            ->get();
        return view('frontend.japanese_program', compact('courses'));
    }
    public function korean_program()
    {
        $courses = Course::with('course_category')
            ->where('program_id', 5)
            ->where('is_published', true)
            ->orderBy('sort_order')
            ->get();
        return view('frontend.korean_program', compact('courses'));
    }
    public function finnish_program()
    {
        $courses = Course::with('course_category')
            ->where('program_id', 6)
            ->where('is_published', true)
            ->orderBy('sort_order')
            ->get();
        return view('frontend.finnish_program', compact('courses'));
    }

    // Function for Home Page
    // public function index()
    // {
    //     return view('welcome_v2');
    // }
    public function home()
    {
        return view('frontend.welcome_v2');
    }
    // Function for CASHT Home Page
    public function casht()
    {
        return view('frontend.casht_welcome');
    }
}
