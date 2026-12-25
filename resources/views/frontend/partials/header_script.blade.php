<head>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>@yield('title')</title>
    @php
        $metaDescription = trim($__env->yieldContent('description')) ?: trim($__env->yieldContent('meta_description'))
            ?: 'CASHT is an industry-integrated education system connecting professional education with real skills, workplace competence, and global career opportunities.';
        $metaKeywords = trim($__env->yieldContent('keywords'))
            ?: 'CASHT, Center of Advanced Studies in Health & Technology, health technology education, medical technology programs, degree and diploma programs, professional HSSC, skills training, language courses, global career pathways, study abroad';
        $metaTitle = trim($__env->yieldContent('og:title')) ?: 'CASHT | Center of Advanced Studies in Health & Technology';
        $metaOgDescription = trim($__env->yieldContent('og:description')) ?: $metaDescription;
    @endphp
    <meta name="description" content="{{ $metaDescription }}">
    <meta name="keywords" content="{{ $metaKeywords }}">
    <meta property="og:title" content="{{ $metaTitle }}">
    <meta property="og:description" content="{{ $metaOgDescription }}">
    <meta property="og:site_name" content="CASHT">
    <meta property="og:image" content="@yield('og:image', asset('assets/img/casht/casht_logo.webp'))">
    <meta property="og:url" content="@yield('og:url', url()->current())">
    <meta property="og:type" content="@yield('og:type', 'website')">

    <!-- Favicons -->


    <link rel="icon" type="image/png" href="{{ asset('assets/img/favicon-96x96.png') }}" sizes="96x96" />
    <link rel="icon" type="image/svg+xml" href="{{ asset('assets/img/favicon.svg') }}" />
    <link rel="shortcut icon" href="{{ asset('assets/img/favicon.ico') }}" />
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/img/apple-touch-icon.png') }}" />
    <link rel="manifest" href="{{ asset('assets/img/site.webmanifest') }}" />


    <!-- Fonts -->
    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet" />

    <!-- Vendor CSS Files -->
    <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/aos/aos.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/swiper/swiper-bundle.min.css') }}" rel="stylesheet">

    <!-- Main CSS File -->
    <!-- <link href="{{ asset('assets/css/main.css') }}" rel="stylesheet"> -->

    <link href="{{ asset('assets/css/main.css') }}?v={{ filemtime(public_path('assets/css/main.css')) }}" rel="stylesheet">





</head>