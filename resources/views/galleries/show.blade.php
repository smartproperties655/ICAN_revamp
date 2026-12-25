@extends('layouts.app')
@section('title', __('Gallery Detail'))

@section('content')
    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-8 order-md-1 order-last">
                    <h3>{{ $gallery->title ?? __('Gallery Detail') }}</h3>
                    <p class="text-subtitle text-muted">{{ __('Gallery slides and images.') }}</p>
                </div>
                <x-breadcrumb>
                    <li class="breadcrumb-item"><a href="/">{{ __('Dashboard') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('galleries.index') }}">{{ __('Galleries') }}</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ __('Detail') }}</li>
                </x-breadcrumb>
            </div>
        </div>

        <section class="section">
            <div class="row">

                <div class="col-md-9">

                    @foreach(['slide1' => 'Slide 1', 'slide2' => 'Slide 2', 'slide3' => 'Slide 3'] as $slide => $label)
                        @if(!empty($gallery->$slide))
                            <div class="card mb-4">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h5 class="mb-0"><i class="bi bi-images me-2"></i>{{ $label }}</h5>
                                    <span class="badge bg-primary">{{ count($gallery->$slide) }} image(s)</span>
                                </div>
                                <div class="card-body">
                                    <div class="row g-3">
                                        @foreach($gallery->$slide as $img)
                                            <div class="col-md-3 col-sm-4 col-6">
                                                <div class="border rounded overflow-hidden" style="height:100px;">
                                                    <img src="{{ asset('storage/' . $img['src']) }}" alt="{{ $img['alt'] ?? '' }}"
                                                        class="w-100 h-100" style="object-fit:cover;"
                                                        title="{{ $img['alt'] ?? '' }} | Sort: {{ $img['sort_order'] ?? 0 }}">
                                                </div>
                                                @if(!empty($img['alt']))
                                                    <small class="text-muted d-block mt-1 text-center">{{ $img['alt'] }}</small>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endforeach

                </div>

                <div class="col-md-3">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="bi bi-info-circle me-2"></i>{{ __('Info') }}</h5>
                        </div>
                        <div class="card-body">
                            <table class="table table-borderless mb-0">
                                <tr>
                                    <td class="fw-bold text-muted small">{{ __('Title') }}</td>
                                    <td class="small">{{ $gallery->title ?? '—' }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-muted small">{{ __('Status') }}</td>
                                    <td>
                                        <span class="badge bg-{{ $gallery->is_active ? 'success' : 'secondary' }}">
                                            {{ $gallery->is_active ? 'Active' : 'Inactive' }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-muted small">{{ __('Slide 1') }}</td>
                                    <td class="small">{{ count($gallery->slide1 ?? []) }} images</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-muted small">{{ __('Slide 2') }}</td>
                                    <td class="small">{{ count($gallery->slide2 ?? []) }} images</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-muted small">{{ __('Slide 3') }}</td>
                                    <td class="small">{{ count($gallery->slide3 ?? []) }} images</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-muted small">{{ __('Created') }}</td>
                                    <td class="small">{{ $gallery->created_at->format('Y-m-d') }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-body d-flex flex-column gap-2">
                            <a href="{{ route('galleries.edit', $gallery) }}" class="btn btn-primary w-100">
                                <i class="bi bi-pencil me-1"></i> {{ __('Edit') }}
                            </a>
                            <a href="{{ route('galleries.index') }}" class="btn btn-secondary w-100">
                                <i class="bi bi-arrow-left me-1"></i> {{ __('Back') }}
                            </a>
                            <form action="{{ route('galleries.destroy', $gallery) }}" method="POST"
                                onsubmit="return confirm('{{ __('Delete this gallery?') }}')">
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