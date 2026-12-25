<header>
  <!-- Top Bar (Desktop Only) -->
  <div class="top-bar bg-light border-bottom d-none d-md-flex">
    <div class="container d-flex justify-content-between align-items-center py-1">
      <div class="d-flex gap-3 align-items-center small">
        <a href="#">Downloads</a>
        <span class="vr"></span>
        <a href="#">Careers</a>
        <span class="vr"></span>
        <a href="#">Community</a>
        <span class="vr"></span>
        <div class="dropdown">
          <a class="dropdown-toggle" href="#" data-bs-toggle="dropdown">Explore CASHT</a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="#">Institute of Health & Technology</a></li>
            <li><a class="dropdown-item" href="#">School of Medical Technologies</a></li>
            <li><a class="dropdown-item" href="#">School of Languages</a></li>
            <li><a class="dropdown-item" href="#">School of Skills</a></li>
            <li><a class="dropdown-item" href="#">Institute of Research & Innovation</a></li>
            <li><a class="dropdown-item" href="#">International Career Exchange</a></li>
          </ul>
        </div>
      </div>
      <div class="d-flex gap-3 align-items-center small">
        <a href="#">Contact</a>
        <span class="vr"></span>
        <a href="#">Login</a>
        <span class="vr"></span>
        <a href="#" class="btn-blue">Apply Now</a>
      </div>
    </div>
  </div>

  <!-- Main Navbar -->
  <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom position-relative">
    <div class="container d-flex align-items-center">

      <!-- Logo (left) -->
      <a class="navbar-brand" href="{{ url('/') }}">
        <img src="{{ asset('assets/img/casht/casht_logo.webp') }}?v={{ filemtime(public_path('assets/img/casht/casht_logo.webp')) }}" alt="CASHT Logo" height="50">
      </a>

      <!-- Apply Now Button (center on mobile) -->
      <div class="d-lg-none mx-auto">
        <a href="#" class="mob-btn-blue btn-sm">Apply Now</a>
      </div>

      <!-- Hamburger Toggle -->
      <button class="navbar-toggler ms-auto" type="button" data-bs-toggle="collapse" data-bs-target="#cashtNavbar"
        aria-controls="cashtNavbar" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <!-- Collapsible Menu -->
      <div class="collapse navbar-collapse casht_mobile_menu" id="cashtNavbar">
        <!-- Close Button -->
        <div class="d-flex d-lg-none justify-content-end mb-3">
          <button class="btn btn-light" type="button" data-bs-toggle="collapse" data-bs-target="#cashtNavbar"
            aria-label="Close">
            &times;
          </button>
        </div>

        <ul class="navbar-nav flex-column flex-lg-row ms-lg-auto mb-0  ">
          <!-- Main Nav Items -->
          <li class="nav-item"><a class="nav-link active" href="{{ url('/') }}">Home</a></li>

          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="programsDropdown" role="button" data-bs-toggle="dropdown"
              aria-expanded="false">Programs</a>
            <ul class="dropdown-menu" aria-labelledby="programsDropdown">
              <li><a class="dropdown-item" href="#">Language Programs</a></li>
              <li><a class="dropdown-item" href="#">German Language Program</a></li>
              <li><a class="dropdown-item" href="#">English Language Program</a></li>
              <li><a class="dropdown-item" href="#">Japanese Language Program</a></li>
              <li><a class="dropdown-item" href="#">Korean Language Program</a></li>
              <li><a class="dropdown-item" href="#">Finnish Language Program</a></li>
              <li><a class="dropdown-item" href="#">Test Preparation</a></li>
              <li><a class="dropdown-item" href="#">IELTS Preparation</a></li>
              <li><a class="dropdown-item" href="#">OET Preparation</a></li>
              <li><a class="dropdown-item" href="#">German Certification Preparation</a></li>
              <li><a class="dropdown-item" href="#">Japanese Certification Preparation</a></li>
              <li><a class="dropdown-item" href="#">Korean Certification Preparation</a></li>
            </ul>
          </li>

          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="admissionsDropdown" role="button" data-bs-toggle="dropdown"
              aria-expanded="false">Admissions</a>
            <ul class="dropdown-menu" aria-labelledby="admissionsDropdown">
              <li><a class="dropdown-item" href="#">Overview</a></li>
              <li><a class="dropdown-item" href="#">Eligibility</a></li>
              <li><a class="dropdown-item" href="#">Admission Process</a></li>
              <li><a class="dropdown-item" href="#">Fees</a></li>
              <li><a class="dropdown-item" href="#">Intake / Batches</a></li>
              <li><a class="dropdown-item" href="#">Policies</a></li>
            </ul>
          </li>

          <li class="nav-item"><a class="nav-link" href="{{ url('/instructors') }}">Instructors</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ url('/events') }}">Events</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ url('/contact') }}">Contact</a></li>

          <li class="nav-item dropdown d-lg-none">
            <a class="nav-link dropdown-toggle" href="#" id="exploreDropdown" role="button" data-bs-toggle="dropdown"
              aria-expanded="false">Explore CASHT</a>
            <ul class="dropdown-menu" aria-labelledby="exploreDropdown">
              <li><a class="dropdown-item" href="#">Institute of Health & Technology</a></li>
              <li><a class="dropdown-item" href="#">School of Medical Technologies</a></li>
              <li><a class="dropdown-item" href="#">School of Languages</a></li>
              <li><a class="dropdown-item" href="#">School of Skills</a></li>
              <li><a class="dropdown-item" href="#">Institute of Research & Innovation</a></li>
              <li><a class="dropdown-item" href="#">International Career Exchange</a></li>
            </ul>
          </li>

          <li class="nav-item d-lg-none"><a class="nav-link" href="#">Downloads</a></li>
          <li class="nav-item d-lg-none"><a class="nav-link" href="#">Careers</a></li>
          <li class="nav-item d-lg-none"><a class="nav-link" href="#">Community</a></li>
          <li class="nav-item d-lg-none"><a class="nav-link" href="#">Login</a></li>
        </ul>
      </div>
    </div>
  </nav>
</header>