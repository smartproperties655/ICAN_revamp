@extends('layout.master')
@section('title', 'CASHT School of Languages')
@section('content')
    <main class="main">


        <section id="courses-hero" class="courses-hero section light-background">

            <div class="hero-content">
                <div class="container">
                    <div class="row align-items-center">

                        <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
                            <div class="hero-text">
                                <h2 class="top_welcome">Welcome to</h2>
                                <h1>CASHT School of Languages</h1>
                                <p>
                                    <span style="color:red;">
                                        Language Is the Passport to Opportunity,

                                    </span> We prepare you to earn it.
                                      

                                </p>
                                <p>
                                  
                                </p>



                                <div class="hero-buttons">
                                    <a href="{{ url('/courses') }}" class="btn btn-primary">Explore Courses</a>
                                    <a href="https://wa.me/923000729710" target="_blank"
                                        class="btn btn-outline d-inline-flex align-items-center gap-2">

                                        <i class="bi bi-whatsapp"></i>
                                        Talk to an Advisor

                                    </a>


                                </div>


                            </div>
                        </div>

                        <div class="col-lg-6" data-aos="fade-up" data-aos-delay="200">
                            <div class="hero-image">
                                <div class="main-image  hero">
                                    <img src="{{asset('assets/img/home/hero.webp')}}" alt="" class="img-fluid">
                                </div>


                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <div class="hero-background">
                <div class="bg-shapes">
                    <div class="shape shape-1"></div>
                    <div class="shape shape-2"></div>
                    <div class="shape shape-3"></div>
                </div>
            </div>

        </section>



        <section id="about" class="about-section ">
            <div class="container">
                <div class="row align-items-center g-5">


                    <div class="col-lg-6">
                        <div class="about-img-box rounded-4  overflow-hidden">
                            <img src="{{asset('assets/img/home/sec.webp')}}" class="img-fluid"
                                alt="Dundee Removals Team at Work">
                        </div>
                    </div>


                    <div class="col-lg-6">
                        <div class="about-content">
                            <h2 class="about-title bold mb-4"><span class="blue">Opportunity Speaks Many
                                    Languages</span><br>
                                <span class="red"> Are You Ready?</span>
                            </h2>
                            <p class="about-text">
                                Every year, students and professionals miss international opportunities — not because they
                                lack talent, but because they lack the required language proficiency at the right time.

                            </p>
                            <p class="about-text">

                                CASHT School of Languages prepares you with clarity, structure, and performance-based
                                training so you can move forward with confidence.
                            </p>


                            <!-- <div class="hero-features sec_pa">
                                                <div class="feature">
                                                    <img src="{{ asset('assets/img/home/1.webp') }}" alt="Scholarship" class="feature-icon">
                                                    <span>Scholarship</span>
                                                </div>
                                                <div class="feature">
                                                    <img src="{{ asset('assets/img/home/2.webp') }}" alt="Study Abroad"
                                                        class="feature-icon">
                                                    <span>Study Abroad</span>
                                                </div>
                                                <div class="feature">
                                                    <img src="{{ asset('assets/img/home/3.webp') }}" alt="Global Careers"
                                                        class="feature-icon">
                                                    <span>Global Careers</span>
                                                </div>
                                            </div> -->


                            <h3 class="red about_sec mb-4">
                                Wherever You’re Headed, Language Leads the Way
                            </h3>

                            <div class="hero-buttons">
                                <a href="https://wa.me/923001234567" target="_blank" class="btn btn-primary btn-blue">
                                    <i class="bi bi-whatsapp me-2"></i> Talk to an Advisor
                                </a>


                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>



        <section class=" py-5" style="background: #eaf6fa;">
            <div class="container text-center">
                <div class="row gy-4">

                    <div class="col-6 col-md-3">
                        <div class="stat-item">
                            <img src="{{ asset('assets/img/home/2a.webp') }}" alt="" class="counter-icon">
                            <h4 class="fw-bold ">
                                <span class="purecounter" data-purecounter-start="0" data-purecounter-end="1000"
                                    data-purecounter-duration="2">0</span>+
                            </h4>
                            <p class="mb-0">Students</p>
                        </div>
                    </div>

                    <div class="col-6 col-md-3">
                        <div class="stat-item">
                            <img src="{{ asset('assets/img/home/2b.webp') }}" alt="" class="counter-icon">
                            <h4 class="fw-bold ">
                                <span class="purecounter" data-purecounter-start="0" data-purecounter-end="20"
                                    data-purecounter-duration="2">0</span>+
                            </h4>
                            <p class="mb-0">Courses</p>
                        </div>
                    </div>

                    <div class="col-6 col-md-3">
                        <div class="stat-item">
                            <img src="{{ asset('assets/img/home/2c.webp') }}" alt="" class="counter-icon">
                            <h4 class="fw-bold ">
                                <span class="purecounter" data-purecounter-start="0" data-purecounter-end="10"
                                    data-purecounter-duration="2">0</span>+
                            </h4>
                            <p class="mb-0">Languages</p>
                        </div>
                    </div>

                    <div class="col-6 col-md-3">
                        <div class="stat-item">
                            <img src="{{ asset('assets/img/home/2d.webp') }}" alt="" class="counter-icon">
                            <h4 class="fw-bold ">
                                <span class="purecounter" data-purecounter-start="0" data-purecounter-end="30"
                                    data-purecounter-duration="2">0</span>+
                            </h4>
                            <p class="mb-0">Instructors</p>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- <section id="programs" class="course-categories section">


                                            <div class="container section-title" data-aos="fade-up">
                                                <h2>Programs & Tracks</h2>

                                            </div>

                                            <div class="container" data-aos="fade-up" data-aos-delay="100">

                                                <div class="row g-4">

                                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6" data-aos="zoom-in" data-aos-delay="100">
                                                        <a href="courses.html" class="category-card category-tech">
                                                            <div class="category-icon">
                                                                <img src="{{ asset('assets/img/home/3a.webp') }}" alt="" class="course-icon">
                                                            </div>
                                                            <h5>MS/PhD Scholarship Prep</h5>
                                                            <span class="course-count">End-to-end support to help you secure fully or partially funded
                                                                graduate admissions</span>
                                                        </a>
                                                    </div>
                                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6" data-aos="zoom-in" data-aos-delay="100">
                                                        <a href="courses.html" class="category-card category-tech">
                                                            <div class="category-icon">
                                                                <img src="{{ asset('assets/img/home/3b.webp') }}" alt="" class="course-icon">
                                                            </div>
                                                            <h5>Specialized Language Courses</h5>
                                                            <span class="course-count">Learn Finnish, German, Japanese, Korean & English for study, work,
                                                                and relocation</span>
                                                        </a>
                                                    </div>
                                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6" data-aos="zoom-in" data-aos-delay="100">
                                                        <a href="courses.html" class="category-card category-tech">
                                                            <div class="category-icon">
                                                                <img src="{{ asset('assets/img/home/3c.webp') }}" alt="" class="course-icon">
                                                            </div>
                                                            <h5>Standardized Test Prep</h5>
                                                            <span class="course-count">Expert-led prep for IELTS, GRE, TOEFL, SAT, OET & more get
                                                                admission-ready</span>
                                                        </a>
                                                    </div>
                                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6" data-aos="zoom-in" data-aos-delay="100">
                                                        <a href="courses.html" class="category-card category-tech">
                                                            <div class="category-icon">
                                                                <img src="{{ asset('assets/img/home/3d.webp') }}" alt="" class="course-icon">
                                                            </div>
                                                            <h5>Research Mentoring & Publication</h5>
                                                            <span class="course-count">Develop your proposal, publish with guidance, and build your research
                                                                career</span>
                                                        </a>
                                                    </div>
                                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6" data-aos="zoom-in" data-aos-delay="100">
                                                        <a href="courses.html" class="category-card category-tech">
                                                            <div class="category-icon">
                                                                <img src="{{ asset('assets/img/home/3e.webp') }}" alt="" class="course-icon">
                                                            </div>
                                                            <h5>Foundation & Pathways</h5>
                                                            <span class="course-count">Customized academic tracks for smooth entry into international degree
                                                                programs</span>
                                                        </a>
                                                    </div>
                                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6" data-aos="zoom-in" data-aos-delay="100">
                                                        <a href="courses.html" class="category-card category-tech">
                                                            <div class="category-icon">
                                                                <img src="{{ asset('assets/img/home/3f.webp') }}" alt="" class="course-icon">
                                                            </div>
                                                            <h5>Custom Trainings & Workshops</h5>
                                                            <span class="course-count">Practical skills for international career readiness, and professional
                                                                growth</span>
                                                        </a>
                                                    </div>




                                                </div>

                                            </div>

                                        </section> -->



        <section id="why-choose-us" class="cta section light-background">

            <div class="container" data-aos="fade-up" data-aos-delay="100">

                <div class="row align-items-center">

                    <!-- Content -->
                    <div class="col-lg-6" data-aos="fade-right" data-aos-delay="200">
                        <div class="cta-content">

                            <h2>Why Choose CSL?</h2>

                            <div class="features-list">

                                <div class="feature-item" data-aos="fade-up" data-aos-delay="300">
                                    <i class="bi bi-check-circle-fill"></i>
                                    <span>
                                        <span class="head_s">Structured Learning</span><br>
                                        Every student begins with a placement assessment and receives a clear roadmap.
                                    </span>
                                </div>

                                <div class="feature-item" data-aos="fade-up" data-aos-delay="350">
                                    <i class="bi bi-check-circle-fill"></i>
                                    <span>
                                        <span class="head_s">Performance-Based Training</span><br>
                                        Speaking drills, role-plays, writing corrections, and mock exams.
                                    </span>
                                </div>

                                <div class="feature-item" data-aos="fade-up" data-aos-delay="400">
                                    <i class="bi bi-check-circle-fill"></i>
                                    <span>
                                        <span class="head_s">Real-World Focus</span><br>
                                        Language aligned with study visas, job interviews, workplace communication, and exam
                                        success.
                                    </span>
                                </div>

                                <div class="feature-item" data-aos="fade-up" data-aos-delay="450">
                                    <i class="bi bi-check-circle-fill"></i>
                                    <span>
                                        <span class="head_s">Continuous Evaluation</span><br>
                                        Weekly mock tests and feedback-driven improvement.
                                    </span>
                                </div>

                                <div class="feature-item" data-aos="fade-up" data-aos-delay="500">
                                    <i class="bi bi-check-circle-fill"></i>
                                    <span>
                                        <span class="head_s">Hybrid Flexibility</span><br>
                                        On-campus and online learning options.
                                    </span>
                                </div>

                            </div>

                            <div class="hero-buttons mt-4">
                                <a href="{{ url('/courses') }}" class="btn btn-primary btn-blue">Explore Courses</a>
                            </div>

                        </div>
                    </div>

                    <!-- Image -->
                    <div class="col-lg-6" data-aos="fade-left" data-aos-delay="300">
                        <div class="cta-image">
                            <img src="{{ asset('assets/img/education/courses-4.webp') }}" alt="Language Training"
                                class="img-fluid">
                        </div>
                    </div>

                </div>

            </div>

        </section>

        <section class="cta-section py-5 text-center " style="background: #eaf6fa;">
            <div class="container">
                <h2 class="fw-bold mb-3">Not Sure Which Language You Should Start?</h2>
                <p class="mb-4">Let us assess your level, understand your destination, and design a clear language plan for
                    you.</p>
                <a href="#" class="btn btn-red btn-lg px-4 py-2 fw-semibold shadow-sm">
                    Book Free Assessment
                </a>
            </div>
        </section>



        <section id="featured-courses" class="featured-courses section">

            <div class="container section-title" data-aos="fade-up">
                <h2>Featured Courses</h2>
            </div>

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

                <div class="more-courses text-center" data-aos="fade-up" data-aos-delay="600">
                    <a href="{{ url('/courses') }}" class="btn-more">View All Courses</a>
                </div>

            </div>

        </section>



        <!-- <section id="featured-instructors" class="featured-instructors section light-background">


                                        <div class="container section-title" data-aos="fade-up">
                                            <h2>Our Instructors</h2>

                                        </div>

                                        <div class="container" data-aos="fade-up" data-aos-delay="100">

                                            <div class="row gy-4">

                                                <div class="col-xl-4 col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
                                                    <div class="instructor-card">
                                                        <div class="instructor-image">
                                                            <img src="assets/img/education/teacher-2.webp" class="img-fluid" alt="">
                                                            <div class="overlay-content">
                                                                <div class="rating-stars">
                                                                    <i class="bi bi-star-fill"></i>
                                                                    <i class="bi bi-star-fill"></i>
                                                                    <i class="bi bi-star-fill"></i>
                                                                    <i class="bi bi-star-fill"></i>
                                                                    <i class="bi bi-star-half"></i>
                                                                    <span>4.8</span>
                                                                </div>
                                                                <div class="course-count">
                                                                    <i class="bi bi-play-circle"></i>
                                                                    <span>18 Courses</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="instructor-info">
                                                            <h5>Sarah Johnson</h5>
                                                            <p class="specialty">Web Development</p>
                                                            <p class="description">Nulla facilisi morbi tempus iaculis urna id volutpat lacus laoreet
                                                                non curabitur gravida.</p>

                                                            <div class="action-buttons">
                                                                <a href="{{ url('/ins') }}" class="btn-view">View Profile</a>
                                                                <div class="social-links">
                                                                    <a href="#"><i class="bi bi-linkedin"></i></a>
                                                                    <a href="#"><i class="bi bi-twitter"></i></a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>



                                            </div>

                                        </div>

                                    </section> -->

        <!-- Testimonials Section -->
        <section id="testimonials" class="testimonials section light-background">

            <div class="container section-title" data-aos="fade-up">
                <h2>Student Testimonials</h2>
                <p>Hear from our successful students who achieved their study and work goals abroad</p>
            </div>

            <div class="container" data-aos="fade-up" data-aos-delay="100">

                <div class="testimonials-container">
                    <div class="swiper testimonials-slider init-swiper">

                        <script type="application/json" class="swiper-config">
                                            {
                                                "loop": true,
                                                "speed": 600,
                                                "autoplay": { "delay": 5000 },
                                                "slidesPerView": 1,
                                                "spaceBetween": 30,
                                                "pagination": {
                                                    "el": ".swiper-pagination",
                                                    "type": "bullets",
                                                    "clickable": true
                                                },
                                                "breakpoints": {
                                                    "768": { "slidesPerView": 2 },
                                                    "992": { "slidesPerView": 3 }
                                                }
                                            }
                                            </script>

                        <div class="swiper-wrapper">

                            <!-- IELTS -->
                            <div class="swiper-slide">
                                <div class="testimonial-item">
                                    <div class="stars">
                                        <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                                        <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                                        <i class="bi bi-star-fill"></i>
                                    </div>
                                    <p>
                                        I improved from Band 5.5 to 7.5 in just one month. The mock tests and speaking
                                        practice
                                        helped me gain confidence for the real exam.
                                    </p>
                                    <div class="testimonial-profile">
                                        <img src="{{ asset('assets/img/person/sample.png') }}"
                                            class="img-fluid rounded-circle">
                                        <div>
                                            <h3>Ahmed Raza</h3>
                                            <h4>IELTS Student – UK Study Visa</h4>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- German -->
                            <div class="swiper-slide">
                                <div class="testimonial-item">
                                    <div class="stars">
                                        <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                                        <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                                        <i class="bi bi-star-fill"></i>
                                    </div>
                                    <p>
                                        The German course made learning very easy. I cleared my A2 level and successfully
                                        applied
                                        for Ausbildung in Germany.
                                    </p>
                                    <div class="testimonial-profile">
                                        <img src="{{ asset('assets/img/person/sample.png') }}"
                                            class="img-fluid rounded-circle">
                                        <div>
                                            <h3>Hira Khan</h3>
                                            <h4>German Language Student</h4>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Finnish -->
                            <div class="swiper-slide">
                                <div class="testimonial-item">
                                    <div class="stars">
                                        <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                                        <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                                        <i class="bi bi-star-fill"></i>
                                    </div>
                                    <p>
                                        Practical Finnish classes helped me communicate at work from day one. Roleplays and
                                        real-life
                                        vocabulary were extremely useful.
                                    </p>
                                    <div class="testimonial-profile">
                                        <img src="{{ asset('assets/img/person/sample.png') }}"
                                            class="img-fluid rounded-circle">
                                        <div>
                                            <h3>Usman Ali</h3>
                                            <h4>Finland Job Seeker</h4>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Japanese -->
                            <div class="swiper-slide">
                                <div class="testimonial-item">
                                    <div class="stars">
                                        <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                                        <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                                        <i class="bi bi-star-half"></i>
                                    </div>
                                    <p>
                                        I learned basic Japanese speaking and workplace etiquette quickly. It helped me
                                        secure a
                                        part-time job while studying in Japan.
                                    </p>
                                    <div class="testimonial-profile">
                                        <img src="{{ asset('assets/img/person/sample.png') }}"
                                            class="img-fluid rounded-circle">
                                        <div>
                                            <h3>Fatima Siddiqui</h3>
                                            <h4>Japanese Language Student</h4>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <div class="swiper-pagination"></div>
                    </div>
                </div>

            </div>
        </section>


        <!-- Recent Blog Posts Section -->
        <!-- <section id="blogs" class="recent-blog-posts section light-background">


                                        <div class="container section-title" data-aos="fade-up">
                                            <h2>Recent Blog Posts</h2>

                                        </div>

                                        <div class="container" data-aos="fade-up" data-aos-delay="100">

                                            <div class="row gy-4">






                                                @if ($blogs)
                                                    @foreach ($blogs as $blog)
                                                        <div class="col-lg-4" data-aos="fade-up" data-aos-delay="200">
                                                            <div class="card">

                                                                <div class="card-img-wrapper">
                                                                    <img src="{{ asset('storage/' . $blog->image) }}" alt="{{ $blog->title }}">
                                                                </div>
                                                                <div class="card-body">
                                                                    <h5 class="card-title"><a href="{{ url('blog/' . $blog->slug) }}">{{ $blog->title }}</a>
                                                                    </h5>
                                                                    <p class="card-text">{{ $blog->excerpt }}</p>
                                                                </div>
                                                            </div>
                                                        </div>

                                                    @endforeach
                                                @endif
                                            </div>

                                        </div>

                                    </section> -->
        <!-- Cta Section -->


    </main>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $('#contactForm').submit(function (e) {
            e.preventDefault();

            let form = $(this);
            let submitBtn = $('#submitBtn');

            // Reset messages
            form.find('.loading').show();
            form.find('.error-message').hide();
            form.find('.sent-message').hide();

            $.ajax({
                url: form.attr('action'),
                method: 'POST',
                data: form.serialize(),
                success: function (response) {
                    form.find('.loading').hide();
                    form[0].reset();
                    form.find('.sent-message').show().text(response.message);
                },
                error: function (xhr) {
                    form.find('.loading').hide();
                    form.find('.error-message').show().text('There was an error. Please try again.');
                }
            });
        });
    </script>



@endsection