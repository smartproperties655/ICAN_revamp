<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Partner;

class PartnerController extends Controller
{
    public function index()
    {
        // Section 1: logo with description
        $partners = Partner::active()
            ->where('category', 'logo_with_description')
            ->get();

        // Section 2: logo only
        $clients = Partner::active()
            ->where('category', 'logo_only')
            ->get();

        return view('frontend.partners', compact('partners', 'clients'));
    }

    public function show(Partner $partner)
    {
        // Related: same category, excluding current
        $relatedPartners = Partner::active()
            ->where('category', $partner->category)
            ->where('id', '!=', $partner->id)
            ->limit(3)
            ->get();

        return view('frontend.partner-detail', compact('partner', 'relatedPartners'));
    }
}