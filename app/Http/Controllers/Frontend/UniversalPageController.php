<?php

namespace App\Http\Controllers\Frontend;


use App\Http\Controllers\Controller;
use App\Models\UniversalPage;

class UniversalPageController extends Controller
{
    public function show(string $slug)
    {
        $page = UniversalPage::where('slug', $slug)
            ->where('status', true)
            ->firstOrFail();

        return view('frontend.universal-page', compact('page'));
    }

    public function showByKeyword(string $keyword, string $slug)
    {
        $page = UniversalPage::where('slug', $slug)
            ->where('url_keyword', $keyword)
            ->where('status', true)
            ->firstOrFail();

        return view('frontend.universal-page', compact('page'));
    }




}