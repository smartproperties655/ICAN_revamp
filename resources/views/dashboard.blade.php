@extends('layouts.app')

@section('title', __('Dashboard'))

@section('content')
    <div class="page-heading">
        <h3>{{ __('Dashboard') }}</h3>
    </div>

    <div class="page-content">
        @if (session('status'))
            <div class="alert alert-success alert-dismissible show fade">
                {{ session('status') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card glass-hero">
            <div class="card-body">
                <h4>Hi 👋, {{ auth()->user()->name }}</h4>
                <p>{{ now()->format('l, j F Y') }}</p>
            </div>
        </div>

        @if ($stats)
            <div class="stat-grid">
                @foreach ($stats as $stat)
                    <a href="{{ route($stat['route']) }}" class="card stat-tile">
                        <span class="stat-icon"><i class="bi bi-{{ $stat['icon'] }}" aria-hidden="true"></i></span>
                        <span class="stat-label">{{ __($stat['label']) }}</span>
                        <span class="stat-value">{{ number_format($stat['total']) }}</span>
                        <span class="stat-detail">{{ $stat['detail'] }}</span>
                    </a>
                @endforeach
            </div>
        @endif

        <div class="row">
            @if ($latestBlogs !== null)
                <div class="col-lg-6">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            {{ __('Latest blogs') }}
                            <a href="{{ route('blogs.index') }}">{{ __('View all') }}</a>
                        </div>
                        <ul class="dash-list">
                            @forelse ($latestBlogs as $blog)
                                <li>
                                    <div>
                                        <a href="{{ route('blogs.show', $blog->id) }}">{{ $blog->title }}</a>
                                        <small>{{ $blog->blog_category?->title ?? __('No category') }} · {{ $blog->created_at?->format('j M Y') }}</small>
                                    </div>
                                    <span class="badge bg-{{ $blog->is_published ? 'success' : 'secondary' }}">
                                        {{ $blog->is_published ? __('Published') : __('Draft') }}
                                    </span>
                                </li>
                            @empty
                                <li class="dash-empty">{{ __('No blogs yet.') }}</li>
                            @endforelse
                        </ul>
                    </div>
                </div>
            @endif

            @if ($upcomingEvents !== null)
                <div class="col-lg-6">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            {{ __('Upcoming events') }}
                            <a href="{{ route('events.index') }}">{{ __('View all') }}</a>
                        </div>
                        <ul class="dash-list">
                            @forelse ($upcomingEvents as $event)
                                <li>
                                    <div>
                                        <a href="{{ route('events.show', $event->id) }}">{{ $event->title }}</a>
                                        <small>{{ $event->venue ?: __('Venue not set') }}</small>
                                    </div>
                                    <span class="dash-date">{{ $event->event_date->format('j M Y') }}</span>
                                </li>
                            @empty
                                <li class="dash-empty">{{ __('No upcoming published events.') }}</li>
                            @endforelse
                        </ul>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection
