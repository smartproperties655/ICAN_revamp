@extends('layout.master')
@section('title', 'IELTS Prep Course')
@section('content')
  <main class="main">


    <div class="page-title light-background">
      <div class="container d-lg-flex justify-content-between align-items-center">
        <h1 class="mb-2 mb-lg-0">IELTS Prep Course</h1>
        <nav class="breadcrumbs">
          <ol>
            <li><a href="{{ url('/') }}">Home</a></li>
            <li><a href="{{ url('/courses') }}">Courses</a></li>
            <li class="current">IELTS Prep Course</li>
          </ol>
        </nav>
      </div>
    </div>
    <section id="courses-hero" class="courses-hero section">
      <div class="hero-content">
        <div class="container">
          <div class="row align-items-center">
            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
              <div class="hero-text">
                <div class="course-badge">
                  <span class="category">Languages</span>

                </div>
                <h1>IELTS Prep Course</h1>
                <p>Practical training to help you achieve your required IELTS band score.</p>
                <div class="hero-buttons">
                  <a href="#" class="btn btn-primary">Talk to an Advisor</a>
                </div>

              </div>
            </div>
            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="200">
              <div class="hero-image">
                <div class="main-image">
                  <img src="{{ asset('assets/img/course/hero_ielts.webp') }}" alt="Online Learning" class="img-fluid">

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

    <section id="course-details" class="course-details section">
      <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="row">
          <div class="col-lg-8">

            <div class="course-nav-tabs" data-aos="fade-up" data-aos-delay="300">
              <ul class="nav nav-tabs" id="course-detailsCourseTab" role="tablist">
                <li class="nav-item">
                  <button class="nav-link active" id="course-detailsoverview-tab" data-bs-toggle="tab"
                    data-bs-target="#course-detailsoverview" type="button" role="tab">
                    <i class="bi bi-layout-text-window-reverse"></i>
                    Overview
                  </button>
                </li>
                <li class="nav-item">
                  <button class="nav-link" id="course-detailscurriculum-tab" data-bs-toggle="tab"
                    data-bs-target="#course-detailscurriculum" type="button" role="tab">
                    <i class="bi bi-list-ul"></i>
                    Curriculum
                  </button>
                </li>
                <li class="nav-item">
                  <button class="nav-link" id="course-detailsreviews-tab" data-bs-toggle="tab"
                    data-bs-target="#course-detailsreviews" type="button" role="tab">
                    <i class="bi bi-question"></i>
                    FAQs
                  </button>
                </li>
              </ul>
              <div class="tab-content" id="course-detailsCourseTabContent">
                <!-- Overview Tab -->
                <div class="tab-pane fade show active" id="course-detailsoverview" role="tabpanel">
                  <div class="overview-section">
                    <h3>Course Description</h3>
                    <p>IELTS is a globally accepted English proficiency test that opens doors to international education,
                      scholarships, career growth, and migration opportunities. EduMux’s IELTS Prep Course is a focused
                      training program designed to help candidates understand the test format, improve core language
                      skills, and achieve their target IELTS band score.</p>
                  </div>
                  <div class="skills-grid">
                    <h3>Who Should Enroll?</h3>

                    <div class="row">

                      <!-- Students -->
                      <div class="col-md-6">
                        <div class="skill-item">
                          <div class="skill-icon">
                            <i class="bi bi-mortarboard-fill"></i>
                          </div>
                          <div class="skill-content">
                            <h5>Students</h5>
                            <p>Planning to study abroad who need an IELTS score for admission or scholarships.</p>
                          </div>
                        </div>
                      </div>

                      <!-- Professionals -->
                      <div class="col-md-6">
                        <div class="skill-item">
                          <div class="skill-icon">
                            <i class="bi bi-briefcase-fill"></i>
                          </div>
                          <div class="skill-content">
                            <h5>Professionals</h5>
                            <p>Applying for work abroad, licensing, or career mobility programs.</p>
                          </div>
                        </div>
                      </div>

                      <!-- Migrants -->
                      <div class="col-md-6">
                        <div class="skill-item">
                          <div class="skill-icon">
                            <i class="bi bi-globe2"></i>
                          </div>
                          <div class="skill-content">
                            <h5>Migrants</h5>
                            <p>Preparing for visa or residence permit requirements in IELTS-accepted countries.</p>
                          </div>
                        </div>
                      </div>

                      <!-- Test Re-takers -->
                      <div class="col-md-6">
                        <div class="skill-item">
                          <div class="skill-icon">
                            <i class="bi bi-arrow-repeat"></i>
                          </div>
                          <div class="skill-content">
                            <h5>Test Re-takers</h5>
                            <p>Who have attempted IELTS before but need targeted training to improve their score.</p>
                          </div>
                        </div>
                      </div>

                    </div>
                  </div>


                  <div class="requirements-section">
                    <h3>What Will You Learn?</h3>

                    <ul class="requirements-list">
                      <li><i class="bi bi-check2"></i> Improve vocabulary, grammar, coherence, and fluency across all
                        modules</li>
                      <li><i class="bi bi-check2"></i> Master the full test format for Listening, Reading, Writing, and
                        Speaking</li>
                      <li><i class="bi bi-check2"></i> Gain confidence through full-length mock tests and personalized
                        performance feedback</li>
                      <li><i class="bi bi-check2"></i> Learn effective exam strategies, time management techniques, and
                        scoring shortcuts</li>
                      <li><i class="bi bi-check2"></i> Track your band score progress with guided improvement plans</li>
                    </ul>
                  </div>


                  <div class="requirements-section mt-5">
                    <h3>What's Included</h3>

                    <ul class="requirements-list">
                      <li><i class="bi bi-check2"></i> Official Cambridge IELTS practice books with real past papers</li>
                      <li><i class="bi bi-check2"></i> Comprehensive IELTS study handouts and structured notes</li>
                      <li><i class="bi bi-check2"></i> Exclusive exam discount vouchers and registration guidance</li>
                      <li><i class="bi bi-check2"></i> Access to online resources, practice tests, and learning materials
                      </li>
                      <li><i class="bi bi-check2"></i> Mock exams with instructor feedback and progress tracking</li>
                    </ul>
                  </div>

                </div><!-- End Overview Tab -->
                <!-- Curriculum Tab -->
                <div class="tab-pane fade" id="course-detailscurriculum" role="tabpanel">
                  <div class="accordion" id="curriculumAccordion">

                    <!-- Module 1 -->
                    <div class="accordion-item curriculum-module">
                      <h2 class="accordion-header">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse"
                          data-bs-target="#module1">
                          <div class="module-info">
                            <span class="module-title">Module 1 - IELTS Listening & Reading</span>
                          </div>
                        </button>
                      </h2>
                      <div id="module1" class="accordion-collapse collapse show" data-bs-parent="#curriculumAccordion">
                        <div class="accordion-body">
                          <div class="lessons-list">
                            <div class="lesson">
                              <i class="bi bi-book"></i>
                              <span class="lesson-title">Introduction to IELTS Listening</span>
                            </div>
                            <div class="lesson">
                              <i class="bi bi-book"></i>
                              <span class="lesson-title">Listening Strategies & Practice</span>
                            </div>
                            <div class="lesson">
                              <i class="bi bi-book"></i>
                              <span class="lesson-title">Introduction to IELTS Reading</span>
                            </div>
                            <div class="lesson">
                              <i class="bi bi-book"></i>
                              <span class="lesson-title">Reading Techniques & Skimming/Scanning</span>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>

                    <!-- Module 2 -->
                    <div class="accordion-item curriculum-module">
                      <h2 class="accordion-header">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse"
                          data-bs-target="#module2">
                          <div class="module-info">
                            <span class="module-title">Module 2 - IELTS Writing</span>
                          </div>
                        </button>
                      </h2>
                      <div id="module2" class="accordion-collapse collapse" data-bs-parent="#curriculumAccordion">
                        <div class="accordion-body">
                          <div class="lessons-list">
                            <div class="lesson">
                              <i class="bi bi-book"></i>
                              <span class="lesson-title">IELTS Writing Task 1: Academic & General Training</span>
                            </div>
                            <div class="lesson">
                              <i class="bi bi-book"></i>
                              <span class="lesson-title">IELTS Writing Task 2: Essays & Letter Writing</span>
                            </div>
                            <div class="lesson">
                              <i class="bi bi-book"></i>
                              <span class="lesson-title">Grammar & Vocabulary for Writing</span>
                            </div>
                            <div class="lesson">
                              <i class="bi bi-book"></i>
                              <span class="lesson-title">Practice Exercises & Feedback</span>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>

                    <!-- Module 3 -->
                    <div class="accordion-item curriculum-module">
                      <h2 class="accordion-header">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse"
                          data-bs-target="#module3">
                          <div class="module-info">
                            <span class="module-title">Module 3 - IELTS Speaking & Final Prep</span>
                          </div>
                        </button>
                      </h2>
                      <div id="module3" class="accordion-collapse collapse" data-bs-parent="#curriculumAccordion">
                        <div class="accordion-body">
                          <div class="lessons-list">
                            <div class="lesson">
                              <i class="bi bi-book"></i>
                              <span class="lesson-title">Introduction to IELTS Speaking</span>
                            </div>
                            <div class="lesson">
                              <i class="bi bi-book"></i>
                              <span class="lesson-title">Speaking Part 1, 2 & 3 Techniques</span>
                            </div>
                            <div class="lesson">
                              <i class="bi bi-book"></i>
                              <span class="lesson-title">Fluency, Pronunciation & Confidence Building</span>
                            </div>
                            <div class="lesson">
                              <i class="bi bi-book"></i>
                              <span class="lesson-title">Full Mock Test & Personalized Feedback</span>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>

                  </div>
                </div>
                <!-- End Curriculum Tab -->
                <!-- Reviews Tab -->
                <div class="tab-pane fade" id="course-detailsreviews" role="tabpanel">
                  <div class="accordion" id="FaqAccordion">

                    <!-- FAQ 1 -->
                    <div class="accordion-item">
                      <h2 class="accordion-header">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                          What is the minimum time to prepare for IELTS?
                        </button>
                      </h2>
                      <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#FaqAccordion">
                        <div class="accordion-body">
                          It depends on your current level. Some students have prepared in 3–4 days and achieved high
                          bands, but most students need 4–6 weeks for consistent improvement.
                        </div>
                      </div>
                    </div>

                    <!-- FAQ 2 -->
                    <div class="accordion-item">
                      <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                          data-bs-target="#faq2">
                          Is a mock test included? Will I get personal feedback?
                        </button>
                      </h2>
                      <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#FaqAccordion">
                        <div class="accordion-body">
                          Yes. Mock tests and personal feedback are included.
                        </div>
                      </div>
                    </div>

                    <!-- FAQ 3 -->
                    <div class="accordion-item">
                      <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                          data-bs-target="#faq3">
                          Do you check writing tasks?
                        </button>
                      </h2>
                      <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#FaqAccordion">
                        <div class="accordion-body">
                          Yes. Writing Task 1 and Task 2 are reviewed with detailed feedback and improvement tips.
                        </div>
                      </div>
                    </div>

                    <!-- FAQ 4 -->
                    <div class="accordion-item">
                      <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                          data-bs-target="#faq4">
                          Can I join the course online?
                        </button>
                      </h2>
                      <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#FaqAccordion">
                        <div class="accordion-body">
                          Yes. The course is available online, on-campus (selected locations), and hybrid.
                        </div>
                      </div>
                    </div>

                    <!-- FAQ 5 -->
                    <div class="accordion-item">
                      <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                          data-bs-target="#faq5">
                          My accent is not good. Will it affect my band?
                        </button>
                      </h2>
                      <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#FaqAccordion">
                        <div class="accordion-body">
                          No. IELTS assesses clarity, fluency, and communication skills — not your accent.
                        </div>
                      </div>
                    </div>

                    <!-- FAQ 6 -->
                    <div class="accordion-item">
                      <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                          data-bs-target="#faq6">
                          How many hours per week are required?
                        </button>
                      </h2>
                      <div id="faq6" class="accordion-collapse collapse" data-bs-parent="#FaqAccordion">
                        <div class="accordion-body">
                          Around 5–8 hours per week, including practice and assignments.
                        </div>
                      </div>
                    </div>

                    <!-- FAQ 7 -->
                    <div class="accordion-item">
                      <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                          data-bs-target="#faq7">
                          Will I receive a certificate after completion?
                        </button>
                      </h2>
                      <div id="faq7" class="accordion-collapse collapse" data-bs-parent="#FaqAccordion">
                        <div class="accordion-body">
                          Yes. A course completion certificate is provided after finishing the program.
                        </div>
                      </div>
                    </div>

                    <!-- FAQ 8 -->
                    <div class="accordion-item">
                      <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                          data-bs-target="#faq8">
                          Is self-study enough or do I need coaching?
                        </button>
                      </h2>
                      <div id="faq8" class="accordion-collapse collapse" data-bs-parent="#FaqAccordion">
                        <div class="accordion-body">
                          Self-study may work for some students, but coaching helps most learners with proper structure,
                          strategies, and personalized feedback.
                        </div>
                      </div>
                    </div>

                  </div>
                </div>

              </div>
            </div><!-- End Course Navigation Tabs -->
          </div>
          <div class="col-lg-4">
            <!-- Enrollment Card -->
            <div class="enrollment-card" data-aos="fade-up" data-aos-delay="200">

              <div class="card-header">
                <!-- Course Hero -->
                <div class="course-hero" data-aos="fade-up" data-aos-delay="200">

                  <div class="hero-image">
                    <img src="{{ asset('assets/img/course/hero_ielts.webp') }}" alt="Course Preview" class="img-fluid">
                    
                    <div class="play-overlay">
                      <button class="play-btn">
                        <i class="bi bi-play-fill"></i>
                      </button>
                      <span>Watch Preview</span>
                    </div>
                  </div>
                </div><!-- End Course Hero -->
                <div class="price-display">
                  <span class="current-price">PKR 40,000</span>

                </div>

              </div>
              <div class="card-body mt-0 pt-0">
                <div class="course-highlights">

                  <div class="highlight-item">
                    <i class="bi bi-calendar3"></i>
                    <span>3 Days - 6 Weeks</span>
                  </div>

                  <div class="highlight-item">
                    <i class="bi bi-globe"></i>
                    <span>Worldwide</span>
                  </div>

                  <div class="highlight-item">
                    <i class="bi bi-building"></i>
                    <span>On-Campus / Online / Hybrid</span>
                  </div>

                  <div class="highlight-item">
                    <i class="bi bi-award"></i>
                    <span>Preparatory Certificate</span>
                  </div>

                  <div class="highlight-item">
                    <i class="bi bi-clock"></i>
                    <span>Flexible Timings</span>
                  </div>

                  <div class="highlight-item">
                    <i class="bi bi-translate"></i>
                    <span>English</span>
                  </div>

                </div>

                <div class="action-buttons">
                  <button class="btn-primary">Enroll Now</button>
                  <button class="btn-secondary">Download Brochure</button>
                </div>
              </div>

            </div><!-- End Enrollment Card -->

          </div>
        </div>
      </div>
    </section>

     <section id="featured-courses" class="featured-courses section light-background">
      <div class="container section-title" data-aos="fade-up">
        <h2>Related Courses</h2>
      </div>


      <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="row gy-4">

         

          <!-- Course 2: German Language -->
          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
            <div class="course-card">
              <div class="course-image">
                <img src="{{ asset('assets/img/course/hero_german.webp') }}" alt="German Course" class="img-fluid">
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
                <img src="{{ asset('assets/img/course/hero_finnish.webp') }}" alt="Finnish Course" class="img-fluid">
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
                <img src="{{ asset('assets/img/course/hero_japanese.webp') }}" alt="Japanese Course" class="img-fluid">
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
  </main>
@endsection