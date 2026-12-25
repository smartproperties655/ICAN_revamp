<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Blog;
use App\Models\BlogCategory;
use App\Http\Requests\Blogs\{StoreBlogRequest, UpdateBlogRequest};
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Http\{JsonResponse, RedirectResponse};
use Illuminate\Routing\Controllers\{HasMiddleware, Middleware};

class BlogController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            // new Middleware('permission:blog view',   only: ['index', 'show']),
            // new Middleware('permission:blog create', only: ['create', 'store']),
            // new Middleware('permission:blog edit',   only: ['edit', 'update']),
            // new Middleware('permission:blog delete', only: ['destroy']),
        ];
    }
    public function uploadImage(Request $request)
    {
        if (!$request->hasFile('file')) {
            return response()->json(['error' => 'No file uploaded'], 400);
        }

        $path = $request->file('file')->store('blogs/content', 'public');

        // Always return full absolute URL — never relative
        return response()->json([
            'location' => url('storage/' . $path)
        ]);
    }
    // ── INDEX ─────────────────────────────────────────────────────
    public function index(): View|JsonResponse
    {
        if (request()->ajax()) {
            $blogs = Blog::with('blog_category:id,title');

            return DataTables::of($blogs)
                ->addColumn('blog_category', fn($row) => $row->blog_category?->title ?? '—')
                ->addColumn('short_desp', fn($row) => str($row->short_desp)->limit(80))
                ->addColumn('is_published', function ($row) {
                    return '<span class="badge bg-' . ($row->is_published ? 'success' : 'secondary') . '">'
                        . ($row->is_published ? 'Published' : 'Draft') . '</span>';
                })
                ->editColumn('published_at', fn($row) => $row->published_at?->format('Y-m-d H:i') ?? '—')
                ->addColumn('action', 'blogs.include.action')
                ->rawColumns(['is_published', 'action'])
                ->toJson();
        }

        return view('blogs.index');
    }

    // ── CREATE ────────────────────────────────────────────────────
    public function create(): View
    {
        $blogCategories = BlogCategory::where('status', true)->orderBy('title')->get();
        return view('blogs.create', compact('blogCategories'));
    }

    // ── STORE ─────────────────────────────────────────────────────
    public function store(StoreBlogRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('feature_image')) {
            $data['feature_image'] = $request->file('feature_image')->store('blogs', 'public');
        }

        $data['slug'] = Str::slug($data['title']);
        $data['is_published'] = $request->boolean('is_published');

        if ($data['is_published'] && empty($data['published_at'])) {
            $data['published_at'] = now();
        }

        if (empty($data['tags']))
            $data['tags'] = null;

        Blog::create($data);

        return to_route('blogs.index')->with('success', __('The blog was created successfully.'));
    }

    // ── SHOW ──────────────────────────────────────────────────────
    public function show(Blog $blog): View
    {
        $blog->load('blog_category:id,title');
        return view('blogs.show', compact('blog'));
    }

    // ── EDIT ──────────────────────────────────────────────────────
    public function edit(Blog $blog): View
    {
        $blog->load('blog_category:id,title');

        // Fix any relative image paths stored in detail to absolute URLs
        if ($blog->detail) {
            $blog->detail = preg_replace_callback(
                '/src=["\']([^"\']*storage\/blogs\/content\/[^"\']+)["\']/',
                function ($matches) {
                    $path = $matches[1];
                    // Strip any leading ../ or ../../ etc
                    $path = preg_replace('/^(\.\.\/)+/', '', $path);
                    // Ensure it starts with /storage/ or is absolute
                    if (!str_starts_with($path, 'http')) {
                        $path = url($path);
                    }
                    return 'src="' . $path . '"';
                },
                $blog->detail
            );
        }

        $blogCategories = BlogCategory::where('status', true)->orderBy('title')->get();
        return view('blogs.edit', compact('blog', 'blogCategories'));
    }

    // ── UPDATE ────────────────────────────────────────────────────
    public function update(UpdateBlogRequest $request, Blog $blog): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('feature_image')) {
            if ($blog->feature_image && str_starts_with($blog->feature_image, 'blogs/')) {
                Storage::disk('public')->delete($blog->feature_image);
            }
            $data['feature_image'] = $request->file('feature_image')->store('blogs', 'public');
        } else {
            unset($data['feature_image']);
        }

        $data['is_published'] = $request->boolean('is_published');

        if ($data['is_published'] && empty($blog->published_at)) {
            $data['published_at'] = now();
        }

        if (empty($data['tags']))
            $data['tags'] = null;

        $blog->update($data);

        return to_route('blogs.index')->with('success', __('The blog was updated successfully.'));
    }

    // ── DESTROY ───────────────────────────────────────────────────
    public function destroy(Blog $blog): RedirectResponse
    {
        try {
            if ($blog->feature_image && str_starts_with($blog->feature_image, 'blogs/')) {
                Storage::disk('public')->delete($blog->feature_image);
            }
            $blog->delete();
            return to_route('blogs.index')->with('success', __('The blog was deleted successfully.'));
        } catch (\Exception $e) {
            return to_route('blogs.index')->with('error', __("The blog can't be deleted because it's related to another table."));
        }
    }
}