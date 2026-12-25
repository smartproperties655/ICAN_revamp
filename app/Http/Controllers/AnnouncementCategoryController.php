<?php

namespace App\Http\Controllers;

use App\Models\AnnouncementCategory;
use App\Http\Requests\AnnouncementCategories\{StoreAnnouncementCategoryRequest, UpdateAnnouncementCategoryRequest};
use Illuminate\Contracts\View\View;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Http\{JsonResponse, RedirectResponse};
use Illuminate\Routing\Controllers\{HasMiddleware, Middleware};

class AnnouncementCategoryController extends Controller implements HasMiddleware
{
    /**
     * Get the middleware that should be assigned to the controller.
     */
    public static function middleware(): array
    {
        return [
            // 'auth',

            // TODO: uncomment this code if you are using spatie permission
            // new Middleware('permission:announcement category view', only: ['index', 'show']),
            // new Middleware('permission:announcement category create', only: ['create', 'store']),
            // new Middleware('permission:announcement category edit', only: ['edit', 'update']),
            // new Middleware('permission:announcement category delete', only: ['destroy']),
        ];
    }

    /**
     * Display a listing of the resource.
     */
    public function index(): View|JsonResponse
    {
        if (request()->ajax()) {
            $announcementCategories = AnnouncementCategory::query();

            return DataTables::of($announcementCategories)
                ->addColumn('title', function($row) {
                        return str($row->title)->limit(100);
                    })
				->addColumn('action', 'announcement-categories.include.action')
                ->toJson();
        }

        return view('announcement-categories.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('announcement-categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreAnnouncementCategoryRequest $request): RedirectResponse
    {
        
        AnnouncementCategory::create($request->validated());

        return to_route('announcement-categories.index')->with('success', __('The announcement category was created successfully.'));
    }

    /**
     * Display the specified resource.
     */
    public function show(AnnouncementCategory $announcementCategory): View
    {
        return view('announcement-categories.show', compact('announcementCategory'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(AnnouncementCategory $announcementCategory): View
    {
        return view('announcement-categories.edit', compact('announcementCategory'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateAnnouncementCategoryRequest $request, AnnouncementCategory $announcementCategory): RedirectResponse
    {
        
        $announcementCategory->update($request->validated());

        return to_route('announcement-categories.index')->with('success', __('The announcement category was updated successfully.'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(AnnouncementCategory $announcementCategory): RedirectResponse
    {
        try {
            $announcementCategory->delete();

            return to_route('announcement-categories.index')->with('success', __('The announcement category was deleted successfully.'));
        } catch (\Exception $e) {
            return to_route('announcement-categories.index')->with('error', __("The announcement category can't be deleted because it's related to another table."));
        }
    }
}
