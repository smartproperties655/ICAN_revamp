<?php
namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Event;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::with('event_category:id,title')
            ->published()
            ->orderBy('event_date')
            ->paginate(9);

        return view('frontend.events.index', compact('events'));
    }

    public function show(string $slug)
    {
        $event = Event::with('event_category:id,title')
            ->where('slug', $slug)
            ->published()
            ->firstOrFail();

        $relatedEvents = Event::with('event_category:id,title')
            ->published()
            ->where('id', '!=', $event->id)
            ->when(
                $event->event_category_id,
                fn($q) =>
                $q->where('event_category_id', $event->event_category_id)
            )
            ->orderBy('event_date')
            ->limit(3)
            ->get();

        return view('frontend.events.show', compact('event', 'relatedEvents'));
    }
}