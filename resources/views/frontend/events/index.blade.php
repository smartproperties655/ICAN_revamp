@extends('frontend.layout.casht_master')
@section('title', 'All Events')

@section('content')
    <main class="main">

        <div class="page-title light-background">
            <div class="container d-lg-flex justify-content-between align-items-center">
                <h1 class="mb-2 mb-lg-0">All Events</h1>
                <nav class="breadcrumbs">
                    <ol>
                        <li><a href="{{ url('/') }}">Home</a></li>
                        <li class="current"><a href="{{ route('events.frontend.index') }}">Events</a></li>
                    </ol>
                </nav>
            </div>
        </div>

        <section id="featured-courses" class="featured-courses section">
            <div class="container" data-aos="fade-up" data-aos-delay="100">

                <div class="row gy-4">
                    @forelse($events as $index => $event)
                        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="{{ ($index % 3 + 2) * 100 }}">
                            <div class="course-card">
                                <div class="course-image">
                                    <img src="{{ $event->hero_image_url }}" alt="{{ $event->title }}" class="img-fluid">
                                </div>
                                <div class="course-content">
                                    @if($event->event_category)
                                        <span class="category">{{ $event->event_category->title }}</span>
                                    @endif
                                    <h3>
                                        <a href="{{ route('events.frontend.show', $event->slug) }}">
                                            {{ $event->title }}
                                        </a>
                                    </h3>
                                    @if($event->tagline)
                                        <p>{{ $event->tagline }}</p>
                                    @elseif($event->desp)
                                        <p>{{ Str::limit($event->desp, 100) }}</p>
                                    @endif

                                    {{-- Date / Time / Venue --}}
                                    <div class="d-flex flex-column gap-1 mb-3">
                                        @if($event->event_date)
                                            <small class="text-muted">
                                                <i class="bi bi-calendar3 me-1"></i>
                                                {{ $event->event_date->format('F d, Y') }}
                                            </small>
                                        @endif
                                        @if($event->event_time)
                                            <small class="text-muted">
                                                <i class="bi bi-clock me-1"></i>
                                                {{ $event->event_time }}
                                            </small>
                                        @endif
                                        @if($event->venue)
                                            <small class="text-muted">
                                                <i class="bi bi-geo-alt me-1"></i>
                                                {{ $event->venue }}
                                            </small>
                                        @endif

                                    </div>



                                    <div class="price mb-2">
                                        <span class="fw-bold">{{ $event->formatted_price }}</span>
                                        @if($event->original_price && !$event->is_free)
                                            <span class="text-muted text-decoration-line-through ms-2">
                                                {{ $event->currency }} {{ number_format($event->original_price, 0) }}
                                            </span>
                                        @endif
                                    </div>

                                    <a href="{{ route('events.frontend.show', $event->slug) }}" class="btn-course">
                                        Learn More
                                    </a>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12 text-center py-5">
                            <i class="bi bi-calendar-x fs-1 text-muted d-block mb-3"></i>
                            <h5 class="text-muted">No events found.</h5>
                        </div>
                    @endforelse
                </div>

                {{-- Pagination --}}
                @if($events->hasPages())
                    <div class="d-flex justify-content-center mt-5">
                        {{ $events->withQueryString()->links() }}
                    </div>
                @endif

            </div>
        </section>

    </main>
@endsection