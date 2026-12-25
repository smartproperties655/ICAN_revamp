@extends('layouts.app')
@section('title', __('Partner Detail'))

@section('content')
<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-8 order-md-1 order-last">
                <h3>{{ $partner->title }}</h3>
                <p class="text-subtitle text-muted">{{ __('Partner Detail') }}</p>
            </div>
            <x-breadcrumb>
                <li class="breadcrumb-item"><a href="/">{{ __('Dashboard') }}</a></li>
                <li class="breadcrumb-item"><a href="{{ route('partners.index') }}">{{ __('Partners') }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ __('Detail') }}</li>
            </x-breadcrumb>
        </div>
    </div>

    <section class="section">
        <div class="row">

            <div class="col-md-8">

                {{-- Basic Info --}}
                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="bi bi-building me-2"></i>{{ __('Partner Information') }}</h5>
                        <span class="badge bg-{{ $partner->status ? 'success' : 'secondary' }}">
                            {{ $partner->status ? 'Active' : 'Inactive' }}
                        </span>
                    </div>
                    <div class="card-body">
                        <table class="table table-borderless mb-0">
                            <tr>
                                <td class="fw-bold text-muted" style="width:180px">{{ __('Title') }}</td>
                                <td>{{ $partner->title }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold text-muted">{{ __('Category') }}</td>
                                <td>{{ $partner->category === 'logo_only' ? 'Logo Only' : 'Logo with Description' }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold text-muted">{{ __('Sort Order') }}</td>
                                <td>{{ $partner->sort_order }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold text-muted">{{ __('Created At') }}</td>
                                <td>{{ $partner->created_at->format('Y-m-d H:i:s') }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold text-muted">{{ __('Updated At') }}</td>
                                <td>{{ $partner->updated_at->format('Y-m-d H:i:s') }}</td>
                            </tr>
                        </table>
                    </div>
                </div>

                {{-- Description --}}
                @if($partner->category === 'logo_with_description' && $partner->description)
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-file-richtext me-2"></i>{{ __('Description') }}</h5>
                    </div>
                    <div class="card-body partner-content">
                        {!! $partner->description !!}
                    </div>
                </div>
                @endif

            </div>

            <div class="col-md-4">

                {{-- Logo --}}
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-image me-2"></i>{{ __('Logo') }}</h5>
                    </div>
                    <div class="card-body text-center p-4">
                        @if($partner->logo)
                            <img src="{{ $partner->logo_url }}" alt="{{ $partner->title }}"
                                class="img-fluid" style="max-height:120px;object-fit:contain;">
                        @else
                            <div class="text-muted">
                                <i class="bi bi-image fs-1 d-block mb-2"></i>
                                {{ __('No logo uploaded') }}
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Actions --}}
                <div class="card">
                    <div class="card-body d-flex flex-column gap-2">
                        <a href="{{ route('partners.edit', $partner) }}" class="btn btn-primary w-100">
                            <i class="bi bi-pencil me-1"></i> {{ __('Edit Partner') }}
                        </a>
                        <a href="{{ route('partners.index') }}" class="btn btn-secondary w-100">
                            <i class="bi bi-arrow-left me-1"></i> {{ __('Back to List') }}
                        </a>
                        <form action="{{ route('partners.destroy', $partner) }}" method="POST"
                            onsubmit="return confirm('{{ __('Delete this partner?') }}')">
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

<style>
.partner-content img { max-width:100%; height:auto; }
.partner-content p   { line-height:1.7; }
</style>
@endsection