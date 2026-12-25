<?php

namespace App\Http\Controllers;

use App\Models\EventCategory;
use App\Http\Requests\EventCategories\{StoreEventCategoryRequest, UpdateEventCategoryRequest};
use Illuminate\Contracts\View\View;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Http\{JsonResponse, RedirectResponse};
use Illuminate\Routing\Controllers\{HasMiddleware, Middleware};

class EventCategoryController extends Controller implements HasMiddleware
{
    /**
     * Get the middleware that should be assigned to the controller.
     */
    public static function middleware(): array
    {
        return [
            // 'auth',

            // TODO: uncomment this code if you are using spatie permission
            // new Middleware('permission:event category view', only: ['index', 'show']),
            // new Middleware('permission:event category create', only: ['create', 'store']),
            // new Middleware('permission:event category edit', only: ['edit', 'update']),
            // new Middleware('permission:event category delete', only: ['destroy']),
        ];
    }

    /**
     * Display a listing of the resource.
     */
    public function index(): View|JsonResponse
    {
        if (request()->ajax()) {
            $eventCategories = EventCategory::query();

            return DataTables::of($eventCategories)
                ->addColumn('action', 'event-categories.include.action')
                ->toJson();
        }

        return view('event-categories.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('event-categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreEventCategoryRequest $request): RedirectResponse
    {
        
        EventCategory::create($request->validated());

        return to_route('event-categories.index')->with('success', __('The event category was created successfully.'));
    }

    /**
     * Display the specified resource.
     */
    public function show(EventCategory $eventCategory): View
    {
        return view('event-categories.show', compact('eventCategory'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(EventCategory $eventCategory): View
    {
        return view('event-categories.edit', compact('eventCategory'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateEventCategoryRequest $request, EventCategory $eventCategory): RedirectResponse
    {
        
        $eventCategory->update($request->validated());

        return to_route('event-categories.index')->with('success', __('The event category was updated successfully.'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(EventCategory $eventCategory): RedirectResponse
    {
        try {
            $eventCategory->delete();

            return to_route('event-categories.index')->with('success', __('The event category was deleted successfully.'));
        } catch (\Exception $e) {
            return to_route('event-categories.index')->with('error', __("The event category can't be deleted because it's related to another table."));
        }
    }
}
