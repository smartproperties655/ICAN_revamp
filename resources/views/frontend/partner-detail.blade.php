@extends('frontend.layout.casht_master')
@section('title', $partner->title . ' — Partner')

@section('content')
    <main class="main">

        {{-- Page Title --}}
        <div class="page-title light-background">
            <div class="container d-lg-flex justify-content-between align-items-center">
                <h1 class="mb-2 mb-lg-0">{{ $partner->title }}</h1>
                <nav class="breadcrumbs">
                    <ol>
                        <li><a href="{{ url('/') }}">Home</a></li>
                        <li><a href="{{ route('partners.frontend.index') }}">Partners</a></li>
                        <li class="current">{{ Str::limit($partner->title, 40) }}</li>
                    </ol>
                </nav>
            </div>
        </div>

        {{-- Partner Detail --}}
        <section class="section">
            <div class="container" data-aos="fade-up">
                <div class="row justify-content-center">
                    <div class="col-lg-8">

                        {{-- Logo --}}
                        <div class="partner-detail-logo" data-aos="zoom-in">
                            <img src="{{ $partner->logo_url }}" alt="{{ $partner->title }}" class="img-fluid">
                        </div>

                        {{-- Title --}}
                        <h2 class="partner-detail-title" data-aos="fade-up">{{ $partner->title }}</h2>

                        {{-- Description --}}
                        @if($partner->description)
                            <div class="blog-content partner-detail-content" data-aos="fade-up" data-aos-delay="100">
                                {!! $partner->description !!}
                            </div>
                        @endif

                        {{-- Share + Back --}}
                        <div class="d-flex align-items-center justify-content-between mt-5 pt-4 border-top flex-wrap gap-3">
                            <a href="{{ route('partners.frontend.index') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left me-1"></i> Back to Partners
                            </a>

                            <!-- <div class="share-btns">
                                <a id="fb-share" href="#" class="share-button facebook-btn" target="_blank">
                                    <i class="bi bi-facebook"></i> Share
                                </a>
                                <a id="li-share" href="#" class="share-button linkedin-btn" target="_blank">
                                    <i class="bi bi-linkedin"></i> Share
                                </a>
                            </div> -->
                        </div>

                    </div>
                </div>

                {{-- Related Partners --}}
                @if($relatedPartners->isNotEmpty())
                    <div class="mt-5 pt-4 border-top" data-aos="fade-up">
                        <h4 class="mb-4">Other Partners</h4>
                        <div class="row g-4">
                            @foreach($relatedPartners as $i => $rel)
                                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="{{ ($i + 1) * 100 }}">
                                    <div class="partner-card h-100">
                                        <div class="partner-card__logo">
                                            <img src="{{ $rel->logo_url }}" alt="{{ $rel->title }}" class="img-fluid">
                                        </div>
                                        <div class="partner-card__body">
                                            <h5 class="partner-card__title">{{ $rel->title }}</h5>
                                            @if($rel->description)
                                                <div class="partner-card__desc">
                                                    {{ Str::limit(strip_tags($rel->description), 100) }}
                                                </div>
                                            @endif
                                            <a href="{{ route('partners.frontend.show', $rel->id) }}" class="partner-card__link">
                                                View Details <i class="bi bi-arrow-right ms-1"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

            </div>
        </section>

    </main>

    <style>
        /* ── Partner Detail ────────────────────────────────────────────── */
        .partner-detail-logo {
            background: #f8faff;
            border: 1px solid #e8edf5;
            border-radius: 14px;
            padding: 40px;
            text-align: center;
            margin-bottom: 32px;
        }

        .partner-detail-logo img {
            max-height: 120px;
            max-width: 280px;
            object-fit: contain;
        }

        .partner-detail-title {
            font-size: 28px;
            font-weight: 800;
            color: #1a2035;
            margin-bottom: 24px;
        }

        .partner-detail-content {
            line-height: 1.8;
            color: #4a5568;
        }

        .partner-detail-content img {
            max-width: 100%;
            border-radius: 8px;
        }

        .partner-detail-content h2,
        .partner-detail-content h3 {
            margin-top: 1.5rem;
            font-weight: 700;
        }

        /* ── Partner Cards (reused from listing) ───────────────────────── */
        .partner-card {
            background: #fff;
            border: 1px solid #e8edf5;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 2px 16px rgba(0, 0, 0, .06);
            transition: transform .2s, box-shadow .2s;
            display: flex;
            flex-direction: column;
        }

        .partner-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, .1);
        }

        .partner-card__logo {
            padding: 24px 28px 14px;
            background: #f8faff;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 120px;
            border-bottom: 1px solid #f0f0f0;
        }

        .partner-card__logo img {
            max-height: 70px;
            max-width: 100%;
            object-fit: contain;
        }

        .partner-card__body {
            padding: 18px 22px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .partner-card__title {
            font-size: 16px;
            font-weight: 700;
            color: #1a2035;
            margin-bottom: 8px;
        }

        .partner-card__desc {
            font-size: 13px;
            color: #718096;
            line-height: 1.6;
            flex: 1;
            margin-bottom: 14px;
        }

        .partner-card__link {
            font-size: 13px;
            font-weight: 700;
            color: #1a6fc4;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            margin-top: auto;
        }

        .partner-card__link:hover {
            text-decoration: underline;
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var url = encodeURIComponent(window.location.href);
            var title = encodeURIComponent('{{ addslashes($partner->title) }}');
            var fb = document.getElementById('fb-share');
            var li = document.getElementById('li-share');
            if (fb) fb.href = 'https://www.facebook.com/sharer/sharer.php?u=' + url;
            if (li) li.href = 'https://www.linkedin.com/shareArticle?mini=true&url=' + url + '&title=' + title;
        });
    </script>

@endsection