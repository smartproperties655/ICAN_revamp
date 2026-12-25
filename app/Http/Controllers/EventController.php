<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventCategory;
use App\Http\Requests\Events\{StoreEventRequest, UpdateEventRequest};
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Http\{JsonResponse, RedirectResponse, Request};
use Illuminate\Routing\Controllers\{HasMiddleware, Middleware};

class EventController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            // new Middleware('permission:event view',   only: ['index', 'show']),
            // new Middleware('permission:event create', only: ['create', 'store']),
            // new Middleware('permission:event edit',   only: ['edit', 'update']),
            // new Middleware('permission:event delete', only: ['destroy']),
        ];
    }

    // ── INDEX ─────────────────────────────────────────────────────
    public function index(): View|JsonResponse
    {
        if (request()->ajax()) {
            $events = Event::with(['event_category:id,title']);

            return DataTables::of($events)
                ->addColumn('event_category', fn($row) => $row?->event_category?->title ?? '—')
                ->addColumn('event_date', fn($row) => $row->event_date ? $row->event_date->format('Y-m-d') : '—')
                ->addColumn('is_published', function ($row) {
                    return '<span class="badge bg-' . ($row->is_published ? 'success' : 'secondary') . '">'
                        . ($row->is_published ? 'Published' : 'Draft') . '</span>';
                })
                ->addColumn('action', 'events.include.action')
                ->rawColumns(['is_published', 'action'])
                ->toJson();
        }

        return view('events.index');
    }

    // ── CREATE ────────────────────────────────────────────────────
    public function create(): View
    {
        $eventCategories = EventCategory::orderBy('title')->get();
        return view('events.create', compact('eventCategories'));
    }

    // ── STORE ─────────────────────────────────────────────────────
    public function store(StoreEventRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('hero_image')) {
            $data['hero_image'] = $request->file('hero_image')->store('events/images', 'public');
        }
        if ($request->hasFile('brochure')) {
            $data['brochure'] = $request->file('brochure')->store('events/brochures', 'public');
        }

        // Handle speaker images — uploaded as speakers[0][image], etc.
        if (!empty($data['speakers'])) {
            foreach ($data['speakers'] as $i => $speaker) {
                $fileKey = 'speakers.' . $i . '.image_file';
                if ($request->hasFile($fileKey)) {
                    $data['speakers'][$i]['image'] = $request->file($fileKey)
                        ->store('events/speakers', 'public');
                }
                unset($data['speakers'][$i]['image_file']);
            }
        }

        $data['slug'] = Str::slug($data['title']);
        $data['is_published'] = $request->boolean('is_published');
        $data['is_free'] = $request->boolean('is_free');

        foreach (['who_should_attend', 'what_you_learn', 'what_to_expect', 'agenda', 'faqs', 'speakers'] as $f) {
            if (empty($data[$f]))
                $data[$f] = null;
        }

        Event::create($data);

        return to_route('events.index')->with('success', __('The event was created successfully.'));
    }

    // ── SHOW ──────────────────────────────────────────────────────
    public function show(Event $event): View
    {
        $event->load(['event_category:id,title']);
        return view('events.show', compact('event'));
    }

    // ── EDIT ──────────────────────────────────────────────────────
    public function edit(Event $event): View
    {
        $event->load(['event_category:id,title']);
        $eventCategories = EventCategory::orderBy('title')->get();
        return view('events.edit', compact('event', 'eventCategories'));
    }

    // ── UPDATE ────────────────────────────────────────────────────
    public function update(UpdateEventRequest $request, Event $event): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('hero_image')) {
            if ($event->hero_image)
                Storage::disk('public')->delete($event->hero_image);
            $data['hero_image'] = $request->file('hero_image')->store('events/images', 'public');
        } else {
            unset($data['hero_image']);
        }

        if ($request->hasFile('brochure')) {
            if ($event->brochure)
                Storage::disk('public')->delete($event->brochure);
            $data['brochure'] = $request->file('brochure')->store('events/brochures', 'public');
        } else {
            unset($data['brochure']);
        }

        // Handle speaker images on update
        if (!empty($data['speakers'])) {
            $existingSpeakers = $event->speakers ?? [];
            foreach ($data['speakers'] as $i => $speaker) {
                $fileKey = 'speakers.' . $i . '.image_file';
                if ($request->hasFile($fileKey)) {
                    // Delete old speaker image if replacing
                    if (!empty($existingSpeakers[$i]['image'])) {
                        Storage::disk('public')->delete($existingSpeakers[$i]['image']);
                    }
                    $data['speakers'][$i]['image'] = $request->file($fileKey)
                        ->store('events/speakers', 'public');
                } else {
                    // Keep existing image if no new one uploaded
                    $data['speakers'][$i]['image'] = $existingSpeakers[$i]['image'] ?? null;
                }
                unset($data['speakers'][$i]['image_file']);
            }
        }

        $data['is_published'] = $request->boolean('is_published');
        $data['is_free'] = $request->boolean('is_free');

        foreach (['who_should_attend', 'what_you_learn', 'what_to_expect', 'agenda', 'faqs', 'speakers'] as $f) {
            if (empty($data[$f]))
                $data[$f] = null;
        }

        $event->update($data);

        return to_route('events.index')->with('success', __('The event was updated successfully.'));
    }

    // ── DESTROY ───────────────────────────────────────────────────
    public function destroy(Event $event): RedirectResponse
    {
        try {
            if ($event->hero_image)
                Storage::disk('public')->delete($event->hero_image);
            if ($event->brochure)
                Storage::disk('public')->delete($event->brochure);

            // Delete all speaker images
            foreach ($event->speakers ?? [] as $speaker) {
                if (!empty($speaker['image']))
                    Storage::disk('public')->delete($speaker['image']);
            }

            $event->delete();
            return to_route('events.index')->with('success', __('The event was deleted successfully.'));
        } catch (\Exception $e) {
            return to_route('events.index')->with('error', __("The event can't be deleted because it's related to another table."));
        }
    }
}