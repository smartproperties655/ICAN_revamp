@extends('layouts.app')

@section('title', __('Detail of Blog'))

@section('content')
    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-8 order-md-1 order-last">
                    <h3>{{ $blog->title }}</h3>
                    <p class="text-subtitle text-muted">{{ __('Blog Detail') }}</p>
                </div>
                <x-breadcrumb>
                    <li class="breadcrumb-item"><a href="/">{{ __('Dashboard') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('blogs.index') }}">{{ __('Blogs') }}</a></li>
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
                            <h5 class="mb-0"><i class="bi bi-info-circle me-2"></i>{{ __('Basic Information') }}</h5>
                            <span class="badge {{ $blog->is_published ? 'bg-success' : 'bg-secondary' }}">
                                {{ $blog->is_published ? __('Published') : __('Draft') }}
                            </span>
                        </div>
                        <div class="card-body">
                            <table class="table table-borderless mb-0">
                                <tr>
                                    <td class="fw-bold text-muted" style="width:200px">{{ __('Title') }}</td>
                                    <td>{{ $blog->title }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-muted">{{ __('Category') }}</td>
                                    <td>{{ $blog->blog_category?->title ?? '—' }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-muted">{{ __('Slug') }}</td>
                                    <td><code>{{ $blog->slug ?? '—' }}</code></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-muted">{{ __('Author') }}</td>
                                    <td>{{ $blog->author ?? '—' }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-muted">{{ __('Read Time') }}</td>
                                    <td>{{ $blog->read_time ?? '—' }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-muted">{{ __('Published At') }}</td>
                                    <td>{{ $blog->published_at ? $blog->published_at->format('Y-m-d H:i') : '—' }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-muted">{{ __('Created At') }}</td>
                                    <td>{{ $blog->created_at->format('Y-m-d H:i:s') }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-muted">{{ __('Updated At') }}</td>
                                    <td>{{ $blog->updated_at->format('Y-m-d H:i:s') }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    {{-- Short Description --}}
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="bi bi-text-paragraph me-2"></i>{{ __('Short Description') }}</h5>
                        </div>
                        <div class="card-body">
                            <p class="mb-0">{{ $blog->short_desp ?? '—' }}</p>
                        </div>
                    </div>

                    {{-- Blog Content --}}
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="bi bi-file-richtext me-2"></i>{{ __('Blog Content') }}</h5>
                        </div>
                        <div class="card-body blog-content">
                            @if($blog->detail)
                                {!! $blog->detail !!}
                            @else
                                <p class="text-muted">{{ __('No content added.') }}</p>
                            @endif
                        </div>
                    </div>

                    {{-- Tags --}}
                    @if(!empty($blog->tags))
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="mb-0"><i class="bi bi-tags me-2"></i>{{ __('Tags') }}</h5>
                            </div>
                            <div class="card-body">
                                <div class="d-flex flex-wrap gap-2">
                                    @foreach($blog->tags as $tag)
                                        <span class="badge bg-primary bg-opacity-10 text-primary fw-normal px-3 py-2">
                                            <i class="bi bi-tag me-1"></i>{{ $tag }}
                                        </span>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif

                    {{-- SEO --}}
                    @if($blog->meta_title || $blog->meta_description || $blog->meta_keywords)
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="mb-0"><i class="bi bi-search me-2"></i>{{ __('SEO') }}</h5>
                            </div>
                            <div class="card-body">
                                <table class="table table-borderless mb-0">
                                    <tr>
                                        <td class="fw-bold text-muted" style="width:200px">{{ __('Meta Title') }}</td>
                                        <td>{{ $blog->meta_title ?? '—' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold text-muted">{{ __('Meta Keywords') }}</td>
                                        <td>{{ $blog->meta_keywords ?? '—' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold text-muted">{{ __('Meta Description') }}</td>
                                        <td>{{ $blog->meta_description ?? '—' }}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    @endif

                </div>{{-- end col-md-8 --}}

                {{-- ── RIGHT COLUMN ─────────────────────────────────── --}}
                <div class="col-md-4">

                    {{-- Feature Image --}}
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="bi bi-image me-2"></i>{{ __('Feature Image') }}</h5>
                        </div>
                        <div class="card-body text-center p-2">
                            @if($blog->feature_image)
                                <img src="{{ $blog->feature_image_url }}" alt="{{ $blog->title }}" class="img-fluid rounded"
                                    style="width:100%; max-height:220px; object-fit:cover;">
                            @else
                                <div class="text-muted py-4">
                                    <i class="bi bi-image fs-1 d-block mb-2"></i>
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
                                    ['label' => __('Category'), 'value' => $blog->blog_category?->title ?? '—', 'icon' => 'bi-folder', 'color' => 'primary'],
                                    ['label' => __('Author'), 'value' => $blog->author ?? '—', 'icon' => 'bi-person', 'color' => 'info'],
                                    ['label' => __('Read Time'), 'value' => $blog->read_time ?? '—', 'icon' => 'bi-clock', 'color' => 'warning'],
                                    ['label' => __('Tags'), 'value' => count($blog->tags ?? []), 'icon' => 'bi-tags', 'color' => 'success'],
                                    ['label' => __('Sort Order'), 'value' => $blog->sort_order, 'icon' => 'bi-sort-numeric-up', 'color' => 'secondary'],
                                    ['label' => __('Status'), 'value' => $blog->is_published ? 'Published' : 'Draft', 'icon' => 'bi-flag', 'color' => $blog->is_published ? 'success' : 'secondary'],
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

                    {{-- Actions --}}
                    <div class="card">
                        <div class="card-body d-flex flex-column gap-2">
                            <a href="{{ route('blogs.edit', $blog) }}" class="btn btn-primary w-100">
                                <i class="bi bi-pencil me-1"></i> {{ __('Edit Blog') }}
                            </a>
                            <a href="{{ route('blogs.index') }}" class="btn btn-secondary w-100">
                                <i class="bi bi-arrow-left me-1"></i> {{ __('Back to List') }}
                            </a>
                            <form action="{{ route('blogs.destroy', $blog) }}" method="POST"
                                onsubmit="return confirm('{{ __('Are you sure you want to delete this blog?') }}')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger w-100">
                                    <i class="bi bi-trash me-1"></i> {{ __('Delete Blog') }}
                                </button>
                            </form>
                        </div>
                    </div>

                </div>{{-- end col-md-4 --}}

            </div>
        </section>
    </div>

    {{-- Blog content styling --}}
    <style>
        .blog-content img {
            max-width: 100%;
            height: auto;
            border-radius: 6px;
        }

        .blog-content p {
            line-height: 1.8;
        }

        .blog-content h1,
        .blog-content h2,
        .blog-content h3 {
            margin-top: 1.5rem;
            margin-bottom: .75rem;
            font-weight: 700;
        }

        .blog-content ul,
        .blog-content ol {
            padding-left: 1.5rem;
        }

        .blog-content blockquote {
            border-left: 4px solid #1a6fc4;
            padding: 8px 16px;
            background: #f8faff;
            border-radius: 0 6px 6px 0;
        }

        .blog-content table {
            width: 100%;
            border-collapse: collapse;
        }

        .blog-content td,
        .blog-content th {
            border: 1px solid #e2e8f0;
            padding: 8px 12px;
        }
    </style>

@endsection