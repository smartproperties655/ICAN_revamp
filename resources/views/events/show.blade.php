@extends('layouts.app')

@section('title', __('Detail of Event'))

@section('content')
    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-8 order-md-1 order-last">
                    <h3>{{ $event->title }}</h3>
                    <p class="text-subtitle text-muted">{{ __('Event Detail') }}</p>
                </div>
                <x-breadcrumb>
                    <li class="breadcrumb-item"><a href="/">{{ __('Dashboard') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('events.index') }}">{{ __('Events') }}</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ __('Detail') }}</li>
                </x-breadcrumb>
            </div>
        </div>

        <section class="section">
            <div class="row">

                {{-- ── LEFT COLUMN ─────────────────────────────────── --}}
                <div class="col-md-8">

                    {{-- Basic Info --}}
                    <div class="card mb-4">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="mb-0"><i class="bi bi-calendar-event me-2"></i>{{ __('Event Information') }}</h5>
                            <span class="badge bg-{{ $event->is_published ? 'success' : 'secondary' }}">
                                {{ $event->is_published ? __('Published') : __('Draft') }}
                            </span>
                        </div>
                        <div class="card-body">
                            <table class="table table-borderless mb-0">
                                <tr>
                                    <td class="fw-bold text-muted" style="width:200px">{{ __('Title') }}</td>
                                    <td>{{ $event->title }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-muted">{{ __('Tagline') }}</td>
                                    <td>{{ $event->tagline ?? '—' }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-muted">{{ __('Category') }}</td>
                                    <td>{{ $event->event_category?->title ?? '—' }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-muted">{{ __('Event Date') }}</td>
                                    <td>{{ $event->event_date ? $event->event_date->format('F d, Y') : '—' }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-muted">{{ __('Event Time') }}</td>
                                    <td>{{ $event->event_time ?? '—' }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-muted">{{ __('Venue') }}</td>
                                    <td>{{ $event->venue ?? '—' }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-muted">{{ __('Delivery Mode') }}</td>
                                    <td>{{ $event->delivery_mode ?? '—' }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-muted">{{ __('Duration') }}</td>
                                    <td>{{ $event->duration ?? '—' }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-muted">{{ __('Language') }}</td>
                                    <td>{{ $event->language ?? '—' }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-muted">{{ __('Certificate') }}</td>
                                    <td>{{ $event->certificate ?? '—' }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-muted">{{ __('Register Link') }}</td>
                                    <td>
                                        @if($event->register_link)
                                            <a href="{{ $event->register_link }}"
                                                target="_blank">{{ $event->register_link }}</a>
                                        @else —
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-muted">{{ __('Sort Order') }}</td>
                                    <td>{{ $event->sort_order }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-muted">{{ __('Created At') }}</td>
                                    <td>{{ $event->created_at->format('Y-m-d H:i:s') }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-muted">{{ __('Updated At') }}</td>
                                    <td>{{ $event->updated_at->format('Y-m-d H:i:s') }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    {{-- About Event --}}
                    @if($event->about_event)
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="mb-0"><i class="bi bi-file-text me-2"></i>{{ __('About Event') }}</h5>
                            </div>
                            <div class="card-body">
                                <p class="mb-0">{{ $event->about_event }}</p>
                            </div>
                        </div>
                    @endif

                    {{-- Who Should Attend --}}
                    @if(!empty($event->who_should_attend))
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="mb-0"><i class="bi bi-people me-2"></i>{{ __('Who Should Attend') }}</h5>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    @foreach($event->who_should_attend as $who)
                                        <div class="col-md-6">
                                            <div class="d-flex gap-3 align-items-start">
                                                <div
                                                    style="width:38px;height:38px;background:#e8f1fb;border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                                    <i class="bi {{ $who['icon'] ?? 'bi-person-fill' }} text-primary"></i>
                                                </div>
                                                <div>
                                                    <div class="fw-semibold small">{{ $who['title'] ?? '—' }}</div>
                                                    <div class="text-muted small">{{ $who['description'] ?? '' }}</div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif

                    {{-- What You'll Learn --}}
                    @if(!empty($event->what_you_learn))
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="mb-0"><i class="bi bi-check2-square me-2"></i>{{ __("What You'll Learn") }}</h5>
                            </div>
                            <div class="card-body">
                                <ul class="list-unstyled mb-0">
                                    @foreach($event->what_you_learn as $item)
                                        <li class="d-flex gap-2 mb-2">
                                            <i class="bi bi-check-circle-fill text-success flex-shrink-0 mt-1"></i>
                                            <span>{{ $item }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    @endif

                    {{-- What to Expect --}}
                    @if(!empty($event->what_to_expect))
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="mb-0"><i class="bi bi-star me-2"></i>{{ __('What to Expect') }}</h5>
                            </div>
                            <div class="card-body">
                                <ul class="list-unstyled mb-0">
                                    @foreach($event->what_to_expect as $item)
                                        <li class="d-flex gap-2 mb-2">
                                            <i class="bi bi-check-circle-fill text-primary flex-shrink-0 mt-1"></i>
                                            <span>{{ $item }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    @endif

                    {{-- Agenda --}}
                    @if(!empty($event->agenda))
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="mb-0"><i class="bi bi-calendar2-week me-2"></i>{{ __('Agenda') }}</h5>
                            </div>
                            <div class="card-body p-0">
                                <table class="table table-hover mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>{{ __('Session') }}</th>
                                            <th>{{ __('Time') }}</th>
                                            <th>{{ __('Detail') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($event->agenda as $ag)
                                            <tr>
                                                <td class="fw-semibold">
                                                    <i class="bi bi-bookmark-fill text-primary me-2"></i>
                                                    {{ $ag['session'] ?? '—' }}
                                                </td>
                                                <td>
                                                    @if(!empty($ag['time']))
                                                        <i class="bi bi-clock me-1 text-muted"></i>{{ $ag['time'] }}
                                                    @else —
                                                    @endif
                                                </td>
                                                <td class="text-muted small">{{ $ag['detail'] ?? '—' }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endif

                    {{-- FAQs --}}
                    @if(!empty($event->faqs))
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="mb-0"><i class="bi bi-patch-question me-2"></i>{{ __('FAQs') }}</h5>
                            </div>
                            <div class="card-body">
                                @foreach($event->faqs as $i => $faq)
                                    <div class="{{ !$loop->last ? 'border-bottom pb-3 mb-3' : '' }}">
                                        <div class="fw-semibold mb-1">
                                            <i class="bi bi-question-circle text-primary me-2"></i>
                                            {{ $faq['question'] ?? '—' }}
                                        </div>
                                        <div class="text-muted small ps-4">{{ $faq['answer'] ?? '—' }}</div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                </div>{{-- end col-md-8 --}}

                {{-- ── RIGHT COLUMN ─────────────────────────────────── --}}
                <div class="col-md-4">

                    {{-- Hero Image --}}
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="bi bi-image me-2"></i>{{ __('Hero Image') }}</h5>
                        </div>
                        <div class="card-body p-2">
                            @if($event->hero_image)
                                <img src="{{ $event->hero_image_url }}" alt="{{ $event->title }}" class="img-fluid rounded"
                                    style="width:100%;max-height:180px;object-fit:cover;">
                            @else
                                <div class="text-muted text-center py-3">
                                    <i class="bi bi-image fs-1 d-block mb-1"></i>
                                    {{ __('No image uploaded') }}
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- Quick Stats --}}
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="bi bi-bar-chart me-2"></i>{{ __('Quick Stats') }}</h5>
                        </div>
                        <div class="card-body">
                            @php
                                $stats = [
                                    ['label' => __('Fee'), 'value' => $event->formatted_price, 'icon' => 'bi-cash-stack', 'color' => 'success'],
                                    ['label' => __('Category'), 'value' => $event->event_category?->title ?? '—', 'icon' => 'bi-folder', 'color' => 'primary'],
                                    ['label' => __('Date'), 'value' => $event->event_date ? $event->event_date->format('M d, Y') : '—', 'icon' => 'bi-calendar3', 'color' => 'info'],
                                    ['label' => __('Time'), 'value' => $event->event_time ?? '—', 'icon' => 'bi-clock', 'color' => 'warning'],
                                    ['label' => __('Venue'), 'value' => $event->venue ?? '—', 'icon' => 'bi-geo-alt', 'color' => 'danger'],
                                    ['label' => __('Mode'), 'value' => $event->delivery_mode ?? '—', 'icon' => 'bi-laptop', 'color' => 'secondary'],
                                    ['label' => __('Agenda Items'), 'value' => count($event->agenda ?? []), 'icon' => 'bi-calendar2-week', 'color' => 'primary'],
                                    ['label' => __('FAQs'), 'value' => count($event->faqs ?? []), 'icon' => 'bi-patch-question', 'color' => 'info'],
                                    ['label' => __('Status'), 'value' => $event->is_published ? 'Published' : 'Draft', 'icon' => 'bi-flag', 'color' => $event->is_published ? 'success' : 'secondary'],
                                ];
                            @endphp
                            @foreach($stats as $stat)
                                <div class="d-flex align-items-start gap-2 py-2 {{ !$loop->last ? 'border-bottom' : '' }}">
                                    <i class="bi {{ $stat['icon'] }} text-{{ $stat['color'] }} mt-1 flex-shrink-0"></i>
                                    <div>
                                        <div class="small text-muted">{{ $stat['label'] }}</div>
                                        <div class="fw-semibold small">{{ $stat['value'] }}</div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- ================================================================
                    Replace the @if(!empty($event->speakers)) block in events/show.blade.php
                    Place it between the Quick Stats card and the Brochure card
                    ================================================================ --}}

                    {{-- Speakers --}}
                    @if(!empty($event->speakers))
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="mb-0"><i class="bi bi-person-badge me-2"></i>{{ __('Speakers') }}</h5>
                            </div>
                            <div class="card-body">
                                @foreach($event->speakers as $i => $speaker)
                                    @if(!empty($speaker['name']))
                                        <div class="d-flex align-items-start gap-3 {{ !$loop->last ? 'border-bottom pb-3 mb-3' : '' }}">

                                            {{-- Photo --}}
                                            <img src="{{ !empty($speaker['image']) ? asset('storage/' . $speaker['image']) : asset('assets/img/person/default.webp') }}"
                                                alt="{{ $speaker['name'] }}"
                                                style="width:52px;height:52px;border-radius:50%;object-fit:cover;border:2px solid #e2e8f0;flex-shrink:0;">

                                            {{-- Info --}}
                                            <div class="flex-grow-1">
                                                <div class="fw-semibold">{{ $speaker['name'] }}</div>
                                                @if(!empty($speaker['detail']))
                                                    <div class="text-muted small mt-1">{{ $speaker['detail'] }}</div>
                                                @endif
                                                @if(!empty($speaker['linkedin']))
                                                    <a href="{{ $speaker['linkedin'] }}" target="_blank"
                                                        class="btn btn-sm btn-outline-primary mt-2">
                                                        <i class="bi bi-linkedin me-1"></i> LinkedIn
                                                    </a>
                                                @endif
                                            </div>

                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- Brochure --}}
                    @if($event->brochure)
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="mb-0"><i class="bi bi-file-pdf me-2"></i>{{ __('Brochure') }}</h5>
                            </div>
                            <div class="card-body">
                                <a href="{{ $event->brochure_url }}" target="_blank" class="btn btn-outline-danger w-100">
                                    <i class="bi bi-download me-1"></i> {{ __('Download Brochure') }}
                                </a>
                            </div>
                        </div>
                    @endif

                    {{-- Actions --}}
                    <div class="card">
                        <div class="card-body d-flex flex-column gap-2">
                            <a href="{{ route('events.edit', $event) }}" class="btn btn-primary w-100">
                                <i class="bi bi-pencil me-1"></i> {{ __('Edit Event') }}
                            </a>
                            <a href="{{ route('events.index') }}" class="btn btn-secondary w-100">
                                <i class="bi bi-arrow-left me-1"></i> {{ __('Back to List') }}
                            </a>
                            <form action="{{ route('events.destroy', $event) }}" method="POST"
                                onsubmit="return confirm('{{ __('Are you sure you want to delete this event?') }}')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger w-100">
                                    <i class="bi bi-trash me-1"></i> {{ __('Delete Event') }}
                                </button>
                            </form>
                        </div>
                    </div>

                </div>{{-- end col-md-4 --}}

            </div>
        </section>
    </div>
@endsection