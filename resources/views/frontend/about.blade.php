@extends('layout.master')
@section('title', 'About')

@section('content')
    <main class="main">

      
        <div class="page-title light-background">
            <div class="container d-lg-flex justify-content-between align-items-center">
                <h1 class="mb-2 mb-lg-0">About CASHT School of Languages</h1>
                <nav class="breadcrumbs">
                    <ol>
                        <li><a href="{{url('/')}}">Home</a></li>
                        <li class="current">About Us</li>
                    </ol>
                </nav>
            </div>
        </div>

        <!-- About Section -->
        <section id="about" class="about section">

            <div class="container" data-aos="fade-up" data-aos-delay="100">

                <div class="row align-items-center">
                    <div class="col-lg-6" data-aos="fade-up" data-aos-delay="200">
                        <img src="{{ asset('assets/img/home/about.webp') }}" alt="About Us" class="img-fluid rounded-4">
                    </div>
                    <div class="col-lg-6" data-aos="fade-up" data-aos-delay="300">
                        <div class="about-content">

                            <h2><span class="blue">Empowering Global Talent
                                    Through </span><span class="red"> Education &
                                    Career Pathways</span></h2>
                            <p>ICA Finland (International Career Academy) is a mission-driven
                                education and training platform that helps students, professionals,
                                and skilled workers from developing countries prepare for
                                international success.<br><br>
                                Founded in Finland — a global hub of educational excellence —
                                ICA operates through a growing network of mentors, educators,
                                and local chapters across various countries.</p>

                        </div>
                    </div>
                </div>

                <div class="row mt-5 pt-4">
                    <!-- Mission -->
                    <div class="col-lg-4" data-aos="fade-up" data-aos-delay="200">
                        <div class="mission-card">
                            <div class="icon-box">
                                <i class="bi bi-flag"></i> <!-- mission icon -->
                            </div>
                            <h3>Our Mission</h3>
                            <p>
                                To prepare individuals from developing countries for academic and career success abroad
                                through personalized, practical, and purpose-driven education.
                            </p>
                        </div>
                    </div>

                    <!-- Vision -->
                    <div class="col-lg-4" data-aos="fade-up" data-aos-delay="300">
                        <div class="mission-card">
                            <div class="icon-box">
                                <i class="bi bi-globe2"></i> <!-- vision icon -->
                            </div>
                            <h3>Our Vision</h3>
                            <p>
                                To become the world’s leading platform for connecting talent from developing countries
                                with global education, research, and career opportunities.
                            </p>
                        </div>
                    </div>

                    <!-- Core Values -->
                    <div class="col-lg-4" data-aos="fade-up" data-aos-delay="400">
                        <div class="mission-card">
                            <div class="icon-box">
                                <i class="bi bi-gem"></i> <!-- core values icon -->
                            </div>
                            <h3>Our Core Values</h3>
                            <p>
                                Integrity, inclusivity, innovation, and impact — guiding principles that shape our mission
                                to empower learners and create opportunities across borders.
                            </p>
                        </div>
                    </div>
                </div>



            </div>

        </section>

        <section class="cta-section py-5 text-center " style="background: #eaf6fa;">
            <div class="container">
                <h2 class="fw-bold mb-3">Not sure which program is right for you?</h2>
                <p class="mb-4">Talk to our experts and find the best path for your academic or career journey.</p>
                <a href="#consultation" class="btn btn-red btn-lg px-4 py-2 fw-semibold shadow-sm">
                    Book a Free Consultation
                </a>
            </div>
        </section>

        <section id="cta" class="cta section light-background">

            <div class="container" data-aos="fade-up" data-aos-delay="100">

                <div class="row align-items-center">

                    <div class="col-lg-6" data-aos="fade-right" data-aos-delay="200">
                        <div class="cta-content">
                            <h2>Why Choose ICA Finland?</h2>


                            <div class="features-list">
                                <div class="feature-item" data-aos="fade-up" data-aos-delay="300">
                                    <i class="bi bi-check-circle-fill"></i>

                                    <span>
                                        <span class="head_s">Scholarship-Oriented</span><br>
                                        20+ Expert instructors with industry experience</span>
                                </div>
                                <div class="feature-item" data-aos="fade-up" data-aos-delay="300">
                                    <i class="bi bi-check-circle-fill"></i>

                                    <span>
                                        <span class="head_s">Global Faculty</span><br>
                                        Learn from experienced mentors from around the world.</span>
                                </div>
                                <div class="feature-item" data-aos="fade-up" data-aos-delay="300">
                                    <i class="bi bi-check-circle-fill"></i>

                                    <span>
                                        <span class="head_s">Placement-Focused</span><br>
                                        Our programs prepare you for both admissions and career outcomes.</span>
                                </div>
                                <div class="feature-item" data-aos="fade-up" data-aos-delay="300">
                                    <i class="bi bi-check-circle-fill"></i>

                                    <span>
                                        <span class="head_s">Individualized Roadmaps</span><br>
                                        Receive a structured action plan based on your background and goals.</span>
                                </div>

                            </div>

                            <div class="hero-buttons">
                                <a href="#" class="btn btn-primary btn-blue">Learn More</a>

                            </div>


                        </div>
                    </div>

                    <div class="col-lg-6" data-aos="fade-left" data-aos-delay="300">
                        <div class="cta-image">
                            <img src="assets/img/education/courses-4.webp" alt="Online Learning Platform" class="img-fluid">

                        </div>
                    </div>

                </div>

            </div>

        </section>

    </main>

@endsection