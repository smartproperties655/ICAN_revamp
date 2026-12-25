<!-- Top Bar -->
<div class="top-bar sticky-top bg-light border-bottom" id="topBar">
    <div class="container d-flex justify-content-end align-items-center py-1">
        <a href="https://casht.edu.pk" target="_blank" class="link_topbar small fw-semibold">Main Website</a>
    </div>
</div>
<!-- Header -->
<header id="header" class="header sticky-top"> <!-- adjust 36px to match top bar height -->
    <div class="container d-flex align-items-center">
        <a href="{{ url('/') }}" class="logo d-flex align-items-center me-auto">
            <img src="{{ asset('assets/img/csl-logo.webp') }}" alt="">
        </a>
        <nav id="navmenu" class="navmenu">
    <ul>
        <!-- Home -->
        <li><a href="{{ url('/') }}" class="active">Home</a></li>

        <!-- Programs Dropdown -->
        <li class="dropdown">
            <a href="#"><span>Programs</span> <i class="bi bi-chevron-down"></i></a>
            <ul>
                <li><a href="#">Language Programs</a></li>
                <li><a href="#">German Language Program</a></li>
                <li><a href="#">English Language Program</a></li>
                <li><a href="#">Japanese Language Program</a></li>
                <li><a href="#">Korean Language Program</a></li>
                <li><a href="#">Finnish Language Program</a></li>
                <li><a href="#">Test Preparation</a></li>
                <li><a href="#">IELTS Preparation</a></li>
                <li><a href="#">OET Preparation</a></li>
                <li><a href="#">German Certification Preparation</a></li>
                <li><a href="#">Japanese Certification Preparation</a></li>
                <li><a href="#">Korean Certification Preparation</a></li>
            </ul>
        </li>

        <!-- Admissions Dropdown -->
        <li class="dropdown">
            <a href="#"><span>Admissions</span> <i class="bi bi-chevron-down"></i></a>
            <ul>
                <li><a href="#">Overview</a></li>
                <li><a href="#">Eligibility</a></li>
                <li><a href="#">Admission Process</a></li>
                <li><a href="#">Fees</a></li>
                <li><a href="#">Intake / Batches</a></li>
                <li><a href="#">Policies</a></li>
            </ul>
        </li>

        <!-- Other Main Links -->
        <li><a href="{{ url('/instructors') }}">Instructors</a></li>
        <li><a href="{{ url('/events') }}">Events</a></li>
        <li><a href="{{ url('/contact') }}">Contact</a></li>
    </ul>

    <!-- Mobile Toggle -->
    <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
</nav>
        {{-- <a class="btn-getstarted csl_mob_hidden" href="#">Enroll Now</a> --}}
    </div>
</header>
