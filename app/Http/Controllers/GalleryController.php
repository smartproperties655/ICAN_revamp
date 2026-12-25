<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use App\Http\Requests\Galleries\{StoreGalleryRequest, UpdateGalleryRequest};
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Http\{JsonResponse, RedirectResponse};
use Illuminate\Routing\Controllers\{HasMiddleware, Middleware};

class GalleryController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            // new Middleware('permission:gallery view',   only: ['index', 'show']),
            // new Middleware('permission:gallery create', only: ['create', 'store']),
            // new Middleware('permission:gallery edit',   only: ['edit', 'update']),
            // new Middleware('permission:gallery delete', only: ['destroy']),
        ];
    }

    // ── INDEX ─────────────────────────────────────────────────────
    public function index(): View|JsonResponse
    {
        if (request()->ajax()) {
            $galleries = Gallery::query();

            return DataTables::of($galleries)
                ->addColumn('slides_count', function ($row) {
                    $c1 = count($row->slide1 ?? []);
                    $c2 = count($row->slide2 ?? []);
                    $c3 = count($row->slide3 ?? []);
                    return "S1: {$c1} | S2: {$c2} | S3: {$c3}";
                })
                ->addColumn('is_active', function ($row) {
                    return '<span class="badge bg-' . ($row->is_active ? 'success' : 'secondary') . '">'
                        . ($row->is_active ? 'Active' : 'Inactive') . '</span>';
                })
                ->addColumn('action', 'galleries.include.action')
                ->rawColumns(['is_active', 'action'])
                ->toJson();
        }

        return view('galleries.index');
    }

    // ── CREATE ────────────────────────────────────────────────────
    public function create(): View
    {
        return view('galleries.create');
    }

    // ── STORE ─────────────────────────────────────────────────────
    public function store(StoreGalleryRequest $request): RedirectResponse
    {
        $data = $request->validated();

        foreach (['slide1', 'slide2', 'slide3'] as $slide) {
            $data[$slide] = $this->processSlideImages($request, $slide, []);
        }

        $data['is_active'] = $request->boolean('is_active');

        Gallery::create($data);

        return to_route('galleries.index')->with('success', __('The gallery was created successfully.'));
    }

    // ── SHOW ──────────────────────────────────────────────────────
    public function show(Gallery $gallery): View
    {
        return view('galleries.show', compact('gallery'));
    }

    // ── EDIT ──────────────────────────────────────────────────────
    public function edit(Gallery $gallery): View
    {
        return view('galleries.edit', compact('gallery'));
    }

    // ── UPDATE ────────────────────────────────────────────────────
    public function update(UpdateGalleryRequest $request, Gallery $gallery): RedirectResponse
    {
        $data = $request->validated();

        foreach (['slide1', 'slide2', 'slide3'] as $slide) {
            $data[$slide] = $this->processSlideImages($request, $slide, $gallery->$slide ?? []);
        }

        $data['is_active'] = $request->boolean('is_active');

        $gallery->update($data);

        return to_route('galleries.index')->with('success', __('The gallery was updated successfully.'));
    }

    // ── DESTROY ───────────────────────────────────────────────────
    public function destroy(Gallery $gallery): RedirectResponse
    {
        try {
            // Delete all uploaded images
            foreach (['slide1', 'slide2', 'slide3'] as $slide) {
                foreach ($gallery->$slide ?? [] as $img) {
                    if (!empty($img['src']))
                        Storage::disk('public')->delete($img['src']);
                }
            }
            $gallery->delete();
            return to_route('galleries.index')->with('success', __('The gallery was deleted successfully.'));
        } catch (\Exception $e) {
            return to_route('galleries.index')->with('error', __("The gallery can't be deleted."));
        }
    }

    // ── HELPER: process slide images ──────────────────────────────
    private function processSlideImages($request, string $slide, array $existing): array
    {
        $items = $request->input($slide, []);
        $result = [];

        foreach ($items as $i => $item) {
            $fileKey = $slide . '.' . $i . '.image_file';

            if ($request->hasFile($fileKey)) {
                // Delete old image if replacing
                if (!empty($existing[$i]['src'])) {
                    Storage::disk('public')->delete($existing[$i]['src']);
                }
                $path = $request->file($fileKey)->store('gallery/' . $slide, 'public');
                $result[] = [
                    'src' => $path,
                    'alt' => $item['alt'] ?? '',
                    'sort_order' => (int) ($item['sort_order'] ?? 0),
                ];
            } elseif (!empty($existing[$i]['src'])) {
                // Keep existing image
                $result[] = [
                    'src' => $existing[$i]['src'],
                    'alt' => $item['alt'] ?? $existing[$i]['alt'] ?? '',
                    'sort_order' => (int) ($item['sort_order'] ?? $existing[$i]['sort_order'] ?? 0),
                ];
            }
            // If no file and no existing — skip (deleted row)
        }

        // Sort by sort_order
        usort($result, fn($a, $b) => $a['sort_order'] <=> $b['sort_order']);

        return $result ?: [];
    }
}