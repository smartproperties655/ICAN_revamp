@extends('frontend.layout.casht_master')
@section('title', $event->meta_title ?? $event->title)

@section('content')
    <main class="main">

        {{-- Page Title / Breadcrumb --}}
        <div class="page-title light-background">
            <div class="container d-lg-flex justify-content-between align-items-center">
                <h1 class="mb-2 mb-lg-0">{{ $event->title }}</h1>
                <nav class="breadcrumbs">
                    <ol>
                        <li><a href="{{ url('/') }}">Home</a></li>
                        <li><a href="{{ route('events.frontend.index') }}">Events</a></li>
                        <li class="current">{{ Str::limit($event->title, 40) }}</li>
                    </ol>
                </nav>
            </div>
        </div>

        {{-- Hero Section --}}
        {{-- Hero Section --}}
        <section id="courses-hero" class="courses-hero section">
            <div class="hero-content">
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
                            <div class="hero-text">
                                <div class="course-badge">
                                    @if($event->event_category)
                                        <span class="category">{{ $event->event_category->title }}</span>
                                    @endif
                                </div>
                                <h1>{{ $event->title }}</h1>
                                @if($event->tagline)
                                    <p class="lead">{{ $event->tagline }}</p>
                                @elseif($event->desp)
                                    <p>{{ $event->desp }}</p>
                                @endif

                                {{-- Date / Time / Venue --}}
                                <div class="event-hero-meta">
                                    @if($event->event_date)
                                        <div class="event-hero-meta-item">
                                            <i class="bi bi-calendar3"></i>
                                            <span>{{ $event->event_date->format('F d, Y') }}</span>
                                        </div>
                                    @endif
                                    @if($event->event_time)
                                        <div class="event-hero-meta-item">
                                            <i class="bi bi-clock"></i>
                                            <span>{{ $event->event_time }}</span>
                                        </div>
                                    @endif


                                </div>
                                @if($event->venue)

                                    <div class="event-hero-meta-item">
                                        <i class="bi bi-geo-alt"></i>
                                        <span>{!! $event->venue !!}sdfdsf</span>
                                    </div>
                                @endif

                                <div class="hero-buttons mt-3">
                                    @if($event->register_link)
                                        <a href="{{ $event->register_link }}" target="_blank" class="btn btn-primary">
                                            Register Now
                                        </a>
                                    @endif



                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6" data-aos="fade-up" data-aos-delay="200">
                            <div class="hero-image">
                                <div class="main-image">
                                    <img src="{{ $event->hero_image_url }}" alt="{{ $event->title }}" class="img-fluid">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Event Details --}}
        <section id="course-details" class="course-details section">
            <div class="container" data-aos="fade-up" data-aos-delay="100">
                <div class="row">

                    {{-- LEFT: Tab Content --}}
                    <div class="col-lg-8">
                        <div class="course-nav-tabs" data-aos="fade-up" data-aos-delay="300">

                            <ul class="nav nav-tabs" id="eventTab" role="tablist">
                                <li class="nav-item">
                                    <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#ev-overview"
                                        type="button" role="tab">
                                        <i class="bi bi-layout-text-window-reverse"></i> Overview
                                    </button>
                                </li>
                                @if(!empty($event->agenda))
                                    <li class="nav-item">
                                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#ev-agenda" type="button"
                                            role="tab">
                                            <i class="bi bi-calendar2-week"></i> Agenda
                                        </button>
                                    </li>
                                @endif
                                @if(!empty($event->faqs))
                                    <li class="nav-item">
                                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#ev-faqs" type="button"
                                            role="tab">
                                            <i class="bi bi-patch-question"></i> FAQs
                                        </button>
                                    </li>
                                @endif
                            </ul>

                            <div class="tab-content" id="eventTabContent">

                                {{-- OVERVIEW TAB --}}
                                <div class="tab-pane fade show active" id="ev-overview" role="tabpanel">

                                    @if($event->about_event)
                                        <div class="overview-section">
                                            <h3>About Event
                                            </h3>
                                            <p>{{ $event->about_event }}</p>
                                        </div>
                                    @endif

                                    @if(!empty($event->who_should_attend))
                                        <div class="skills-grid">
                                            <h3>Who Should Attend?</h3>
                                            <div class="row">
                                                @foreach($event->who_should_attend as $group)
                                                    <div class="col-md-6">
                                                        <div class="skill-item">
                                                            <div class="skill-icon">
                                                                <i class="bi {{ $group['icon'] ?? 'bi-person-fill' }}"></i>
                                                            </div>
                                                            <div class="skill-content">
                                                                <h5>{{ $group['title'] ?? '' }}</h5>
                                                                <p>{{ $group['description'] ?? '' }}</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif

                                    @if(!empty($event->what_you_learn))
                                        <div class="requirements-section">
                                            <h3>What You'll Learn</h3>
                                            <ul class="requirements-list">
                                                @foreach($event->what_you_learn as $item)
                                                    <li><i class="bi bi-check2"></i> {{ $item }}</li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endif

                                    @if(!empty($event->what_to_expect))
                                        <div class="requirements-section mt-5">
                                            <h3>What to Expect</h3>
                                            <ul class="requirements-list">
                                                @foreach($event->what_to_expect as $item)
                                                    <li><i class="bi bi-check2"></i> {{ $item }}</li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endif

                                </div>
                                {{-- END OVERVIEW --}}

                                {{-- AGENDA TAB --}}
                                @if(!empty($event->agenda))
                                    <div class="tab-pane fade" id="ev-agenda" role="tabpanel">
                                        <div class="accordion" id="agendaAccordion">
                                            @foreach($event->agenda as $ai => $ag)
                                                <div class="accordion-item">
                                                    <h2 class="accordion-header">
                                                        <button class="accordion-button {{ $ai > 0 ? 'collapsed' : '' }}"
                                                            type="button" data-bs-toggle="collapse" data-bs-target="#ag{{ $ai }}"
                                                            data-bs-parent="#agendaAccordion">
                                                            <div
                                                                class="d-flex justify-content-between align-items-center w-100 pe-3">
                                                                <span class="fw-semibold">{{ $ag['session'] ?? '' }}</span>
                                                                @if(!empty($ag['time']))
                                                                    <span class="text-muted small fw-normal">{{ $ag['time'] }}</span>
                                                                @endif
                                                            </div>
                                                        </button>
                                                    </h2>
                                                    <div id="ag{{ $ai }}"
                                                        class="accordion-collapse collapse {{ $ai === 0 ? 'show' : '' }}"
                                                        data-bs-parent="#agendaAccordion">
                                                        <div class="accordion-body text-muted">
                                                            {{ $ag['detail'] ?? '' }}
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                                {{-- END AGENDA --}}

                                {{-- FAQS TAB --}}
                                @if(!empty($event->faqs))
                                    <div class="tab-pane fade" id="ev-faqs" role="tabpanel">
                                        <div class="accordion" id="FaqAccordion">
                                            @foreach($event->faqs as $i => $faq)
                                                <div class="accordion-item">
                                                    <h2 class="accordion-header">
                                                        <button class="accordion-button {{ $i > 0 ? 'collapsed' : '' }}"
                                                            type="button" data-bs-toggle="collapse" data-bs-target="#faq{{ $i }}"
                                                            data-bs-parent="#FaqAccordion">
                                                            {{ $faq['question'] ?? '' }}
                                                        </button>
                                                    </h2>
                                                    <div id="faq{{ $i }}"
                                                        class="accordion-collapse collapse {{ $i === 0 ? 'show' : '' }}"
                                                        data-bs-parent="#FaqAccordion">
                                                        <div class="accordion-body">
                                                            {{ $faq['answer'] ?? '' }}
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                                {{-- END FAQS --}}

                            </div>
                        </div>
                    </div>

                    {{-- RIGHT: Quick Info Card --}}
                    <div class="col-lg-4">

                        <div class="enrollment-card" data-aos="fade-up" data-aos-delay="200">

                            <div class="card-header">

                                {{-- Event icon + title (no video thumbnail) --}}

                                <div class="text-center mb-3">
                                    <div
                                        style="width:56px;height:56px;background:#d63031;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto;">
                                        <i class="bi bi-info-lg"
                                            style="font-size:30px;color:#fff;line-height:1;display:flex;"></i>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center gap-3 mb-3">
                                    <div
                                        style="width:48px;height:48px;background:#e8f1fb;border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                        <i class="bi bi-calendar-event" style="font-size:22px;"></i>
                                    </div>
                                    <h5 class="mb-0 fw-bold lh-sm">{{ $event->title }}</h5>
                                </div>

                                {{-- Price --}}
                                <div class="price-display">
                                    <span class="current-price">{{ $event->formatted_price }}</span>
                                    @if($event->original_price && !$event->is_free)
                                        <span class="original-price">
                                            {{ $event->currency }} {{ number_format($event->original_price, 0) }}
                                        </span>
                                    @endif
                                </div>

                            </div>

                            <div class="card-body mt-0 pt-0">
                                <div class="course-highlights">



                                    @if($event->delivery_mode)
                                        <div class="highlight-item">
                                            <i class="bi bi-building"></i>
                                            <span>{{ $event->delivery_mode }}</span>
                                        </div>
                                    @endif

                                    @if($event->duration)
                                        <div class="highlight-item">
                                            <i class="bi bi-hourglass-split"></i>
                                            <span>{{ $event->duration }}</span>
                                        </div>
                                    @endif

                                    @if($event->certificate)
                                        <div class="highlight-item">
                                            <i class="bi bi-award"></i>
                                            <span>{{ $event->certificate }}</span>
                                        </div>
                                    @endif

                                    @if($event->language)
                                        <div class="highlight-item">
                                            <i class="bi bi-translate"></i>
                                            <span>{{ $event->language }}</span>
                                        </div>
                                    @endif

                                </div>

                                <div class="action-buttons">
                                    @if($event->register_link)
                                        <a href="{{ $event->register_link }}" target="_blank"
                                            class="btn btn-primary custom w100">
                                            Register Now
                                        </a>
                                    @endif
                                    @if($event->brochure)
                                        <a href="{{ $event->brochure_url }}" target="_blank" class="btn-secondary w100">
                                            Download Brochure
                                        </a>
                                    @endif
                                </div>
                            </div>

                        </div>

                        {{-- Speaker Card --}}
                        @if($event->speaker_name)
                            <div class="instructor-widget-card mt-4" data-aos="fade-up" data-aos-delay="300">
                                <div class="iwc-avatar-wrap">
                                    <img src="{{ $event->speaker_image_url }}" alt="{{ $event->speaker_name }}"
                                        class="iwc-avatar">
                                </div>
                                <div class="iwc-body">
                                    <h6 class="iwc-name">{{ $event->speaker_name }}</h6>
                                    @if($event->speaker_detail)
                                        <p class="iwc-designation">{{ Str::limit($event->speaker_detail, 120) }}</p>
                                    @endif
                                    @if($event->speaker_linkedin)
                                        <a href="{{ $event->speaker_linkedin }}" target="_blank" class="btn-primary custom w100">
                                            <i class="bi bi-linkedin me-1"></i> LinkedIn Profile
                                        </a>
                                    @endif
                                </div>
                            </div>
                        @endif

                    </div>

                </div>



                @if(!empty($event->speakers))
                    <div class="row mt-4" data-aos="fade-up" data-aos-delay="300">
                        <div class="ndma-speakers-section__header">
                            <h3>Speakers</h3>
                        </div>
                        <div class="ndma-speakers-section__divider"></div>
                        <div class="ndma-speakers-grid">
                            @foreach($event->speakers as $speaker)
                                @if(!empty($speaker['name']))
                                    <div class="ndma-speaker-card">
                                        <div class="ndma-speaker-card__avatar">
                                            <img src="{{ !empty($speaker['image']) ? asset('storage/' . $speaker['image']) : asset('assets/img/person/default.webp') }}"
                                                alt="{{ $speaker['name'] }}">
                                        </div>
                                        <div class="ndma-speaker-card__info">
                                            <h6 class="ndma-speaker-card__name">{{ $speaker['name'] }}</h6>
                                            @if(!empty($speaker['detail']))
                                                <p class="ndma-speaker-card__role">{{ $speaker['detail'] }}</p>
                                            @endif
                                            @if(!empty($speaker['linkedin']))
                                                <a href="{{ $speaker['linkedin'] }}" target="_blank" class="ndma-speaker-card__linkedin">
                                                    <i class="bi bi-linkedin"></i>
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </section>

        <section class="ndma-speakers-section">

        </section>

        {{-- CTA: Register Now --}}


        {{-- Related Events --}}
        @if($relatedEvents->isNotEmpty())
            <section id="featured-courses" class="featured-courses section light-background">
                <div class="container section-title" data-aos="fade-up">
                    <h2>Related Events &amp; Programs</h2>
                </div>
                <div class="container" data-aos="fade-up" data-aos-delay="100">
                    <div class="row gy-4">
                        @foreach($relatedEvents as $i => $rel)
                            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="{{ ($i + 2) * 100 }}">
                                <div class="course-card">
                                    <div class="course-image">
                                        <img src="{{ $rel->hero_image_url }}" alt="{{ $rel->title }}" class="img-fluid">
                                    </div>
                                    <div class="course-content">
                                        <h3>
                                            <a href="{{ route('events.frontend.show', $rel->slug) }}">{{ $rel->title }}</a>
                                        </h3>
                                        @if($rel->tagline)
                                            <p>{{ $rel->tagline }}</p>
                                        @elseif($rel->desp)
                                            <p>{{ Str::limit($rel->desp, 100) }}</p>
                                        @endif
                                        <a href="{{ route('events.frontend.show', $rel->slug) }}" class="btn-course">
                                            Learn More
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

    </main>
@endsection