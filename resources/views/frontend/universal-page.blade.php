@extends('frontend.layout.casht_master')
@section('title', $page->seo_title ?? $page->page_title)

@if($page->seo_description)
@section('meta_description', $page->seo_description)
@endif

@section('content')
    <main class="main">

        {{-- Page Title / Breadcrumb --}}
        <div class="page-title light-background">
            <div class="container d-lg-flex justify-content-between align-items-center">
                <h1 class="mb-2 mb-lg-0">{{ $page->page_title }}</h1>
                <nav class="breadcrumbs">
                    <ol>
                        <li><a href="{{ url('/') }}">Home</a></li>
                        <li class="current">{{ $page->page_title }}</li>
                    </ol>
                </nav>
            </div>
        </div>

        {{-- ═══════════════════════════════════════════════════════
        1. HERO SECTION
        ═══════════════════════════════════════════════════════ --}}
        @if($page->hero_enabled)
            <section id="courses-hero" class="courses-hero section" @if($page->hero_bg_color && $page->hero_bg_color !== '#ffffff') style="background-color:{{ $page->hero_bg_color }}" @endif>
                <div class="hero-content">
                    <div class="container">
                        <div class="row align-items-center">
                            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
                                <div class="hero-text">
                                    @if($page->hero_eyebrow)
                                        <h2 class="top_welcome">{{ $page->hero_eyebrow }}</h2>
                                    @endif
                                    @if($page->hero_title)
                                        <h1>{{ $page->hero_title }}</h1>
                                    @endif
                                    @if($page->hero_subtitle)
                                        <h3>{{ $page->hero_subtitle }}</h3>
                                    @endif
                                    @if($page->hero_description)
                                        <p class="csl_hero_subheading">{{ $page->hero_description }}</p>
                                    @endif
                                    @if($page->hero_primary_cta_text || $page->hero_secondary_cta_text)
                                        <div class="hero-buttons mt-4">
                                            @if($page->hero_primary_cta_text)
                                                <a href="{{ $page->hero_primary_cta_link ?? '#' }}" class="btn btn-primary">
                                                    {{ $page->hero_primary_cta_text }}
                                                </a>
                                            @endif
                                            @if($page->hero_secondary_cta_text)
                                                <a href="{{ $page->hero_secondary_cta_link ?? '#' }}" class="btn btn-outline ms-2">
                                                    {{ $page->hero_secondary_cta_text }}
                                                </a>
                                            @endif
                                        </div>
                                    @endif
                                </div>
                            </div>
                            @if($page->hero_image)
                                <div class="col-lg-6 csl_mob_hidden" data-aos="fade-up" data-aos-delay="200">
                                    <div class="hero-image">
                                        <div class="main-image hero">
                                            <img src="{{ $page->hero_image_url }}" alt="{{ $page->hero_title }}" class="img-fluid">
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </section>
        @endif

        {{-- ═══════════════════════════════════════════════════════
        2. BULLETS SECTION
        ═══════════════════════════════════════════════════════ --}}
        @if($page->bullets_enabled)
            <section id="about" class="about section" @if($page->bullets_bg_color && $page->bullets_bg_color !== '#ffffff') style="background-color:{{ $page->bullets_bg_color }}" @endif>
                <div class="container">
                    <div class="row align-items-center">
                        @if($page->bullets_image)
                            <div class="col-lg-6 order-lg-2" data-aos="fade-up" data-aos-delay="200">
                                <div class="about-gallery">
                                    <div class="row g-3">
                                        <div class="col-12 mt-3">
                                            <img src="{{ $page->bullets_image_url }}" alt="{{ $page->bullets_title }}"
                                                class="img-fluid rounded-3">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                        <div class="col-lg-{{ $page->bullets_image ? '6' : '10 mx-auto' }} order-lg-1" data-aos="fade-up"
                            data-aos-delay="300">
                            <div class="achievements">
                                @if($page->bullets_title)
                                    <h2 class="text-red">{{ $page->bullets_title }}</h2>
                                @endif
                                @if($page->bullets_intro)
                                    <p>{{ $page->bullets_intro }}</p>
                                @endif
                                @if(!empty($page->bullets_items))
                                    <ul class="achievements-list">
                                        @foreach($page->bullets_items as $b)
                                            <li>
                                                <i class="bi {{ $b['icon'] ?? 'bi-check-circle-fill' }}"></i>
                                                {{ $b['text'] ?? '' }}
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        @endif

        {{-- ═══════════════════════════════════════════════════════
        3. EDITOR BLOCK 1
        ═══════════════════════════════════════════════════════ --}}
        @if($page->editor1_enabled && $page->editor1_content)
            <section class="section" @if($page->editor1_bg_color && $page->editor1_bg_color !== '#ffffff') style="background-color:{{ $page->editor1_bg_color }}" @endif>
                <div class="container" data-aos="fade-up">
                    @if($page->editor1_title)
                        <div class="section-title mb-4">
                            <h2>{{ $page->editor1_title }}</h2>
                        </div>
                    @endif
                    <div class="upg-editor-content">
                        {!! $page->editor1_content !!}
                    </div>
                </div>
            </section>
        @endif

        {{-- ═══════════════════════════════════════════════════════
        4. CARDS BLOCK 1 — Why Choose / Value
        ═══════════════════════════════════════════════════════ --}}
        @if($page->cards1_enabled && !empty($page->cards1_items))
            <section id="course-categories" class="course-categories section" @if($page->cards1_bg_color && $page->cards1_bg_color !== '#ffffff') style="background-color:{{ $page->cards1_bg_color }}" @endif>
                <div class="container section-title" data-aos="fade-up">
                    @if($page->cards1_title)
                    <h2>{{ $page->cards1_title }}</h2>@endif
                    @if($page->cards1_intro)
                    <p>{{ $page->cards1_intro }}</p>@endif
                </div>
                <div class="container" data-aos="fade-up" data-aos-delay="100">
                    <div class="row g-4">
                        @foreach($page->cards1_items as $i => $c)
                            <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12" data-aos="zoom-in"
                                data-aos-delay="{{ ($i % 3 + 1) * 100 }}">
                                <a href="{{ $c['link_url'] ?? '#' }}" class="category-card category-tech">
                                    @if(!empty($c['icon']))
                                        <div class="category-icon">
                                            <i class="bi {{ $c['icon'] }}"></i>
                                        </div>
                                    @endif
                                    <h5>{{ $c['title'] ?? '' }}</h5>
                                    <span class="course-count">{{ $c['description'] ?? '' }}</span>
                                    @if(!empty($c['link_text']))

                                    <!-- <a href="{{ $c['link_url'] ?? '#' }}" class="btn btn-primary">
                                                    {{ $c['link_text'] }}
                                                </a> -->

                                        
                                    @endif
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        {{-- ═══════════════════════════════════════════════════════
        5. PROCESS SECTION
        ═══════════════════════════════════════════════════════ --}}
        @if($page->process_enabled && !empty($page->process_items))
            <section class="emp-process" @if($page->process_bg_color && $page->process_bg_color !== '#ffffff') style="background-color:{{ $page->process_bg_color }}" @endif>
                <div class="container section-title" data-aos="fade-up">
                    @if($page->process_title)
                    <h2>{{ $page->process_title }}</h2>@endif
                    @if($page->process_intro)
                    <p>{{ $page->process_intro }}</p>@endif
                </div>
                <div class="container">
                    <div class="emp-process-grid" data-aos="fade-up" data-aos-delay="80">
                        @foreach($page->process_items as $pr)
                            <div class="emp-process-item">
                                <div class="emp-process-left">
                                    <div class="emp-process-number">
                                        {{ str_pad($pr['step_number'] ?? $loop->iteration, 2, '0', STR_PAD_LEFT) }}</div>
                                    @if(!$loop->last)
                                    <div class="emp-process-line"></div>@endif
                                </div>
                                <div class="emp-process-content">
                                    <h4>{{ $pr['step_title'] ?? '' }}</h4>
                                    <p>{{ $pr['step_description'] ?? '' }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        {{-- ═══════════════════════════════════════════════════════
        6. CARDS BLOCK 2 — Offerings / Outcomes
        ═══════════════════════════════════════════════════════ --}}
        @if($page->cards2_enabled && !empty($page->cards2_items))
            <section id="german-courses" class="section" @if($page->cards2_bg_color && $page->cards2_bg_color !== '#ffffff') style="background-color:{{ $page->cards2_bg_color }}" @endif>
                <div class="container" data-aos="fade-up">
                    <div class="section-title">
                        @if($page->cards2_title)
                        <h2>{{ $page->cards2_title }}</h2>@endif
                        @if($page->cards2_intro)
                        <p>{{ $page->cards2_intro }}</p>@endif
                    </div>
                    <div class="row g-4">
                        @foreach($page->cards2_items as $i => $c2)
                            <div class="col-lg-4 col-md-6 featured-courses" data-aos="fade-up" data-aos-delay="{{ ($i % 3 + 2) * 100 }}">
                                <div class="course-card">
                                    @if(!empty($c2['image']))
                                        <div class="course-image">
                                            <img src="{{ asset('storage/' . $c2['image']) }}" alt="{{ $c2['title'] ?? '' }}"
                                                class="img-fluid">
                                            @if(!empty($c2['label']))
                                                <div class="badge bg-primary">{{ $c2['label'] }}</div>
                                            @endif
                                        </div>
                                    @endif
                                    <div class="course-content">
                                        <h3 class="fw-bold">{{ $c2['title'] ?? '' }}</h3>
                                        @if(!empty($c2['description']))
                                        <p>{{ $c2['description'] }}</p>@endif
                                        @if(!empty($c2['link_text']))
                                            <a href="{{ $c2['link_url'] ?? '#' }}" class="btn-course">{{ $c2['link_text'] }}</a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        {{-- ═══════════════════════════════════════════════════════
        7. EDITOR BLOCK 2
        ═══════════════════════════════════════════════════════ --}}
        @if($page->editor2_enabled && $page->editor2_content)
            <section class="section" @if($page->editor2_bg_color && $page->editor2_bg_color !== '#ffffff') style="background-color:{{ $page->editor2_bg_color }}" @endif>
                <div class="container" data-aos="fade-up">
                    @if($page->editor2_title)
                        <div class="section-title mb-4">
                            <h2>{{ $page->editor2_title }}</h2>
                        </div>
                    @endif
                    <div class="upg-editor-content">
                        {!! $page->editor2_content !!}
                    </div>
                </div>
            </section>
        @endif

        {{-- ═══════════════════════════════════════════════════════
        8. CTA BLOCK 1 — Mid-page
        ═══════════════════════════════════════════════════════ --}}
        @if($page->cta1_enabled)
            <section class="cta-section" @if($page->cta1_bg_color && $page->cta1_bg_color !== '#ffffff') style="background-color:{{ $page->cta1_bg_color }}" @endif>
                <div class="cta-grid"></div>
                <div class="container position-relative" style="z-index:1;">
                    <div class="cta-inner">
                        <div class="cta-icon">
                            <i class="bi bi-mortarboard-fill"></i>
                        </div>
                        <h2 class="cta-title">{{ $page->cta1_title }}</h2>
                        @if($page->cta1_description)
                            <p class="cta-desc">{{ $page->cta1_description }}</p>
                        @endif
                        <div class="cta-buttons">
                            @if($page->cta1_primary_text)
                                <a href="{{ $page->cta1_primary_link ?? '#' }}" class="cta-btn-ghost">
                                    <i class="bi bi-pencil-square"></i> {{ $page->cta1_primary_text }}
                                </a>
                            @endif
                            @if($page->cta1_secondary_text)
                                <a href="{{ $page->cta1_secondary_link ?? '#' }}" class="cta-btn-ghost">
                                    <i class="bi bi-chat-dots"></i> {{ $page->cta1_secondary_text }}
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </section>
        @endif

        {{-- ═══════════════════════════════════════════════════════
        9. FAQ SECTION
        ═══════════════════════════════════════════════════════ --}}
        @if($page->faq_enabled && !empty($page->faq_items))
            <section class="section" @if($page->faq_bg_color && $page->faq_bg_color !== '#ffffff') style="background-color:{{ $page->faq_bg_color }}" @endif>
                <div class="container" data-aos="fade-up">
                    <div class="section-title mb-5">
                        @if($page->faq_title)
                        <h2>{{ $page->faq_title }}</h2>@endif
                        @if($page->faq_intro)
                        <p>{{ $page->faq_intro }}</p>@endif
                    </div>
                    <div class="accordion" id="faqAccordion">
                        @foreach($page->faq_items as $fi => $faq)
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button {{ $fi > 0 ? 'collapsed' : '' }}" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#faq{{ $fi }}" data-bs-parent="#faqAccordion">
                                        {{ $faq['question'] ?? '' }}
                                    </button>
                                </h2>
                                <div id="faq{{ $fi }}" class="accordion-collapse collapse {{ $fi === 0 ? 'show' : '' }}"
                                    data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                        {{ $faq['answer'] ?? '' }}
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        {{-- ═══════════════════════════════════════════════════════
        10. LINK BOXES SECTION
        ═══════════════════════════════════════════════════════ --}}
        @if($page->link_boxes_enabled && !empty($page->link_boxes_items))
        <section class="upg-link-boxes section" @if($page->link_boxes_bg_color && $page->link_boxes_bg_color !== '#ffffff') style="background-color:{{ $page->link_boxes_bg_color }}" @endif>
            <div class="container" data-aos="fade-up">

                <div class="section-title mb-5">
                    @if($page->link_boxes_title)
                    <h2>{{ $page->link_boxes_title }}</h2>
                    @endif
                    @if($page->link_boxes_description)
                    <p>{{ $page->link_boxes_description }}</p>
                    @endif
                </div>

                <div class="row g-4">
                    @foreach($page->link_boxes_items as $i => $box)
                    <div class="col-lg-6 col-md-6" data-aos="fade-up" data-aos-delay="{{ ($i % 2 + 1) * 100 }}">
                        <div class="upg-lb-card">
                            @if(!empty($box['box_title']))
                            <h5 class="upg-lb-box-title">{{ $box['box_title'] }}</h5>
                            @endif
                            @if(!empty($box['links']))
                            <ul class="upg-lb-links">
                                @foreach($box['links'] as $link)
                                @if(!empty($link['link_text']))
                                <li>
                                    <a href="{{ $link['link_url'] ?? '#' }}" target="_blank" rel="noopener noreferrer">
                                        {{ $link['link_text'] }}
                                    </a>
                                </li>
                                @endif
                                @endforeach
                            </ul>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>

            </div>
        </section>
        @endif

        {{-- ═══════════════════════════════════════════════════════
        11. QUICK FACTS SECTION
        ═══════════════════════════════════════════════════════ --}}
        @if($page->quick_facts_enabled && !empty($page->quick_facts_items))
        <section class="upg-quick-facts section" @if($page->quick_facts_bg_color && $page->quick_facts_bg_color !== '#ffffff') style="background-color:{{ $page->quick_facts_bg_color }}" @endif>
            <div class="upg-qf-pattern"></div>
            <div class="container position-relative" style="z-index:1;" data-aos="fade-up">

                <div class="section-title mb-5">
                    @if($page->quick_facts_title)
                    <h2>{{ $page->quick_facts_title }}</h2>
                    @endif
                    @if($page->quick_facts_description)
                    <p>{{ $page->quick_facts_description }}</p>
                    @endif
                </div>

                <div class="row upg-qf-grid mx-auto">
                    @foreach($page->quick_facts_items as $qf)
                    <div class="col-lg-6 col-md-6 upg-qf-col" data-aos="fade-up" data-aos-delay="{{ ($loop->index % 2 + 1) * 100 }}">
                        <div class="upg-qf-item">
                            <h5 class="upg-qf-label">{{ $qf['fact_title'] ?? '' }}:</h5>
                            <p class="upg-qf-value">{{ $qf['fact_description'] ?? '' }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>

                @if($page->quick_facts_btn1_text || $page->quick_facts_btn2_text)
                <div class="text-center mt-5" data-aos="fade-up" data-aos-delay="200">
                    @if($page->quick_facts_btn1_text)
                    <a href="{{ $page->quick_facts_btn1_link ?? '#' }}" class="upg-qf-btn upg-qf-btn--primary">
                        {{ $page->quick_facts_btn1_text }}
                    </a>
                    @endif
                    @if($page->quick_facts_btn2_text)
                    <a href="{{ $page->quick_facts_btn2_link ?? '#' }}" class="upg-qf-btn upg-qf-btn--outline ms-3">
                        {{ $page->quick_facts_btn2_text }}
                    </a>
                    @endif
                </div>
                @endif

            </div>
        </section>
        @endif

        {{-- ═══════════════════════════════════════════════════════
        11. CTA BLOCK 2 — Final CTA
        ═══════════════════════════════════════════════════════ --}}
        @if($page->cta2_enabled)
<section class="upg-cta2-section" @if($page->cta2_bg_color && $page->cta2_bg_color !== '#ffffff') style="background-color:{{ $page->cta2_bg_color }}" @endif>
    <div class="container">
        <div class="row align-items-center upg-cta2-row">

            @if($page->featured_image)
            <div class="col-lg-6" data-aos="fade-right">
                <div class="upg-cta2-img-wrap">
                    <img src="{{ $page->featured_image_url }}" class="img-fluid" alt="{{ $page->cta2_title }}">
                </div>
            </div>
            @endif

            <div class="col-lg-{{ $page->featured_image ? '6' : '8 mx-auto' }}" data-aos="fade-left">
                <div class="upg-cta2-content {{ !$page->featured_image ? 'text-center' : '' }}">
                    @if($page->cta2_title)
                    <h2 class="upg-cta2-title">{{ $page->cta2_title }}</h2>
                    @endif
                    @if($page->cta2_description)
                    <p class="upg-cta2-desc">{{ $page->cta2_description }}</p>
                    @endif
                    <div class="upg-cta2-buttons">
                        @if($page->cta2_primary_text)
                        <a href="{{ $page->cta2_primary_link ?? '#' }}" class="upg-cta2-btn upg-cta2-btn--primary">
                            {{ $page->cta2_primary_text }}
                        </a>
                        @endif
                        @if($page->cta2_secondary_text)
                        <a href="{{ $page->cta2_secondary_link ?? '#' }}" class="upg-cta2-btn upg-cta2-btn--outline">
                            {{ $page->cta2_secondary_text }}
                        </a>
                        @endif
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
@endif

    </main>

    <style>
        .upg-editor-content {
            line-height: 1.85;
            color: #4a5568;
        }

        .upg-editor-content h2,
        .upg-editor-content h3 {
            margin-top: 1.5rem;
            font-weight: 700;
            color: #1a2035;
        }

        .upg-editor-content img {
            max-width: 100%;
            border-radius: 8px;
            margin: 12px 0;
        }

        .upg-editor-content ul {
            padding-left: 1.4rem;
        }

        .upg-editor-content ul li {
            margin-bottom: 8px;
        }

        .upg-card-link {
            display: inline-block;
            margin-top: 8px;
            font-size: 12px;
            font-weight: 700;
            color: #1a6fc4;
        }

        /* ── Link Boxes ─────────────────────────────────────── */
        .upg-link-boxes {
            background-color: #f5f6f7;
        }

        .upg-lb-card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 28px 28px 24px;
            height: 100%;
        }

        .upg-lb-box-title {
            font-weight: 700;
            color: #1a2035;
            font-size: 1rem;
            margin-bottom: 14px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
        }

        .upg-lb-links {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .upg-lb-links li {
            margin-bottom: 9px;
        }

        .upg-lb-links li a {
            color: #2d3748;
            text-decoration: underline;
            font-size: 0.92rem;
            transition: color 0.2s;
        }

        .upg-lb-links li a:hover {
            color: #1a6fc4;
        }

        /* ── Quick Facts ─────────────────────────────────────── */
        .upg-quick-facts {
            background-color: #eef4fb;
            overflow: hidden;
            position: relative;
        }

        .upg-qf-pattern {
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(100, 140, 200, 0.12) 1px, transparent 1px),
                linear-gradient(90deg, rgba(100, 140, 200, 0.12) 1px, transparent 1px);
            background-size: 36px 36px;
            pointer-events: none;
        }

        .upg-qf-grid {
            max-width: 950px;
        }

        .upg-qf-col {
            padding: 0 24px;
        }

        .upg-qf-item {
            border-top: 2px solid #1a3d7c;
            padding: 22px 0 18px;
        }

        .upg-qf-label {
            color: #1a3d7c;
            font-weight: 700;
            font-size: 1rem;
            margin-bottom: 6px;
        }

        .upg-qf-value {
            color: #2d3748;
            font-size: 0.95rem;
            margin-bottom: 0;
        }

        .upg-qf-btn {
            display: inline-block;
            padding: 13px 32px;
            font-weight: 700;
            font-size: 0.82rem;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            border-radius: 4px;
            text-decoration: none;
            transition: background 0.25s, color 0.25s, border-color 0.25s;
        }

        .upg-qf-btn--primary {
            background-color: #c0392b;
            color: #fff;
            border: 2px solid #c0392b;
        }

        .upg-qf-btn--primary:hover {
            background-color: #a93226;
            border-color: #a93226;
            color: #fff;
        }

        .upg-qf-btn--outline {
            background: transparent;
            color: #c0392b;
            border: 2px solid #c0392b;
        }

        .upg-qf-btn--outline:hover {
            background-color: #c0392b;
            color: #fff;
        }

        @media (max-width: 767px) {
            .upg-qf-col { padding: 0 8px; }
            .upg-qf-btn { display: block; width: 100%; text-align: center; margin: 6px 0 !important; }
        }
    </style>

@endsection