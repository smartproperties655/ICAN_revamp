@extends('layouts.app')
@section('title', __('Announcement Detail'))

@section('content')
<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-8 order-md-1 order-last">
                <h3>{{ $announcement->title }}</h3>
                <p class="text-subtitle text-muted">{{ __('Announcement Detail') }}</p>
            </div>
            <x-breadcrumb>
                <li class="breadcrumb-item"><a href="/">{{ __('Dashboard') }}</a></li>
                <li class="breadcrumb-item"><a href="{{ route('announcements.index') }}">{{ __('Announcements') }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ __('Detail') }}</li>
            </x-breadcrumb>
        </div>
    </div>

    <section class="section">
        <div class="row">

            {{-- Left --}}
            <div class="col-md-8">

                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="bi bi-megaphone me-2"></i>{{ __('Announcement Information') }}</h5>
                        <span class="badge bg-{{ $announcement->status ? 'success' : 'secondary' }}">
                            {{ $announcement->status ? 'Active' : 'Inactive' }}
                        </span>
                    </div>
                    <div class="card-body">
                        <table class="table table-borderless mb-0">
                            <tr>
                                <td class="fw-bold text-muted" style="width:200px">{{ __('Title') }}</td>
                                <td>{{ $announcement->title }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold text-muted">{{ __('Category') }}</td>
                                <td>{{ $announcement->announcement_category?->title ?? '—' }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold text-muted">{{ __('Date') }}</td>
                                <td>{{ $announcement->announcement_date ? $announcement->announcement_date->format('F d, Y') : '—' }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold text-muted">{{ __('Created At') }}</td>
                                <td>{{ $announcement->created_at->format('Y-m-d H:i:s') }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold text-muted">{{ __('Updated At') }}</td>
                                <td>{{ $announcement->updated_at->format('Y-m-d H:i:s') }}</td>
                            </tr>
                        </table>
                    </div>
                </div>

                {{-- Description --}}
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-file-text me-2"></i>{{ __('Description') }}</h5>
                    </div>
                    <div class="card-body">
                        <p class="mb-0" style="line-height:1.8;">{{ $announcement->description }}</p>
                    </div>
                </div>

            </div>

            {{-- Right --}}
            <div class="col-md-4">

                {{-- CTA Info --}}
                @if($announcement->cta_text || $announcement->cta_type)
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-cursor me-2"></i>{{ __('CTA Button') }}</h5>
                    </div>
                    <div class="card-body">
                        <table class="table table-borderless mb-0">
                            <tr>
                                <td class="fw-bold text-muted small">{{ __('Button Text') }}</td>
                                <td class="small">{{ $announcement->cta_text ?? '—' }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold text-muted small">{{ __('Type') }}</td>
                                <td>
                                    @if($announcement->cta_type === 'url')
                                        <span class="badge bg-info">URL / Link</span>
                                    @elseif($announcement->cta_type === 'file')
                                        <span class="badge bg-warning text-dark">File Upload</span>
                                    @else
                                        <span class="text-muted small">—</span>
                                    @endif
                                </td>
                            </tr>
                            @if($announcement->cta_type === 'url' && $announcement->cta_url)
                            <tr>
                                <td class="fw-bold text-muted small">{{ __('URL') }}</td>
                                <td class="small">
                                    <a href="{{ $announcement->cta_url }}" target="_blank">
                                        {{ Str::limit($announcement->cta_url, 40) }}
                                    </a>
                                </td>
                            </tr>
                            @endif
                        </table>

                        @if($announcement->cta_link)
                        <a href="{{ $announcement->cta_link }}" target="_blank"
                            class="btn btn-primary w-100 mt-3">
                            <i class="bi bi-{{ $announcement->cta_type === 'file' ? 'download' : 'box-arrow-up-right' }} me-1"></i>
                            {{ $announcement->cta_text ?? 'Open Link' }}
                        </a>
                        @endif
                    </div>
                </div>
                @endif

                {{-- Actions --}}
                <div class="card">
                    <div class="card-body d-flex flex-column gap-2">
                        <a href="{{ route('announcements.edit', $announcement) }}" class="btn btn-primary w-100">
                            <i class="bi bi-pencil me-1"></i> {{ __('Edit') }}
                        </a>
                        <a href="{{ route('announcements.index') }}" class="btn btn-secondary w-100">
                            <i class="bi bi-arrow-left me-1"></i> {{ __('Back to List') }}
                        </a>
                        <form action="{{ route('announcements.destroy', $announcement) }}" method="POST"
                            onsubmit="return confirm('{{ __('Delete this announcement?') }}')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger w-100">
                                <i class="bi bi-trash me-1"></i> {{ __('Delete') }}
                            </button>
                        </form>
                    </div>
                </div>

            </div>

        </div>
    </section>
</div>
@endsection