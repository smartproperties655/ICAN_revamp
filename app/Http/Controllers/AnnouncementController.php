<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\AnnouncementCategory;
use App\Http\Requests\Announcements\{StoreAnnouncementRequest, UpdateAnnouncementRequest};
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Http\{JsonResponse, RedirectResponse};
use Illuminate\Routing\Controllers\{HasMiddleware, Middleware};

class AnnouncementController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            // new Middleware('permission:announcement view',   only: ['index', 'show']),
            // new Middleware('permission:announcement create', only: ['create', 'store']),
            // new Middleware('permission:announcement edit',   only: ['edit', 'update']),
            // new Middleware('permission:announcement delete', only: ['destroy']),
        ];
    }

    public function index(): View|JsonResponse
    {
        if (request()->ajax()) {
            $announcements = Announcement::with(['announcement_category:id,title']);

            return DataTables::of($announcements)
                ->addColumn('title', fn($row) => str($row->title)->limit(60))
                ->addColumn('announcement_category', fn($row) => $row?->announcement_category?->title ?? '—')
                ->addColumn('announcement_date', fn($row) => $row->announcement_date ? $row->announcement_date->format('Y-m-d') : '—')
                ->addColumn('status', function ($row) {
                    return '<span class="badge bg-' . ($row->status ? 'success' : 'secondary') . '">'
                        . ($row->status ? 'Active' : 'Inactive') . '</span>';
                })
                ->addColumn('action', 'announcements.include.action')
                ->rawColumns(['status', 'action'])
                ->toJson();
        }

        return view('announcements.index');
    }

    public function create(): View
    {
        $announcementCategories = AnnouncementCategory::orderBy('title')->get();
        return view('announcements.create', compact('announcementCategories'));
    }

    public function store(StoreAnnouncementRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('cta_file')) {
            $data['cta_file'] = $request->file('cta_file')->store('announcements/files', 'public');
        }

        $data['status'] = $request->boolean('status');

        Announcement::create($data);

        return to_route('announcements.index')->with('success', __('The announcement was created successfully.'));
    }

    public function show(Announcement $announcement): View
    {
        $announcement->load(['announcement_category:id,title']);
        return view('announcements.show', compact('announcement'));
    }

    public function edit(Announcement $announcement): View
    {
        $announcement->load(['announcement_category:id,title']);
        $announcementCategories = AnnouncementCategory::orderBy('title')->get();
        return view('announcements.edit', compact('announcement', 'announcementCategories'));
    }

    public function update(UpdateAnnouncementRequest $request, Announcement $announcement): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('cta_file')) {
            if ($announcement->cta_file) Storage::disk('public')->delete($announcement->cta_file);
            $data['cta_file'] = $request->file('cta_file')->store('announcements/files', 'public');
        } else {
            unset($data['cta_file']);
        }

        $data['status'] = $request->boolean('status');

        $announcement->update($data);

        return to_route('announcements.index')->with('success', __('The announcement was updated successfully.'));
    }

    public function destroy(Announcement $announcement): RedirectResponse
    {
        try {
            if ($announcement->cta_file) Storage::disk('public')->delete($announcement->cta_file);
            $announcement->delete();
            return to_route('announcements.index')->with('success', __('The announcement was deleted successfully.'));
        } catch (\Exception $e) {
            return to_route('announcements.index')->with('error', __("The announcement can't be deleted because it's related to another table."));
        }
    }
}