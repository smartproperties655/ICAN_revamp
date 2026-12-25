@extends('layout.master')
@section('title', 'Practical Japanese for Job Seekers')
@section('content')
  <main class="main">


    <div class="page-title light-background">
      <div class="container d-lg-flex justify-content-between align-items-center">
        <h1 class="mb-2 mb-lg-0">Practical Japanese for Job Seekers</h1>
        <nav class="breadcrumbs">
          <ol>
            <li><a href="{{ url('/') }}">Home</a></li>
            <li><a href="{{ url('/courses') }}">Courses</a></li>
            <li class="current">Practical Japanese for Job Seekers</li>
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
                <h1>Practical Japanese for Job Seekers
                </h1>
                <p>Practical Japanese for daily life & work in Japan</p>
                <div class="hero-buttons">
                  <a href="#" class="btn btn-primary">Talk to an Advisor</a>
                </div>

              </div>
            </div>
            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="200">
              <div class="hero-image">
                <div class="main-image">
                  <img src="{{ asset('assets/img/course/hero_japanese.webp') }}" alt="Online Learning" class="img-fluid">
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
                    <p>Japanese language skills help you find work, understand instructions, and communicate confidently
                      in daily life in Japan.

                      Practical Japanese for Job Seekers is a beginner-friendly course designed to provide a strong and
                      practical foundation in the Japanese language. Starting from zero, the course covers all core skills
                      — listening, speaking, reading, and writing — through a structured and learner-friendly approach.
                    </p>
                  </div>
                  <div class="skills-grid">
                    <h3>Who Should Enroll?</h3>

                    <div class="row">

                      <div class="col-md-6">
                        <div class="skill-item">
                          <div class="skill-icon">
                            <i class="bi bi-mortarboard-fill"></i> <!-- Adult Beginners -->
                          </div>
                          <div class="skill-content">
                            <h5>Adult Beginners</h5>
                            <p>Adult beginners with no prior Japanese knowledge, aiming to start learning the language
                              from scratch.</p>
                          </div>
                        </div>
                      </div>

                      <div class="col-md-6">
                        <div class="skill-item">
                          <div class="skill-icon">
                            <i class="bi bi-briefcase-fill"></i> <!-- International Job Seekers -->
                          </div>
                          <div class="skill-content">
                            <h5>International Job Seekers</h5>
                            <p>International job seekers preparing to enter the Japanese job market and improve Japanese
                              language skills.</p>
                          </div>
                        </div>
                      </div>

                      <div class="col-md-6">
                        <div class="skill-item">
                          <div class="skill-icon">
                            <i class="bi bi-people-fill"></i> <!-- Newcomers -->
                          </div>
                          <div class="skill-content">
                            <h5>Newcomers to Japan</h5>
                            <p>Newcomers in Japan who need Japanese for everyday communication in daily life.</p>
                          </div>
                        </div>
                      </div>

                      <div class="col-md-6">
                        <div class="skill-item">
                          <div class="skill-icon">
                            <i class="bi bi-mortarboard-fill"></i> <!-- International Students -->
                          </div>
                          <div class="skill-content">
                            <h5>International Students</h5>
                            <p>International students aiming to secure basic part-time jobs while studying in Japan.</p>
                          </div>
                        </div>
                      </div>

                    </div>
                  </div>



                  <div class="requirements-section">
                    <h3>What Will You Learn?</h3>
                    <ul class="requirements-list">
                      <li><i class="bi bi-check2"></i>Greet and introduce yourself politely in Japanese</li>
                      <li><i class="bi bi-check2"></i>Use basic phrases and ask simple questions</li>
                      <li><i class="bi bi-check2"></i>Understand simple workplace instructions</li>
                      <li><i class="bi bi-check2"></i>Use key vocabulary for cleaning, restaurants/cafes, retail,
                        factories, and care services</li>
                      <li><i class="bi bi-check2"></i>Follow basic Japanese workplace etiquette and rules</li>
                    </ul>
                  </div>


                  <div class="requirements-section mt-5">
                    <h3>What's Included</h3>
                    <ul class="requirements-list">
                      <li><i class="bi bi-check2"></i>Weekly vocabulary handouts</li>
                      <li><i class="bi bi-check2"></i>Practice worksheets</li>
                      <li><i class="bi bi-check2"></i>Audio pronunciation support</li>
                      <li><i class="bi bi-check2"></i>Instructor feedback & progress tracking</li>
                      <li><i class="bi bi-check2"></i>Guidance on exam registration</li>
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
                            <span class="module-title">Module 1 - Japanese Language Basics</span>
                          </div>
                        </button>
                      </h2>
                      <div id="module1" class="accordion-collapse collapse show" data-bs-parent="#curriculumAccordion">
                        <div class="accordion-body">
                          <div class="lessons-list">
                            <div class="lesson">
                              <i class="bi bi-book"></i>
                              <span class="lesson-title">Japanese Alphabet (Hiragana & Katakana) and Pronunciation</span>
                            </div>
                            <div class="lesson">
                              <i class="bi bi-book"></i>
                              <span class="lesson-title">Greetings and Polite Introductions</span>
                            </div>
                            <div class="lesson">
                              <i class="bi bi-book"></i>
                              <span class="lesson-title">Numbers, Dates, and Time in Japanese</span>
                            </div>
                            <div class="lesson">
                              <i class="bi bi-book"></i>
                              <span class="lesson-title">Basic Personal Pronouns and Simple Sentences</span>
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
                            <span class="module-title">Module 2 - Workplace Japanese</span>
                          </div>
                        </button>
                      </h2>
                      <div id="module2" class="accordion-collapse collapse" data-bs-parent="#curriculumAccordion">
                        <div class="accordion-body">
                          <div class="lessons-list">
                            <div class="lesson">
                              <i class="bi bi-book"></i>
                              <span class="lesson-title">Key Vocabulary for Cleaning, Restaurants/Cafes, Retail,
                                Factories, and Care Services</span>
                            </div>
                            <div class="lesson">
                              <i class="bi bi-book"></i>
                              <span class="lesson-title">Basic Japanese Workplace Etiquette and Rules</span>
                            </div>
                            <div class="lesson">
                              <i class="bi bi-book"></i>
                              <span class="lesson-title">Understanding and Following Simple Instructions</span>
                            </div>
                            <div class="lesson">
                              <i class="bi bi-book"></i>
                              <span class="lesson-title">Roleplay and Practical Workplace Exercises</span>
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
                            <span class="module-title">Module 3 - Everyday Japanese & Confidence Building</span>
                          </div>
                        </button>
                      </h2>
                      <div id="module3" class="accordion-collapse collapse" data-bs-parent="#curriculumAccordion">
                        <div class="accordion-body">
                          <div class="lessons-list">
                            <div class="lesson">
                              <i class="bi bi-book"></i>
                              <span class="lesson-title">Daily Life Vocabulary and Simple Phrases</span>
                            </div>
                            <div class="lesson">
                              <i class="bi bi-book"></i>
                              <span class="lesson-title">Speaking Confidently in Everyday Situations</span>
                            </div>
                            <div class="lesson">
                              <i class="bi bi-book"></i>
                              <span class="lesson-title">Listening Comprehension and Simple Conversations</span>
                            </div>
                            <div class="lesson">
                              <i class="bi bi-book"></i>
                              <span class="lesson-title">Mock Exercises and Guided Feedback</span>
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

                    <div class="accordion-item">
                      <h2 class="accordion-header">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                          Do I need any Japanese before joining?
                        </button>
                      </h2>
                      <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#FaqAccordion">
                        <div class="accordion-body">
                          No. This course starts from A0 (absolute beginner level).
                        </div>
                      </div>
                    </div>

                    <div class="accordion-item">
                      <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                          data-bs-target="#faq2">
                          Is the course focused more on speaking or grammar?
                        </button>
                      </h2>
                      <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#FaqAccordion">
                        <div class="accordion-body">
                          Mostly speaking and listening. Grammar is taught only as needed.
                        </div>
                      </div>
                    </div>

                    <div class="accordion-item">
                      <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                          data-bs-target="#faq3">
                          Will this help me at work in Japan?
                        </button>
                      </h2>
                      <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#FaqAccordion">
                        <div class="accordion-body">
                          Yes. You will learn practical Japanese used in common workplaces and for basic instructions.
                        </div>
                      </div>
                    </div>

                    <div class="accordion-item">
                      <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                          data-bs-target="#faq4">
                          Will I get course materials?
                        </button>
                      </h2>
                      <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#FaqAccordion">
                        <div class="accordion-body">
                          Yes. Handouts, homework, and materials are shared digitally.
                        </div>
                      </div>
                    </div>

                    <div class="accordion-item">
                      <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                          data-bs-target="#faq5">
                          Do I get a certificate?
                        </button>
                      </h2>
                      <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#FaqAccordion">
                        <div class="accordion-body">
                          Yes, a course certificate is provided after completion.
                        </div>
                      </div>
                    </div>

                  </div>
                </div>

                <!-- End Reviews Tab -->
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
                    <img src="{{ asset('assets/img/course/hero_japanese.webp') }}" alt="Course Preview" class="img-fluid">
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
                    <span>Min. 2 months</span>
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
                    <span>Japanese / English support</span>
                  </div>
                </div>
                <div class="action-buttons">
                  <button class="btn-primary">Enroll Now</button>
                  <button class="btn-secondary">Download Brochure</button>
                </div>
              </div>
            </div>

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

          <!-- Course 1: IELTS Prep -->
          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
            <div class="course-card">
              <div class="course-image">
                <img src="{{ asset('assets/img/course/hero_ielts.webp') }}" alt="IELTS Course" class="img-fluid">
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

         

        </div>



      </div>

    </section>
  </main>

@endsection