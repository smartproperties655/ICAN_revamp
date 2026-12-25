<!-- Top Bar -->
<div class="top-bar sticky-top bg-light border-bottom" id="topBar">
    <div class="container d-flex justify-content-between align-items-center py-1">
        <div class="d-none d-xl-flex gap-3 align-items-center small">
            <a href="{{ url('/page/downloads') }}" class="link_topbar">Downloads</a>
            <span class="vr"></span>
            <a href="{{ url('/page/careers') }}" class="link_topbar">Careers</a>
            <span class="vr"></span>
            <a href="{{ url('/page/community') }}" class="link_topbar">Community</a>
            <span class="vr"></span>
            <div class="dropdown">
                <a class="link_topbar dropdown-toggle" href="#" data-bs-toggle="dropdown">Explore CASHT</a>
                <ul class="dropdown-menu dropdown-menu-start">
                    <li><a class="dropdown-item"
                            href="{{ url('https://ciht.casht.edu.pk/') }}">Institute
                            of Health &amp; Technology</a></li>
                    <li><a class="dropdown-item"
                            href="{{ url('https://csmt.casht.edu.pk/') }}">School of
                            Medical Technologies</a></li>
                    <li><a class="dropdown-item" href="{{ url('https://csl.casht.edu.pk/') }}">School of Languages</a>
                    </li>
                    <li><a class="dropdown-item"
                            href="{{ url('https://css.casht.edu.pk/') }}">School of Skills</a>
                    </li>
                    <li><a class="dropdown-item"
                            href="{{ url('#') }}">Institute
                            of Research
                            &amp; Innovation</a></li>
                    <li><a class="dropdown-item"
                            href="{{ url('#') }}">International
                            Career Exchange</a></li>
                </ul>
            </div>
        </div>
        <div class="d-flex gap-3 align-items-center small ms-auto ms-xl-0">
            <a href="{{ url('/contact') }}" class="link_topbar d-none d-xl-inline">Contact</a>

        </div>
    </div>
</div>

<!-- Header -->
<header id="header" class="header d-flex align-items-center sticky-top">
    <div class="container-fluid container-xl position-relative d-flex align-items-center">

        <a href="{{ url('/') }}" class="logo d-flex align-items-center me-auto">
            <img src="{{ asset('assets/img/casht/casht_logo.webp') }}?v={{ filemtime(public_path('assets/img/casht/casht_logo.webp')) }}" alt="CASHT">
        </a>

        <nav id="navmenu" class="navmenu">
            <ul>

                <li><a href="{{ url('/page/about') }}">About</a></li>
                <!-- About -->


                <!-- Schools & Institutes -->
                <li class="dropdown">
                    <a href="#"><span>Schools &amp; Institutes</span> <i
                            class="bi bi-chevron-down toggle-dropdown"></i></a>
                    <ul>
                        <li><a href="{{ url('https://ciht.casht.edu.pk/') }}">Institute of Health &amp;
                                Technology</a></li>
                        <li><a href="{{ url('https://csmt.casht.edu.pk/') }}">School of Medical
                                Technologies</a></li>
                        <li><a href="{{ url('https://csl.casht.edu.pk/') }}">School of Languages</a></li>
                        <li><a href="{{ url('https://css.casht.edu.pk/') }}">School of Skills</a></li>
                        <li><a href="#">Institute of Research &amp;
                                Innovation</a></li>
                        <li><a href="#">International Career Exchange</a>
                        </li>
                    </ul>
                </li>

                <!-- Programs -->
                <li class="dropdown">
                    <a href="#"><span>Programs</span> <i class="bi bi-chevron-down toggle-dropdown"></i></a>
                    <ul>
                        <li class="dropdown">
                            <a href="#"><span>Academic Programs</span> <i
                                    class="bi bi-chevron-down toggle-dropdown"></i></a>
                            <ul>
                                <li><a href="{{ url('/page/degree-diploma') }}">Degree &amp; Diploma</a>
                                </li>
                                <li><a href="{{ url('/page/professional-hssc') }}">Professional HSSC</a>
                                </li>
                            </ul>
                        </li>
                        <li><a href="{{ url('https://csl.casht.edu.pk/programs') }}">Language Programs</a></li>
                        <li><a href="{{ url('/page/skills-certifications') }}">Skills &amp; Certifications</a>
                        </li>
                        <li><a href="{{ url('/page/research-programs') }}">Research Programs</a></li>
                    </ul>
                </li>

                <!-- Global Pathways -->
                <li class="dropdown">
                    <a href="#"><span>Global Pathways</span> <i class="bi bi-chevron-down toggle-dropdown"></i></a>
                    <ul>
                        <li><a href="{{ url('/page/pathway-to-japan') }}">Japan</a></li>
                        <li><a href="{{ url('/page/pathway-to-germany') }}">Germany</a></li>
                        <li><a href="{{ url('/page/pathway-to-finland') }}">Finland</a></li>
                        <li><a href="{{ url('/page/pathway-to-korea') }}">Korea</a></li>
                    </ul>
                </li>

                <li><a href="{{ url('page/admissions') }}">Admissions</a></li>



                <!-- Partnerships -->
                <li><a href="{{ url('page/partnerships') }}">Partnerships</a></li>

                <!-- Mobile-only extras -->
                <!-- <li class="d-xl-none"><a href="#">Downloads</a></li>
                <li class="d-xl-none"><a href="#">Careers</a></li>
                <li class="d-xl-none"><a href="#">Community</a></li>
                <li class="d-xl-none dropdown">
                    <a href="#"><span>Explore CASHT</span> <i class="bi bi-chevron-down toggle-dropdown"></i></a>
                    <ul>
                        <li><a href="#">Institute of Health &amp; Technology</a></li>
                        <li><a href="#">School of Medical Technologies</a></li>
                        <li><a href="#">School of Languages</a></li>
                        <li><a href="#">School of Skills</a></li>
                        <li><a href="#">Institute of Research &amp; Innovation</a></li>
                        <li><a href="#">International Career Exchange</a></li>
                    </ul>
                </li>
                <li class="d-xl-none"><a href="#">Login</a></li> -->
                <li class="d-xl-none">
                    <a href="https://www.admissions.casht.edu.pk" class="btn-getstarted"
                        style="display:inline-block; margin: 8px 0 4px 10px;">Apply
                        Now</a>
                </li>

            </ul>
            <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
        </nav>

        <a class="btn-getstarted d-none d-xl-inline" href="https://www.admissions.casht.edu.pk">Apply Now</a>

    </div>
</header>