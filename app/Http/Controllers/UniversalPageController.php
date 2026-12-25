<?php

namespace App\Http\Controllers;

use App\Models\UniversalPage;
use App\Http\Requests\UniversalPages\{StoreUniversalPageRequest, UpdateUniversalPageRequest};
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Http\{JsonResponse, RedirectResponse};
use Illuminate\Routing\Controllers\{HasMiddleware, Middleware};
use Illuminate\Http\Request;

class UniversalPageController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            // new Middleware('permission:universal page view',   only: ['index', 'show']),
            // new Middleware('permission:universal page create', only: ['create', 'store']),
            // new Middleware('permission:universal page edit',   only: ['edit', 'update']),
            // new Middleware('permission:universal page delete', only: ['destroy']),
        ];
    }

    public function uploadImage(Request $request)
    {
        if (!$request->hasFile('file')) {
            return response()->json(['error' => 'No file uploaded'], 400);
        }

        $path = $request->file('file')->store('pages/content', 'public');

        return response()->json([
            'location' => url('storage/' . $path)
        ]);
    }
    public function index(): View|JsonResponse
    {
        if (request()->ajax()) {
            $universalPages = UniversalPage::query();
            return DataTables::of($universalPages)
                ->addColumn('page_type', fn($r) => '<span class="badge bg-info">' . ucfirst($r->page_type) . '</span>')
                ->addColumn('status', fn($r) => '<span class="badge bg-' . ($r->status ? 'success' : 'secondary') . '">' . ($r->status ? 'Active' : 'Inactive') . '</span>')
                ->addColumn('action', 'universal-pages.include.action')
                ->rawColumns(['page_type', 'status', 'action'])
                ->toJson();
        }
        return view('universal-pages.index');
    }

    public function create(): View
    {
        return view('universal-pages.create');
    }

    public function store(StoreUniversalPageRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data = $this->handleFiles($request, $data, new UniversalPage());
        $data = $this->handleRepeaters($request, $data);
        $data['slug'] = Str::slug($data['page_title']);
        $data['status'] = $request->boolean('status');
        $data['hero_enabled'] = $request->boolean('hero_enabled');
        $data['bullets_enabled'] = $request->boolean('bullets_enabled');
        $data['editor1_enabled'] = $request->boolean('editor1_enabled');
        $data['cards1_enabled'] = $request->boolean('cards1_enabled');
        $data['process_enabled'] = $request->boolean('process_enabled');
        $data['cards2_enabled'] = $request->boolean('cards2_enabled');
        $data['editor2_enabled'] = $request->boolean('editor2_enabled');
        $data['cta1_enabled'] = $request->boolean('cta1_enabled');
        $data['faq_enabled'] = $request->boolean('faq_enabled');
        $data['cta2_enabled'] = $request->boolean('cta2_enabled');
        $data['quick_facts_enabled'] = $request->boolean('quick_facts_enabled');
        $data['link_boxes_enabled'] = $request->boolean('link_boxes_enabled');
        UniversalPage::create($data);
        return to_route('universal-pages.index')->with('success', __('The page was created successfully.'));
    }

    public function show(UniversalPage $universalPage): View
    {
        return view('universal-pages.show', compact('universalPage'));
    }

    public function edit(UniversalPage $universalPage): View
    {
        return view('universal-pages.edit', compact('universalPage'));
    }

    public function update(UpdateUniversalPageRequest $request, UniversalPage $universalPage): RedirectResponse
    {
        $data = $request->validated();
        $data = $this->handleFiles($request, $data, $universalPage);
        $data = $this->handleRepeaters($request, $data);
        $data['status'] = $request->boolean('status');
        $data['hero_enabled'] = $request->boolean('hero_enabled');
        $data['bullets_enabled'] = $request->boolean('bullets_enabled');
        $data['editor1_enabled'] = $request->boolean('editor1_enabled');
        $data['cards1_enabled'] = $request->boolean('cards1_enabled');
        $data['process_enabled'] = $request->boolean('process_enabled');
        $data['cards2_enabled'] = $request->boolean('cards2_enabled');
        $data['editor2_enabled'] = $request->boolean('editor2_enabled');
        $data['cta1_enabled'] = $request->boolean('cta1_enabled');
        $data['faq_enabled'] = $request->boolean('faq_enabled');
        $data['cta2_enabled'] = $request->boolean('cta2_enabled');
        $data['quick_facts_enabled'] = $request->boolean('quick_facts_enabled');
        $data['link_boxes_enabled'] = $request->boolean('link_boxes_enabled');
        $universalPage->update($data);
        return to_route('universal-pages.index')->with('success', __('The page was updated successfully.'));
    }

    public function destroy(UniversalPage $universalPage): RedirectResponse
    {
        try {
            foreach (['featured_image', 'hero_image', 'bullets_image'] as $f) {
                if ($universalPage->$f)
                    Storage::disk('public')->delete($universalPage->$f);
            }
            foreach ($universalPage->cards2_items ?? [] as $item) {
                if (!empty($item['image']))
                    Storage::disk('public')->delete($item['image']);
            }
            $universalPage->delete();
            return to_route('universal-pages.index')->with('success', __('The page was deleted successfully.'));
        } catch (\Exception $e) {
            return to_route('universal-pages.index')->with('error', __("The page can't be deleted."));
        }
    }

    private function handleFiles($request, array $data, UniversalPage $page): array
    {
        foreach (['featured_image' => 'pages/featured', 'hero_image' => 'pages/hero', 'bullets_image' => 'pages/bullets'] as $field => $path) {
            if ($request->hasFile($field)) {
                if ($page->$field)
                    Storage::disk('public')->delete($page->$field);
                $data[$field] = $request->file($field)->store($path, 'public');
            } else {
                unset($data[$field]);
            }
        }
        // cards2 item images
        if (!empty($data['cards2_items'])) {
            $existing = $page->cards2_items ?? [];
            foreach ($data['cards2_items'] as $i => $item) {
                $fileKey = 'cards2_items.' . $i . '.image_file';
                if ($request->hasFile($fileKey)) {
                    if (!empty($existing[$i]['image']))
                        Storage::disk('public')->delete($existing[$i]['image']);
                    $data['cards2_items'][$i]['image'] = $request->file($fileKey)->store('pages/cards2', 'public');
                } else {
                    $data['cards2_items'][$i]['image'] = $existing[$i]['image'] ?? null;
                }
                unset($data['cards2_items'][$i]['image_file']);
            }
        }
        return $data;
    }

    private function handleRepeaters($request, array $data): array
    {
        foreach (['bullets_items', 'cards1_items', 'process_items', 'cards2_items', 'faq_items', 'quick_facts_items', 'link_boxes_items'] as $f) {
            if (empty($data[$f]))
                $data[$f] = null;
        }
        return $data;
    }
}