@extends('frontend.layout.casht_master')
@section('title', 'Our Partners & Clients')

@section('content')
    <main class="main">

        {{-- Page Title --}}
        <div class="page-title light-background">
            <div class="container d-lg-flex justify-content-between align-items-center">
                <h1 class="mb-2 mb-lg-0">Partners & Clients</h1>
                <nav class="breadcrumbs">
                    <ol>
                        <li><a href="{{ url('/') }}">Home</a></li>
                        <li class="current">Partners & Clients</li>
                    </ol>
                </nav>
            </div>
        </div>

        {{-- ── Section 1: Partners (logo + description) ─────────────── --}}
        @if($partners->isNotEmpty())
            <section class="section">
                <div class="container" data-aos="fade-up">

                    <div class="container section-title" data-aos="fade-up">
                        <h2>Our Partners</h2>
                        <p>Strategic collaborations that strengthen our programs and expand opportunities for our students.</p>
                    </div>

                    <div class="row g-4">
                        @foreach($partners as $i => $partner)
                            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="{{ ($i % 3 + 1) * 100 }}">
                                <div class="partner-card h-100">

                                    {{-- Logo --}}
                                    <div class="partner-card__logo">
                                        <img src="{{ $partner->logo_url }}" alt="{{ $partner->title }}" class="img-fluid">
                                    </div>

                                    {{-- Body --}}
                                    <div class="partner-card__body">
                                        <h5 class="partner-card__title">{{ $partner->title }}</h5>

                                        @if($partner->description)
                                            <!-- <div class="partner-card__desc">
                                                                {{ Str::limit(strip_tags($partner->description), 120) }}
                                                            </div> -->
                                        @endif

                                        <a href="{{ route('partners.frontend.show', $partner->id) }}" class="partner-card__link">
                                            View Details <i class="bi bi-arrow-right ms-1"></i>
                                        </a>
                                    </div>

                                </div>
                            </div>
                        @endforeach
                    </div>

                </div>
            </section>
        @endif

        {{-- ── Section 2: Clients (logo only) ───────────────────────── --}}
        @if($clients->isNotEmpty())
            <section class="section light-background">
                <div class="container" data-aos="fade-up">

                    <div class="container section-title" data-aos="fade-up">
                        <h2>Our Clients</h2>
                        <p>Trusted by leading organizations across healthcare, education, and industry.</p>
                    </div>

                    <div class="row g-4 justify-content-center align-items-center">
                        @foreach($clients as $i => $client)
                            <div class="col-lg-2 col-md-3 col-4" data-aos="fade-up" data-aos-delay="{{ ($i % 6 + 1) * 60 }}">
                                <div class="client-logo-card">
                                    <img src="{{ $client->logo_url }}" alt="{{ $client->title }}" class="img-fluid"
                                        title="{{ $client->title }}">
                                </div>
                            </div>
                        @endforeach
                    </div>

                </div>
            </section>
        @endif

    </main>

    <style>
        /* ── Partner Cards ─────────────────────────────────────────────── */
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
            padding: 28px 32px 16px;
            background: #f8faff;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 140px;
            border-bottom: 1px solid #f0f0f0;
        }

        .partner-card__logo img {
            max-height: 77%;
            max-width: 100%;
            object-fit: contain;
        }

        .partner-card__body {
            padding: 20px 24px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .partner-card__title {
            font-size: 17px;
            font-weight: 700;
            color: #1a2035;
            margin-bottom: 10px;
        }

        .partner-card__desc {
            font-size: 13px;
            color: #718096;
            line-height: 1.6;
            flex: 1;
            margin-bottom: 16px;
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

        /* ── Client Logo Cards ─────────────────────────────────────────── */
        .client-logo-card {
            background: #fff;
            border: 1px solid #e8edf5;
            border-radius: 10px;
            padding: 20px 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100px;
            transition: box-shadow .2s, transform .2s;
        }

        .client-logo-card:hover {
            box-shadow: 0 6px 20px rgba(0, 0, 0, .08);
            transform: translateY(-2px);
        }

        .client-logo-card img {
            /* max-height: 60px; */
            max-width: 100%;
            object-fit: contain;
            filter: grayscale(30%);
            transition: filter .2s;
        }

        .client-logo-card:hover img {
            filter: grayscale(0%);
        }
    </style>

@endsection