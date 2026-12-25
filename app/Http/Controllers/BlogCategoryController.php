<?php

namespace App\Http\Controllers;

use App\Models\BlogCategory;
use App\Http\Requests\BlogCategories\{StoreBlogCategoryRequest, UpdateBlogCategoryRequest};
use Illuminate\Contracts\View\View;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Http\{JsonResponse, RedirectResponse};
use Illuminate\Routing\Controllers\{HasMiddleware, Middleware};

class BlogCategoryController extends Controller implements HasMiddleware
{
    /**
     * Get the middleware that should be assigned to the controller.
     */
    public static function middleware(): array
    {
        return [
            // 'auth',

            // TODO: uncomment this code if you are using spatie permission
            // new Middleware('permission:blog category view', only: ['index', 'show']),
            // new Middleware('permission:blog category create', only: ['create', 'store']),
            // new Middleware('permission:blog category edit', only: ['edit', 'update']),
            // new Middleware('permission:blog category delete', only: ['destroy']),
        ];
    }

    /**
     * Display a listing of the resource.
     */
    public function index(): View|JsonResponse
    {
        if (request()->ajax()) {
            $blogCategories = BlogCategory::query();

            return DataTables::of($blogCategories)
                ->addColumn('action', 'blog-categories.include.action')
                ->toJson();
        }

        return view('blog-categories.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('blog-categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreBlogCategoryRequest $request): RedirectResponse
    {
        
        BlogCategory::create($request->validated());

        return to_route('blog-categories.index')->with('success', __('The blog category was created successfully.'));
    }

    /**
     * Display the specified resource.
     */
    public function show(BlogCategory $blogCategory): View
    {
        return view('blog-categories.show', compact('blogCategory'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(BlogCategory $blogCategory): View
    {
        return view('blog-categories.edit', compact('blogCategory'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateBlogCategoryRequest $request, BlogCategory $blogCategory): RedirectResponse
    {
        
        $blogCategory->update($request->validated());

        return to_route('blog-categories.index')->with('success', __('The blog category was updated successfully.'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(BlogCategory $blogCategory): RedirectResponse
    {
        try {
            $blogCategory->delete();

            return to_route('blog-categories.index')->with('success', __('The blog category was deleted successfully.'));
        } catch (\Exception $e) {
            return to_route('blog-categories.index')->with('error', __("The blog category can't be deleted because it's related to another table."));
        }
    }
}
