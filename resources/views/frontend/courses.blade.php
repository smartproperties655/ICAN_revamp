@extends('layout.master')
@section('title', 'All Courses')

@section('content')
    <main class="main">


        <div class="page-title light-background">
            <div class="container d-lg-flex justify-content-between align-items-center">
                <h1 class="mb-2 mb-lg-0">All Courses</h1>
                <nav class="breadcrumbs">
                    <ol>
                        <li><a href="{{ url('/') }}">Home</a></li>
                        <li class="current"><a href="{{ url('/courses') }}">Courses</a></li>

                    </ol>
                </nav>
            </div>
        </div>

        <section id="featured-courses" class="featured-courses section">



            <div class="container" data-aos="fade-up" data-aos-delay="100">
                <div class="row gy-4">

                    <!-- Course 1: IELTS Prep -->
                    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
                        <div class="course-card">
                            <div class="course-image">
                                <img src="{{ asset('assets/img/course/hero_ielts.webp') }}" alt="IELTS Course"
                                    class="img-fluid">
                            </div>
                            <div class="course-content">
                                <h3><a href="{{ url('/ielts') }}">IELTS Preparation Course</a></h3>
                                <p>Practical training to help you achieve your required IELTS band score.</p>
                                <a href="{{ url('/ielts') }}" class="btn-course">Learn More</a>
                            </div>
                        </div>
                    </div>

                    <!-- Course 2: German Language -->
                    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
                        <div class="course-card">
                            <div class="course-image">
                                <img src="{{ asset('assets/img/course/hero_german.webp') }}" alt="German Course"
                                    class="img-fluid">
                            </div>
                            <div class="course-content">
                                <h3><a href="{{ url('/german') }}">German Language Course</a></h3>
                                <p>Learn German to study, work, and build your future in Germany.</p>
                                <a href="{{ url('/german') }}" class="btn-course">Learn More</a>
                            </div>
                        </div>
                    </div>

                    <!-- Course 3: Finnish Language -->
                    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="400">
                        <div class="course-card">
                            <div class="course-image">
                                <img src="{{ asset('assets/img/course/hero_finnish.webp') }}" alt="Finnish Course"
                                    class="img-fluid">
                            </div>
                            <div class="course-content">
                                <h3><a href="{{ url('/finnish') }}">Practical Finnish for Job Seekers</a></h3>
                                <p>Practical Finnish for daily life & work in Finland.</p>
                                <a href="{{ url('/finnish') }}" class="btn-course">Learn More</a>
                            </div>
                        </div>
                    </div>

                    <!-- Course 4: Japanese Language -->
                    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="500">
                        <div class="course-card">
                            <div class="course-image">
                                <img src="{{ asset('assets/img/course/hero_japanese.webp') }}" alt="Japanese Course"
                                    class="img-fluid">
                            </div>
                            <div class="course-content">
                                <h3><a href="{{ url('/japanese') }}">Practical Japanese for Job Seekers</a></h3>
                                <p>Practical Japanese for daily life & work in Japan.</p>
                                <a href="{{ url('/japanese') }}" class="btn-course">Learn More</a>
                            </div>
                        </div>
                    </div>

                </div>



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