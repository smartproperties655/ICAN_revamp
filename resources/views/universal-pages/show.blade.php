@extends('layouts.app')
@section('title', __('Universal Page: ') . $universalPage->page_title)

@section('content')
<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-8 order-md-1 order-last">
                <h3>{{ $universalPage->page_title }}</h3>
                <p class="text-subtitle text-muted">{{ ucfirst($universalPage->page_type) }} Page</p>
            </div>
            <x-breadcrumb>
                <li class="breadcrumb-item"><a href="/">{{ __('Dashboard') }}</a></li>
                <li class="breadcrumb-item"><a href="{{ route('universal-pages.index') }}">{{ __('Universal Pages') }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ __('Detail') }}</li>
            </x-breadcrumb>
        </div>
    </div>

    <section class="section">
        <div class="row">

            {{-- LEFT COLUMN --}}
            <div class="col-md-8">

                {{-- Basic Info --}}
                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="bi bi-file-earmark-text me-2"></i>Basic Information</h5>
                        <span class="badge bg-{{ $universalPage->status ? 'success' : 'secondary' }}">
                            {{ $universalPage->status ? 'Published' : 'Draft' }}
                        </span>
                    </div>
                    <div class="card-body">
                        <table class="table table-borderless mb-0">
                            <tr><td class="fw-bold text-muted" style="width:180px">Page Title</td><td>{{ $universalPage->page_title }}</td></tr>
                            <tr><td class="fw-bold text-muted">Slug</td><td><code>{{ $universalPage->slug }}</code></td></tr>
                            <tr><td class="fw-bold text-muted">Page Type</td><td><span class="badge bg-info">{{ ucfirst($universalPage->page_type) }}</span></td></tr>
                            <tr><td class="fw-bold text-muted">SEO Title</td><td>{{ $universalPage->seo_title ?? '—' }}</td></tr>
                            <tr><td class="fw-bold text-muted">SEO Description</td><td>{{ $universalPage->seo_description ?? '—' }}</td></tr>
                            <tr><td class="fw-bold text-muted">Created At</td><td>{{ $universalPage->created_at->format('Y-m-d H:i:s') }}</td></tr>
                            <tr><td class="fw-bold text-muted">Updated At</td><td>{{ $universalPage->updated_at->format('Y-m-d H:i:s') }}</td></tr>
                        </table>
                    </div>
                </div>

                {{-- Hero --}}
                @if($universalPage->hero_enabled)
                <div class="card mb-4" @if($universalPage->hero_bg_color && $universalPage->hero_bg_color !== '#ffffff') style="border-left:4px solid {{ $universalPage->hero_bg_color }}" @endif>
                    <div class="card-header d-flex justify-content-between align-items-center" @if($universalPage->hero_bg_color && $universalPage->hero_bg_color !== '#ffffff') style="background-color:{{ $universalPage->hero_bg_color }}22" @endif>
                        <h5 class="mb-0"><i class="bi bi-layout-text-window-reverse me-2"></i>Hero Section</h5>
                        <div class="d-flex align-items-center gap-2">@if($universalPage->hero_bg_color && $universalPage->hero_bg_color !== '#ffffff')<span title="{{ $universalPage->hero_bg_color }}" style="display:inline-block;width:16px;height:16px;border-radius:3px;background:{{ $universalPage->hero_bg_color }};border:1px solid #0003;"></span>@endif<span class="badge bg-success">Enabled</span></div>
                    </div>
                    <div class="card-body">
                        @if($universalPage->hero_image)
                        <div class="mb-3"><img src="{{ $universalPage->hero_image_url }}" class="img-fluid rounded" style="max-height:200px;object-fit:cover;width:100%;"></div>
                        @endif
                        <table class="table table-borderless mb-0">
                            <tr><td class="fw-bold text-muted" style="width:180px">Eyebrow</td><td>{{ $universalPage->hero_eyebrow ?? '—' }}</td></tr>
                            <tr><td class="fw-bold text-muted">Title</td><td>{{ $universalPage->hero_title ?? '—' }}</td></tr>
                            <tr><td class="fw-bold text-muted">Subtitle</td><td>{{ $universalPage->hero_subtitle ?? '—' }}</td></tr>
                            <tr><td class="fw-bold text-muted">Description</td><td>{{ $universalPage->hero_description ?? '—' }}</td></tr>
                            <tr>
                                <td class="fw-bold text-muted">Primary CTA</td>
                                <td>
                                    @if($universalPage->hero_primary_cta_text)
                                        <span class="badge bg-primary me-1">{{ $universalPage->hero_primary_cta_text }}</span>
                                        <code class="small">{{ $universalPage->hero_primary_cta_link }}</code>
                                    @else —
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-bold text-muted">Secondary CTA</td>
                                <td>
                                    @if($universalPage->hero_secondary_cta_text)
                                        <span class="badge bg-secondary me-1">{{ $universalPage->hero_secondary_cta_text }}</span>
                                        <code class="small">{{ $universalPage->hero_secondary_cta_link }}</code>
                                    @else —
                                    @endif
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
                @endif

                {{-- Bullets --}}
                @if($universalPage->bullets_enabled)
                @php $c = $universalPage->bullets_bg_color; $hasC = $c && $c !== '#ffffff'; @endphp
                <div class="card mb-4" @if($hasC) style="border-left:4px solid {{ $c }}" @endif>
                    <div class="card-header d-flex justify-content-between align-items-center" @if($hasC) style="background-color:{{ $c }}22" @endif>
                        <h5 class="mb-0"><i class="bi bi-list-check me-2"></i>Bullets Section</h5>
                        <div class="d-flex align-items-center gap-2">@if($hasC)<span title="{{ $c }}" style="display:inline-block;width:16px;height:16px;border-radius:3px;background:{{ $c }};border:1px solid #0003;"></span>@endif<span class="badge bg-success">Enabled</span></div>
                    </div>
                    <div class="card-body">
                        <p class="fw-semibold mb-1">{{ $universalPage->bullets_title }}</p>
                        @if($universalPage->bullets_intro)<p class="text-muted small mb-3">{{ $universalPage->bullets_intro }}</p>@endif
                        @if($universalPage->bullets_image)
                        <div class="mb-3"><img src="{{ $universalPage->bullets_image_url }}" class="img-thumbnail" style="height:80px;object-fit:cover;"></div>
                        @endif
                        @if(!empty($universalPage->bullets_items))
                        <ul class="list-unstyled mb-0">
                            @foreach($universalPage->bullets_items as $b)
                            <li class="d-flex gap-2 mb-2">
                                <i class="bi {{ $b['icon'] ?? 'bi-check-circle-fill' }} text-success mt-1"></i>
                                <span>{{ $b['text'] ?? '' }}</span>
                            </li>
                            @endforeach
                        </ul>
                        @endif
                    </div>
                </div>
                @endif

                {{-- Editor 1 --}}
                @if($universalPage->editor1_enabled)
                @php $c = $universalPage->editor1_bg_color; $hasC = $c && $c !== '#ffffff'; @endphp
                <div class="card mb-4" @if($hasC) style="border-left:4px solid {{ $c }}" @endif>
                    <div class="card-header d-flex justify-content-between align-items-center" @if($hasC) style="background-color:{{ $c }}22" @endif>
                        <h5 class="mb-0"><i class="bi bi-body-text me-2"></i>Editor Block 1 — {{ $universalPage->editor1_title }}</h5>
                        <div class="d-flex align-items-center gap-2">@if($hasC)<span title="{{ $c }}" style="display:inline-block;width:16px;height:16px;border-radius:3px;background:{{ $c }};border:1px solid #0003;"></span>@endif<span class="badge bg-success">Enabled</span></div>
                    </div>
                    <div class="card-body" style="line-height:1.8;">
                        {!! $universalPage->editor1_content !!}
                    </div>
                </div>
                @endif

                {{-- Cards 1 --}}
                @if($universalPage->cards1_enabled && !empty($universalPage->cards1_items))
                @php $c = $universalPage->cards1_bg_color; $hasC = $c && $c !== '#ffffff'; @endphp
                <div class="card mb-4" @if($hasC) style="border-left:4px solid {{ $c }}" @endif>
                    <div class="card-header d-flex justify-content-between align-items-center" @if($hasC) style="background-color:{{ $c }}22" @endif>
                        <h5 class="mb-0"><i class="bi bi-grid me-2"></i>Cards Block 1 — {{ $universalPage->cards1_title }}</h5>
                        <div class="d-flex align-items-center gap-2">@if($hasC)<span title="{{ $c }}" style="display:inline-block;width:16px;height:16px;border-radius:3px;background:{{ $c }};border:1px solid #0003;"></span>@endif<span class="badge bg-success">{{ count($universalPage->cards1_items) }} cards</span></div>
                    </div>
                    <div class="card-body">
                        @if($universalPage->cards1_intro)<p class="text-muted small mb-3">{{ $universalPage->cards1_intro }}</p>@endif
                        <div class="row g-3">
                            @foreach($universalPage->cards1_items as $c)
                            <div class="col-md-6">
                                <div class="border rounded p-3">
                                    <div class="d-flex align-items-center gap-2 mb-1">
                                        @if(!empty($c['icon']))<i class="bi {{ $c['icon'] }} text-primary"></i>@endif
                                        <span class="fw-semibold small">{{ $c['title'] ?? '' }}</span>
                                    </div>
                                    <p class="text-muted small mb-1">{{ $c['description'] ?? '' }}</p>
                                    @if(!empty($c['link_text']))<a href="{{ $c['link_url'] ?? '#' }}" class="small text-primary">{{ $c['link_text'] }}</a>@endif
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                @endif

                {{-- Process --}}
                @if($universalPage->process_enabled && !empty($universalPage->process_items))
                @php $c = $universalPage->process_bg_color; $hasC = $c && $c !== '#ffffff'; @endphp
                <div class="card mb-4" @if($hasC) style="border-left:4px solid {{ $c }}" @endif>
                    <div class="card-header d-flex justify-content-between align-items-center" @if($hasC) style="background-color:{{ $c }}22" @endif>
                        <h5 class="mb-0"><i class="bi bi-diagram-3 me-2"></i>Process Section — {{ $universalPage->process_title }}</h5>
                        <div class="d-flex align-items-center gap-2">@if($hasC)<span title="{{ $c }}" style="display:inline-block;width:16px;height:16px;border-radius:3px;background:{{ $c }};border:1px solid #0003;"></span>@endif<span class="badge bg-success">{{ count($universalPage->process_items) }} steps</span></div>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr><th style="width:80px">#</th><th>Step Title</th><th>Description</th></tr>
                            </thead>
                            <tbody>
                                @foreach($universalPage->process_items as $pr)
                                <tr>
                                    <td class="fw-bold text-primary">{{ $pr['step_number'] ?? '' }}</td>
                                    <td class="fw-semibold">{{ $pr['step_title'] ?? '' }}</td>
                                    <td class="text-muted small">{{ $pr['step_description'] ?? '' }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                @endif

                {{-- Cards 2 --}}
                @if($universalPage->cards2_enabled && !empty($universalPage->cards2_items))
                @php $c = $universalPage->cards2_bg_color; $hasC = $c && $c !== '#ffffff'; @endphp
                <div class="card mb-4" @if($hasC) style="border-left:4px solid {{ $c }}" @endif>
                    <div class="card-header d-flex justify-content-between align-items-center" @if($hasC) style="background-color:{{ $c }}22" @endif>
                        <h5 class="mb-0"><i class="bi bi-grid-3x2 me-2"></i>Cards Block 2 — {{ $universalPage->cards2_title }}</h5>
                        <div class="d-flex align-items-center gap-2">@if($hasC)<span title="{{ $c }}" style="display:inline-block;width:16px;height:16px;border-radius:3px;background:{{ $c }};border:1px solid #0003;"></span>@endif<span class="badge bg-success">{{ count($universalPage->cards2_items) }} cards</span></div>
                    </div>
                    <div class="card-body">
                        @if($universalPage->cards2_intro)<p class="text-muted small mb-3">{{ $universalPage->cards2_intro }}</p>@endif
                        <div class="row g-3">
                            @foreach($universalPage->cards2_items as $c2)
                            <div class="col-md-6">
                                <div class="border rounded overflow-hidden">
                                    @if(!empty($c2['image']))
                                    <img src="{{ asset('storage/'.$c2['image']) }}" class="w-100" style="height:100px;object-fit:cover;">
                                    @endif
                                    <div class="p-3">
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <span class="fw-semibold small">{{ $c2['title'] ?? '' }}</span>
                                            @if(!empty($c2['label']))<span class="badge bg-warning text-dark">{{ $c2['label'] }}</span>@endif
                                        </div>
                                        <p class="text-muted small mb-1">{{ $c2['description'] ?? '' }}</p>
                                        @if(!empty($c2['link_text']))<a href="{{ $c2['link_url'] ?? '#' }}" class="small text-primary">{{ $c2['link_text'] }}</a>@endif
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                @endif

                {{-- Editor 2 --}}
                @if($universalPage->editor2_enabled)
                @php $c = $universalPage->editor2_bg_color; $hasC = $c && $c !== '#ffffff'; @endphp
                <div class="card mb-4" @if($hasC) style="border-left:4px solid {{ $c }}" @endif>
                    <div class="card-header d-flex justify-content-between align-items-center" @if($hasC) style="background-color:{{ $c }}22" @endif>
                        <h5 class="mb-0"><i class="bi bi-body-text me-2"></i>Editor Block 2 — {{ $universalPage->editor2_title }}</h5>
                        <div class="d-flex align-items-center gap-2">@if($hasC)<span title="{{ $c }}" style="display:inline-block;width:16px;height:16px;border-radius:3px;background:{{ $c }};border:1px solid #0003;"></span>@endif<span class="badge bg-success">Enabled</span></div>
                    </div>
                    <div class="card-body" style="line-height:1.8;">
                        {!! $universalPage->editor2_content !!}
                    </div>
                </div>
                @endif

                {{-- FAQ --}}
                @if($universalPage->faq_enabled && !empty($universalPage->faq_items))
                @php $c = $universalPage->faq_bg_color; $hasC = $c && $c !== '#ffffff'; @endphp
                <div class="card mb-4" @if($hasC) style="border-left:4px solid {{ $c }}" @endif>
                    <div class="card-header d-flex justify-content-between align-items-center" @if($hasC) style="background-color:{{ $c }}22" @endif>
                        <h5 class="mb-0"><i class="bi bi-patch-question me-2"></i>FAQ — {{ $universalPage->faq_title }}</h5>
                        <div class="d-flex align-items-center gap-2">@if($hasC)<span title="{{ $c }}" style="display:inline-block;width:16px;height:16px;border-radius:3px;background:{{ $c }};border:1px solid #0003;"></span>@endif<span class="badge bg-success">{{ count($universalPage->faq_items) }} items</span></div>
                    </div>
                    <div class="card-body">
                        @foreach($universalPage->faq_items as $fq)
                        <div class="{{ !$loop->last ? 'border-bottom pb-3 mb-3' : '' }}">
                            <div class="fw-semibold mb-1"><i class="bi bi-question-circle text-primary me-2"></i>{{ $fq['question'] ?? '' }}</div>
                            <div class="text-muted small ps-4">{{ $fq['answer'] ?? '' }}</div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                {{-- Link Boxes --}}
                @if($universalPage->link_boxes_enabled && !empty($universalPage->link_boxes_items))
                @php $c = $universalPage->link_boxes_bg_color; $hasC = $c && $c !== '#ffffff'; @endphp
                <div class="card mb-4" @if($hasC) style="border-left:4px solid {{ $c }}" @endif>
                    <div class="card-header d-flex justify-content-between align-items-center" @if($hasC) style="background-color:{{ $c }}22" @endif>
                        <h5 class="mb-0"><i class="bi bi-link-45deg me-2"></i>Link Boxes — {{ $universalPage->link_boxes_title }}</h5>
                        <div class="d-flex align-items-center gap-2">@if($hasC)<span title="{{ $c }}" style="display:inline-block;width:16px;height:16px;border-radius:3px;background:{{ $c }};border:1px solid #0003;"></span>@endif<span class="badge bg-success">{{ count($universalPage->link_boxes_items) }} boxes</span></div>
                    </div>
                    <div class="card-body">
                        @if($universalPage->link_boxes_description)
                        <p class="text-muted small mb-3">{{ $universalPage->link_boxes_description }}</p>
                        @endif
                        <div class="row g-3">
                            @foreach($universalPage->link_boxes_items as $box)
                            <div class="col-md-6">
                                <div class="border rounded p-3">
                                    <p class="fw-bold mb-2 small">{{ $box['box_title'] ?? '' }}</p>
                                    <ul class="list-unstyled mb-0">
                                        @foreach($box['links'] ?? [] as $link)
                                        @if(!empty($link['link_text']))
                                        <li class="mb-1">
                                            <a href="{{ $link['link_url'] ?? '#' }}" target="_blank" class="small text-decoration-underline">
                                                {{ $link['link_text'] }}
                                            </a>
                                        </li>
                                        @endif
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                @endif

                {{-- Quick Facts --}}
                @if($universalPage->quick_facts_enabled)
                @php $c = $universalPage->quick_facts_bg_color; $hasC = $c && $c !== '#ffffff'; @endphp
                <div class="card mb-4" @if($hasC) style="border-left:4px solid {{ $c }}" @endif>
                    <div class="card-header d-flex justify-content-between align-items-center" @if($hasC) style="background-color:{{ $c }}22" @endif>
                        <h5 class="mb-0"><i class="bi bi-info-square me-2"></i>Quick Facts — {{ $universalPage->quick_facts_title }}</h5>
                        <div class="d-flex align-items-center gap-2">@if($hasC)<span title="{{ $c }}" style="display:inline-block;width:16px;height:16px;border-radius:3px;background:{{ $c }};border:1px solid #0003;"></span>@endif<span class="badge bg-success">{{ count($universalPage->quick_facts_items ?? []) }} facts</span></div>
                    </div>
                    <div class="card-body">
                        @if($universalPage->quick_facts_description)
                        <p class="text-muted small mb-3">{{ $universalPage->quick_facts_description }}</p>
                        @endif
                        @if(!empty($universalPage->quick_facts_items))
                        <table class="table table-borderless mb-3">
                            @foreach($universalPage->quick_facts_items as $qf)
                            <tr>
                                <td class="fw-semibold text-primary" style="width:50%">{{ $qf['fact_title'] ?? '' }}</td>
                                <td class="text-muted">{{ $qf['fact_description'] ?? '' }}</td>
                            </tr>
                            @endforeach
                        </table>
                        @endif
                        @if($universalPage->quick_facts_btn1_text || $universalPage->quick_facts_btn2_text)
                        <div class="d-flex gap-2 flex-wrap">
                            @if($universalPage->quick_facts_btn1_text)
                            <a href="{{ $universalPage->quick_facts_btn1_link ?? '#' }}" class="btn btn-primary btn-sm">{{ $universalPage->quick_facts_btn1_text }}</a>
                            @endif
                            @if($universalPage->quick_facts_btn2_text)
                            <a href="{{ $universalPage->quick_facts_btn2_link ?? '#' }}" class="btn btn-outline-secondary btn-sm">{{ $universalPage->quick_facts_btn2_text }}</a>
                            @endif
                        </div>
                        @endif
                    </div>
                </div>
                @endif

            </div>

            {{-- RIGHT COLUMN --}}
            <div class="col-md-4">

                {{-- Featured Image --}}
                <div class="card mb-4">
                    <div class="card-header"><h5 class="mb-0"><i class="bi bi-image me-2"></i>Featured Image</h5></div>
                    <div class="card-body p-2">
                        @if($universalPage->featured_image)
                            <img src="{{ $universalPage->featured_image_url }}" class="img-fluid rounded w-100" style="max-height:180px;object-fit:cover;">
                        @else
                            <div class="text-center text-muted py-3"><i class="bi bi-image fs-1 d-block mb-1"></i>No image</div>
                        @endif
                    </div>
                </div>

                {{-- Sections Status --}}
                <div class="card mb-4">
                    <div class="card-header"><h5 class="mb-0"><i class="bi bi-toggles me-2"></i>Section Status</h5></div>
                    <div class="card-body">
                        @php
                        $sections = [
                            'Hero'        => ['on' => $universalPage->hero_enabled,        'color' => $universalPage->hero_bg_color],
                            'Bullets'     => ['on' => $universalPage->bullets_enabled,     'color' => $universalPage->bullets_bg_color],
                            'Editor 1'    => ['on' => $universalPage->editor1_enabled,     'color' => $universalPage->editor1_bg_color],
                            'Cards 1'     => ['on' => $universalPage->cards1_enabled,      'color' => $universalPage->cards1_bg_color],
                            'Process'     => ['on' => $universalPage->process_enabled,     'color' => $universalPage->process_bg_color],
                            'Cards 2'     => ['on' => $universalPage->cards2_enabled,      'color' => $universalPage->cards2_bg_color],
                            'Editor 2'    => ['on' => $universalPage->editor2_enabled,     'color' => $universalPage->editor2_bg_color],
                            'CTA 1'       => ['on' => $universalPage->cta1_enabled,        'color' => $universalPage->cta1_bg_color],
                            'FAQ'         => ['on' => $universalPage->faq_enabled,         'color' => $universalPage->faq_bg_color],
                            'CTA 2'       => ['on' => $universalPage->cta2_enabled,        'color' => $universalPage->cta2_bg_color],
                            'Quick Facts' => ['on' => $universalPage->quick_facts_enabled, 'color' => $universalPage->quick_facts_bg_color],
                            'Link Boxes'  => ['on' => $universalPage->link_boxes_enabled,  'color' => $universalPage->link_boxes_bg_color],
                        ];
                        @endphp
                        @foreach($sections as $name => $s)
                        <div class="d-flex justify-content-between align-items-center py-2 {{ !$loop->last ? 'border-bottom' : '' }}">
                            <div class="d-flex align-items-center gap-2">
                                @if(!empty($s['color']) && $s['color'] !== '#ffffff')
                                <span title="{{ $s['color'] }}" style="display:inline-block;width:14px;height:14px;border-radius:3px;background:{{ $s['color'] }};border:1px solid #dee2e6;flex-shrink:0;"></span>
                                @else
                                <span style="display:inline-block;width:14px;height:14px;border-radius:3px;background:#fff;border:1px solid #dee2e6;flex-shrink:0;"></span>
                                @endif
                                <span class="small">{{ $name }}</span>
                            </div>
                            <div class="d-flex align-items-center gap-1">
                                @if(!empty($s['color']) && $s['color'] !== '#ffffff')
                                <code class="small text-muted" style="font-size:10px;">{{ $s['color'] }}</code>
                                @endif
                                <span class="badge bg-{{ $s['on'] ? 'success' : 'light text-muted border' }}">
                                    {{ $s['on'] ? 'On' : 'Off' }}
                                </span>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                {{-- CTA 1 --}}
                @if($universalPage->cta1_enabled)
                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="bi bi-cursor me-2"></i>CTA Block 1</h5>
                        <span class="badge bg-success">Enabled</span>
                    </div>
                    <div class="card-body">
                        <p class="fw-semibold mb-1">{{ $universalPage->cta1_title ?? '—' }}</p>
                        <p class="text-muted small mb-3">{{ $universalPage->cta1_description ?? '' }}</p>
                        @if($universalPage->cta1_primary_text)
                        <a href="{{ $universalPage->cta1_primary_link ?? '#' }}" class="btn btn-primary btn-sm w-100 mb-2">{{ $universalPage->cta1_primary_text }}</a>
                        @endif
                        @if($universalPage->cta1_secondary_text)
                        <a href="{{ $universalPage->cta1_secondary_link ?? '#' }}" class="btn btn-outline-secondary btn-sm w-100">{{ $universalPage->cta1_secondary_text }}</a>
                        @endif
                    </div>
                </div>
                @endif

                {{-- CTA 2 --}}
                @if($universalPage->cta2_enabled)
                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="bi bi-cursor-fill me-2"></i>CTA Block 2</h5>
                        <span class="badge bg-success">Enabled</span>
                    </div>
                    <div class="card-body">
                        <p class="fw-semibold mb-1">{{ $universalPage->cta2_title ?? '—' }}</p>
                        <p class="text-muted small mb-3">{{ $universalPage->cta2_description ?? '' }}</p>
                        @if($universalPage->cta2_primary_text)
                        <a href="{{ $universalPage->cta2_primary_link ?? '#' }}" class="btn btn-primary btn-sm w-100 mb-2">{{ $universalPage->cta2_primary_text }}</a>
                        @endif
                        @if($universalPage->cta2_secondary_text)
                        <a href="{{ $universalPage->cta2_secondary_link ?? '#' }}" class="btn btn-outline-secondary btn-sm w-100">{{ $universalPage->cta2_secondary_text }}</a>
                        @endif
                    </div>
                </div>
                @endif

                {{-- Actions --}}
                <div class="card">
                    <div class="card-body d-flex flex-column gap-2">
                        <a href="{{ $universalPage->url_keyword
                                ? route('universal-page.show-keyword', [$universalPage->url_keyword, $universalPage->slug])
                                : route('universal-page.show', $universalPage->slug) }}"
                            target="_blank" class="btn btn-success w-100">
                            <i class="bi bi-eye me-1"></i> View Page
                            <small class="d-block opacity-75" style="font-size:10px;line-height:1.2">
                                /{{ $universalPage->url_keyword ? $universalPage->url_keyword.'/'.$universalPage->slug : 'page/'.$universalPage->slug }}
                            </small>
                        </a>
                        <a href="{{ route('universal-pages.edit', $universalPage) }}" class="btn btn-primary w-100">
                            <i class="bi bi-pencil me-1"></i> Edit Page
                        </a>
                        <a href="{{ route('universal-pages.index') }}" class="btn btn-secondary w-100">
                            <i class="bi bi-arrow-left me-1"></i> Back to List
                        </a>
                        <form action="{{ route('universal-pages.destroy', $universalPage) }}" method="POST"
                            onsubmit="return confirm('Delete this page?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger w-100">
                                <i class="bi bi-trash me-1"></i> Delete Page
                            </button>
                        </form>
                    </div>
                </div>

            </div>

        </div>
    </section>
</div>
@endsection