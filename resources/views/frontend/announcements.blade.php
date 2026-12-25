@extends('frontend.layout.casht_master')
@section('title', 'Announcements')

@section('content')
<main class="main">

    {{-- Page Title --}}
    <div class="page-title light-background">
        <div class="container d-lg-flex justify-content-between align-items-center">
            <h1 class="mb-2 mb-lg-0">Announcements</h1>
            <nav class="breadcrumbs">
                <ol>
                    <li><a href="{{ url('/') }}">Home</a></li>
                    <li class="current">Announcements</li>
                </ol>
            </nav>
        </div>
    </div>

    <section class="section ann-archive-section">
        <div class="container" data-aos="fade-up">

            {{-- Filter Bar --}}
            <form method="GET" action="{{ route('announcements.frontend.index') }}" class="ann-filter-bar mb-5">
                <div class="row g-3 align-items-end">

                    <div class="col-lg-4 col-md-6">
                        <label class="filter-label">Search</label>
                        <div class="filter-search-wrap">
                            <i class="bi bi-search"></i>
                            <input type="text" name="search" class="filter-input"
                                value="{{ request('search') }}" placeholder="Search announcements...">
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <label class="filter-label">Category</label>
                        <select name="category" class="filter-select" onchange="this.form.submit()">
                            <option value="">All Categories</option>
                            @foreach($categories as $cat)
                            <option value="{{ $cat->id }}"
                                {{ request('category') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->title }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <label class="filter-label">Year</label>
                        <select name="year" class="filter-select" onchange="this.form.submit()">
                            <option value="">All Years</option>
                            @foreach($years as $year)
                            <option value="{{ $year }}"
                                {{ request('year') == $year ? 'selected' : '' }}>
                                {{ $year }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-lg-2 col-md-6">
                        <div class="d-flex gap-2">
                            <button type="submit" class="filter-btn-search flex-fill">
                                <i class="bi bi-search me-1"></i> Search
                            </button>
                            @if(request()->hasAny(['search','category','year']))
                            <a href="{{ route('announcements.frontend.index') }}" class="filter-btn-clear">
                                <i class="bi bi-x-lg"></i>
                            </a>
                            @endif
                        </div>
                    </div>

                </div>
            </form>

            {{-- Results count --}}
            @if($announcements->total() > 0)
            <p class="text-muted small mb-4">
                Showing <strong>{{ $announcements->firstItem() }}–{{ $announcements->lastItem() }}</strong>
                of <strong>{{ $announcements->total() }}</strong> announcement(s)
            </p>
            @endif

            {{-- Announcements List --}}
            <div class="ann-archive-list">
                @forelse($announcements as $ann)
                <div class="ann-archive-item" data-aos="fade-up">

                    {{-- Date badge --}}
                    <div class="ann-archive-date">
                        <span class="ann-archive-date__day">
                            {{ $ann->announcement_date ? $ann->announcement_date->format('d') : $ann->created_at->format('d') }}
                        </span>
                        <span class="ann-archive-date__month">
                            {{ $ann->announcement_date ? $ann->announcement_date->format('M') : $ann->created_at->format('M') }}
                        </span>
                        <span class="ann-archive-date__year">
                            {{ $ann->announcement_date ? $ann->announcement_date->format('Y') : $ann->created_at->format('Y') }}
                        </span>
                    </div>

                    {{-- Content --}}
                    <div class="ann-archive-content">
                        <div class="d-flex align-items-center gap-2 mb-2 flex-wrap">
                            @if($ann->announcement_category)
                            <span class="ann-cat-badge">{{ $ann->announcement_category->title }}</span>
                            @endif
                        </div>
                        <h5 class="ann-archive-title">{{ $ann->title }}</h5>
                        <p class="ann-archive-desc">{{ Str::limit($ann->description, 180) }}</p>

                        @if($ann->cta_text && $ann->cta_link)
                        <a href="{{ $ann->cta_link }}" target="_blank" class="ann-cta-btn">
                            @if($ann->cta_type === 'file')
                                <i class="bi bi-download me-1"></i>
                            @else
                                <i class="bi bi-box-arrow-up-right me-1"></i>
                            @endif
                            {{ $ann->cta_text }}
                        </a>
                        @endif
                    </div>

                </div>
                @empty
                <div class="text-center py-5">
                    <i class="bi bi-megaphone fs-1 text-muted d-block mb-3"></i>
                    <h5 class="text-muted">No announcements found.</h5>
                    @if(request()->hasAny(['search','category','year']))
                    <a href="{{ route('announcements.frontend.index') }}" class="btn btn-outline-primary mt-2">
                        Clear Filters
                    </a>
                    @endif
                </div>
                @endforelse
            </div>

            {{-- Pagination --}}
            @if($announcements->hasPages())
            <div class="d-flex justify-content-center mt-5">
                {{ $announcements->withQueryString()->links('pagination::bootstrap-5') }}
            </div>
            @endif

        </div>
    </section>

</main>

<style>
/* ── Filter Bar ─────────────────────────────────────────────────── */
.ann-filter-bar { background:#fff; border:1px solid #e8edf5; border-radius:14px; padding:24px 28px; box-shadow:0 2px 16px rgba(0,0,0,.06); }
.filter-label { display:block; font-size:12px; font-weight:700; text-transform:uppercase; letter-spacing:.8px; color:#718096; margin-bottom:6px; }
.filter-search-wrap { position:relative; }
.filter-search-wrap i { position:absolute; left:12px; top:50%; transform:translateY(-50%); color:#a0aec0; }
.filter-input { width:100%; padding:10px 14px 10px 36px; border:1.5px solid #e2e8f0; border-radius:8px; color:#2d3748; outline:none; background:#fff; transition:border-color .2s; }
.filter-input:focus { border-color:#1a6fc4; box-shadow:0 0 0 3px rgba(26,111,196,.08); }
.filter-select { width:100%; padding:10px 14px; border:1.5px solid #e2e8f0; border-radius:8px; color:#2d3748; outline:none; background:#fff; transition:border-color .2s; cursor:pointer; }
.filter-select:focus { border-color:#1a6fc4; box-shadow:0 0 0 3px rgba(26,111,196,.08); }
.filter-btn-search { background:#1a6fc4; color:#fff; border:none; padding:10px 16px; border-radius:8px; font-weight:700; cursor:pointer; transition:background .2s; white-space:nowrap; }
.filter-btn-search:hover { background:#0d47a1; }
.filter-btn-clear { background:#f7fafc; color:#718096; border:1.5px solid #e2e8f0; padding:10px 14px; border-radius:8px; text-decoration:none; display:flex; align-items:center; justify-content:center; }
.filter-btn-clear:hover { background:#fff5f5; color:#e53e3e; border-color:#feb2b2; }

/* ── Archive List ───────────────────────────────────────────────── */
.ann-archive-list { display:flex; flex-direction:column; gap:0; }

.ann-archive-item {
    display: flex;
    gap: 24px;
    align-items: flex-start;
    padding: 28px 0;
    border-bottom: 1px solid #e8edf5;
}
.ann-archive-item:last-child { border-bottom: none; }

/* Date Badge */
.ann-archive-date {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    min-width: 64px;
    height: 72px;
    background: #e8f1fb;
    border-radius: 10px;
    flex-shrink: 0;
}
.ann-archive-date__day { font-size: 24px; font-weight: 800; color: #1a6fc4; line-height: 1; }
.ann-archive-date__month { font-size: 12px; font-weight: 700; color: #4a90d9; text-transform: uppercase; line-height: 1.4; }
.ann-archive-date__year { font-size: 11px; color: #718096; line-height: 1.4; }

/* Content */
.ann-archive-content { flex: 1; }
.ann-cat-badge {
    display: inline-block;
    background: #e8f1fb;
    color: #1a6fc4;
    padding: 3px 10px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}
.ann-archive-title { font-size: 17px; font-weight: 700; color: #1a2035; margin: 0 0 8px; line-height: 1.4; }
.ann-archive-desc { font-size: 14px; color: #718096; line-height: 1.7; margin: 0 0 12px; }
.ann-cta-btn {
    display: inline-flex;
    align-items: center;
    background: #1a6fc4;
    color: #fff;
    padding: 7px 16px;
    border-radius: 6px;
    font-size: 13px;
    font-weight: 700;
    text-decoration: none;
    transition: background .2s;
}
.ann-cta-btn:hover { background: #0d47a1; color: #fff; }

/* Pagination */
.pagination { display:flex; align-items:center; justify-content:center; gap:4px; flex-wrap:wrap; list-style:none; padding:0; margin:0; }
.pagination .page-item .page-link { display:flex; align-items:center; justify-content:center; min-width:38px; height:38px; padding:0 10px; border-radius:8px; border:1.5px solid #e2e8f0; background:#fff; color:#2d3748; font-size:14px; font-weight:600; text-decoration:none; transition:all .2s; }
.pagination .page-item .page-link:hover { background:#e8f1fb; border-color:#1a6fc4; color:#1a6fc4; }
.pagination .page-item.active .page-link { background:#1a6fc4; border-color:#1a6fc4; color:#fff; }
.pagination .page-item.disabled .page-link { opacity:.4; cursor:not-allowed; pointer-events:none; }
.pagination svg { width:14px; height:14px; }

@media (max-width: 575px) {
    .ann-archive-item { flex-direction: column; gap: 16px; }
    .ann-archive-date { flex-direction: row; width: 100%; height: auto; padding: 10px 16px; gap: 8px; }
    .ann-archive-date__day { font-size: 18px; }
}
</style>

@endsection