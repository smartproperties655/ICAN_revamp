<?php

namespace App\Http\Controllers;

use App\Models\Partner;
use App\Http\Requests\Partners\{StorePartnerRequest, UpdatePartnerRequest};
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Http\{JsonResponse, RedirectResponse};
use Illuminate\Routing\Controllers\{HasMiddleware, Middleware};

class PartnerController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            // new Middleware('permission:partner view',   only: ['index', 'show']),
            // new Middleware('permission:partner create', only: ['create', 'store']),
            // new Middleware('permission:partner edit',   only: ['edit', 'update']),
            // new Middleware('permission:partner delete', only: ['destroy']),
        ];
    }

    // ── INDEX ─────────────────────────────────────────────────────
    public function index(): View|JsonResponse
    {
        if (request()->ajax()) {
            $partners = Partner::query();

            return DataTables::of($partners)
                ->addColumn('logo_preview', function ($row) {
                    if (!$row->logo) return '—';
                    return '<img src="' . $row->logo_url . '" style="height:40px;object-fit:contain;">';
                })
                ->addColumn('category', fn($row) =>
                    $row->category === 'logo_only' ? 'Logo Only' : 'Logo + Description'
                )
                ->addColumn('status', fn($row) =>
                    '<span class="badge bg-' . ($row->status ? 'success' : 'secondary') . '">'
                    . ($row->status ? 'Active' : 'Inactive') . '</span>'
                )
                ->addColumn('action', 'partners.include.action')
                ->rawColumns(['logo_preview', 'status', 'action'])
                ->toJson();
        }

        return view('partners.index');
    }

    // ── CREATE ────────────────────────────────────────────────────
    public function create(): View
    {
        return view('partners.create');
    }

    // ── STORE ─────────────────────────────────────────────────────
    public function store(StorePartnerRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('partners', 'public');
        }

        $data['status'] = $request->boolean('status');

        Partner::create($data);

        return to_route('partners.index')->with('success', __('The partner was created successfully.'));
    }

    // ── SHOW ──────────────────────────────────────────────────────
    public function show(Partner $partner): View
    {
        return view('partners.show', compact('partner'));
    }

    // ── EDIT ──────────────────────────────────────────────────────
    public function edit(Partner $partner): View
    {
        return view('partners.edit', compact('partner'));
    }

    // ── UPDATE ────────────────────────────────────────────────────
    public function update(UpdatePartnerRequest $request, Partner $partner): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('logo')) {
            if ($partner->logo) Storage::disk('public')->delete($partner->logo);
            $data['logo'] = $request->file('logo')->store('partners', 'public');
        } else {
            unset($data['logo']);
        }

        $data['status'] = $request->boolean('status');

        $partner->update($data);

        return to_route('partners.index')->with('success', __('The partner was updated successfully.'));
    }

    // ── DESTROY ───────────────────────────────────────────────────
    public function destroy(Partner $partner): RedirectResponse
    {
        try {
            if ($partner->logo) Storage::disk('public')->delete($partner->logo);
            $partner->delete();
            return to_route('partners.index')->with('success', __('The partner was deleted successfully.'));
        } catch (\Exception $e) {
            return to_route('partners.index')->with('error', __("The partner can't be deleted because it's related to another table."));
        }
    }
}