<?php

namespace App\Http\Controllers;

use App\Models\{Announcement, Blog, Event, Gallery, Partner, UniversalPage, User};
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        return view('dashboard', [
            'stats' => $this->stats($user),
            'latestBlogs' => $user->can('blog view')
                ? Blog::with('blog_category:id,title')
                    ->latest()
                    ->limit(5)
                    ->get(['id', 'title', 'blog_category_id', 'is_published', 'created_at'])
                : null,
            'upcomingEvents' => $user->can('event view')
                ? Event::published()
                    ->whereDate('event_date', '>=', today())
                    ->limit(5)
                    ->get(['id', 'title', 'event_date', 'venue'])
                : null,
        ]);
    }

    /**
     * One tile per section the user may view.
     */
    private function stats(User $user): array
    {
        // [label, model, permission, route, icon, live column, live label, other label]
        $sections = [
            ['Blogs', Blog::class, 'blog view', 'blogs.index', 'journal-text', 'is_published', 'published', 'draft'],
            ['Events', Event::class, 'event view', 'events.index', 'calendar-event', 'is_published', 'published', 'draft'],
            ['Announcements', Announcement::class, 'announcement view', 'announcements.index', 'megaphone', 'status', 'active', 'inactive'],
            ['Galleries', Gallery::class, 'gallery view', 'galleries.index', 'images', 'is_active', 'active', 'inactive'],
            ['Partners', Partner::class, 'partner view', 'partners.index', 'building', 'status', 'active', 'inactive'],
            ['Universal Pages', UniversalPage::class, 'universal page view', 'universal-pages.index', 'file-earmark-text', 'status', 'published', 'draft'],
            ['Users', User::class, 'user view', 'users.index', 'people', null, null, null],
        ];

        $stats = [];

        foreach ($sections as [$label, $model, $permission, $route, $icon, $column, $live, $other]) {
            if (! $user->can($permission)) {
                continue;
            }

            $total = $model::count();

            if ($column) {
                $liveCount = $model::where($column, true)->count();
                $detail = "{$liveCount} {$live}, " . ($total - $liveCount) . " {$other}";
            } else {
                $detail = $model::where('created_at', '>=', now()->subDays(30))->count() . ' added in the last 30 days';
            }

            $stats[] = compact('label', 'route', 'icon', 'total', 'detail');
        }

        return $stats;
    }
}
