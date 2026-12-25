<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\AnnouncementCategory;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    public function index(Request $request)
    {
        $categories = AnnouncementCategory::orderBy('title')->get();

        // Distinct years from announcement_date or created_at
        $years = Announcement::where('status', true)
            ->selectRaw('YEAR(COALESCE(announcement_date, created_at)) as year')
            ->distinct()
            ->orderByDesc('year')
            ->pluck('year');

        $announcements = Announcement::with('announcement_category')
            ->where('status', true)
            ->when($request->filled('search'), fn($q) =>
                $q->where('title', 'like', "%{$request->search}%")
                  ->orWhere('description', 'like', "%{$request->search}%")
            )
            ->when($request->filled('category'), fn($q) =>
                $q->where('announcement_category_id', $request->category)
            )
            ->when($request->filled('year'), fn($q) =>
                $q->whereRaw('YEAR(COALESCE(announcement_date, created_at)) = ?', [$request->year])
            )
            ->orderByDesc('announcement_date')
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('frontend.announcements', compact('announcements', 'categories', 'years'));
    }
}