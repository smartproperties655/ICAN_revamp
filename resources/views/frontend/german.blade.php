@extends('layout.master')
@section('title', 'German Language Course')
@section('content')
  <main class="main">
  
  
    <div class="page-title light-background">
      <div class="container d-lg-flex justify-content-between align-items-center">
        <h1 class="mb-2 mb-lg-0">German Language Course</h1>
        <nav class="breadcrumbs">
          <ol>
            <li><a href="{{ url('/') }}">Home</a></li>
            <li><a href="{{ url('/courses') }}">Courses</a></li>
            <li class="current">German Language Coursewww</li>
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
                <h1>German Language Course</h1>
                <p>Learn German to study, work, and build your future in Germany.</p>
                <div class="hero-buttons">
                  <a href="#" class="btn btn-primary">Talk to an Advisor</a>
                </div>

              </div>
            </div>
            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="200">
              <div class="hero-image">
                <div class="main-image">
                  <img src="{{ asset('assets/img/course/hero_german.webp') }}" alt="Online Learning" class="img-fluid">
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
                    <p>German is a key requirement for education, vocational training (Ausbildung), employment, and
                      long-term settlement in Germany.
                      EduMux’s German Language Course is a structured training program designed to help learners progress
                      from beginner to advanced levels, prepare for internationally recognized exams, and meet language
                      requirements for study, work, and visa pathways to Germany.</p>
                  </div>
                  <div class="skills-grid">
                    <h3>Who Should Enroll?</h3>

                    <div class="row">

                      <div class="col-md-6">
                        <div class="skill-item">
                          <div class="skill-icon">
                            <i class="bi bi-mortarboard-fill"></i> <!-- Students -->
                          </div>
                          <div class="skill-content">
                            <h5>Students</h5>
                            <p>Planning to study at German language schools, colleges, or universities.</p>
                          </div>
                        </div>
                      </div>

                      <div class="col-md-6">
                        <div class="skill-item">
                          <div class="skill-icon">
                            <i class="bi bi-tools"></i> <!-- Vocational / Technical -->
                          </div>
                          <div class="skill-content">
                            <h5>Vocational & Technical Applicants</h5>
                            <p>Targeting Ausbildung and skill-based training programs in Germany.</p>
                          </div>
                        </div>
                      </div>

                      <div class="col-md-6">
                        <div class="skill-item">
                          <div class="skill-icon">
                            <i class="bi bi-briefcase-fill"></i> <!-- Professionals -->
                          </div>
                          <div class="skill-content">
                            <h5>Professionals & Workers</h5>
                            <p>Applying for skilled work routes or the Germany Opportunity Card (Chancenkarte).</p>
                          </div>
                        </div>
                      </div>

                      <div class="col-md-6">
                        <div class="skill-item">
                          <div class="skill-icon">
                            <i class="bi bi-people-fill"></i> <!-- Family / Spouse -->
                          </div>
                          <div class="skill-content">
                            <h5>Spouse Visa Applicants</h5>
                            <p>Individuals applying for a German spouse or family reunification visa who are required to
                              achieve A1-level.</p>
                          </div>
                        </div>
                      </div>

                    </div>
                  </div>

                  <div class="requirements-section">
                    <h3>What Will You Learn?</h3>
                    <ul class="requirements-list">
                      <li><i class="bi bi-check2"></i>Core grammar, vocabulary, and sentence structure</li>
                      <li><i class="bi bi-check2"></i>Listening, reading, writing, and speaking skills</li>
                      <li><i class="bi bi-check2"></i>Practical communication for study, work, and daily life</li>
                      <li><i class="bi bi-check2"></i>Exam strategies for Goethe / ÖSD certifications</li>
                      <li><i class="bi bi-check2"></i>Confidence through mock tests and guided feedback</li>
                    </ul>
                  </div>
                  <div class="requirements-section mt-5">
                    <h3>What's Included</h3>
                    <ul class="requirements-list">
                      <li><i class="bi bi-check2"></i>CEFR-aligned course material</li>
                      <li><i class="bi bi-check2"></i>Exam-oriented handouts</li>
                      <li><i class="bi bi-check2"></i>Mock tests & speaking practice</li>
                      <li><i class="bi bi-check2"></i>Instructor feedback & progress tracking</li>
                      <li><i class="bi bi-check2"></i>Guidance on exam registration</li>
                    </ul>
                  </div>
                </div><!-- End Overview Tab -->
                <!-- Curriculum Tab -->
                <div class="tab-pane fade" id="course-detailscurriculum" role="tabpanel">
                  <div class="accordion" id="curriculumAccordion">
                    <div class="accordion-item curriculum-module">
                      <h2 class="accordion-header">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse"
                          data-bs-target="#module1">
                          <div class="module-info">
                            <span class="module-title">Module 1 - German Language Basics</span>
                          </div>
                        </button>
                      </h2>
                      <div id="module1" class="accordion-collapse collapse show" data-bs-parent="#curriculumAccordion">
                        <div class="accordion-body">
                          <div class="lessons-list">
                            <div class="lesson">
                              <i class="bi bi-book"></i>
                              <span class="lesson-title">German Alphabet and Pronunciation</span>
                            </div>
                            <div class="lesson">
                              <i class="bi bi-book"></i>
                              <span class="lesson-title">Greetings and Introductions</span>
                            </div>
                            <div class="lesson">
                              <i class="bi bi-book"></i>
                              <span class="lesson-title">Numbers, Dates and Time</span>
                            </div>
                            <div class="lesson">
                              <i class="bi bi-book"></i>
                              <span class="lesson-title">Personal Pronouns and Simple Sentences</span>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="accordion-item curriculum-module">
                      <h2 class="accordion-header">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse"
                          data-bs-target="#module2">
                          <div class="module-info">
                            <span class="module-title">Module 2 - German Language Basics</span>
                          </div>
                        </button>
                      </h2>
                      <div id="module2" class="accordion-collapse collapse" data-bs-parent="#curriculumAccordion">
                        <div class="accordion-body">
                          <div class="lessons-list">
                            <div class="lesson">
                              <i class="bi bi-book"></i>
                              <span class="lesson-title">German Alphabet and Pronunciation</span>
                            </div>
                            <div class="lesson">
                              <i class="bi bi-book"></i>
                              <span class="lesson-title">Greetings and Introductions</span>
                            </div>
                            <div class="lesson">
                              <i class="bi bi-book"></i>
                              <span class="lesson-title">Numbers, Dates and Time</span>
                            </div>
                            <div class="lesson">
                              <i class="bi bi-book"></i>
                              <span class="lesson-title">Personal Pronouns and Simple Sentences</span>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="accordion-item curriculum-module">
                      <h2 class="accordion-header">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse"
                          data-bs-target="#module3">
                          <div class="module-info">
                            <span class="module-title">Module 3 - German Language Basics</span>
                          </div>
                        </button>
                      </h2>
                      <div id="module3" class="accordion-collapse collapse" data-bs-parent="#curriculumAccordion">
                        <div class="accordion-body">
                          <div class="lessons-list">
                            <div class="lesson">
                              <i class="bi bi-book"></i>
                              <span class="lesson-title">German Alphabet and Pronunciation</span>
                            </div>
                            <div class="lesson">
                              <i class="bi bi-book"></i>
                              <span class="lesson-title">Greetings and Introductions</span>
                            </div>
                            <div class="lesson">
                              <i class="bi bi-book"></i>
                              <span class="lesson-title">Numbers, Dates and Time</span>
                            </div>
                            <div class="lesson">
                              <i class="bi bi-book"></i>
                              <span class="lesson-title">Personal Pronouns and Simple Sentences</span>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div><!-- End Curriculum Tab -->
                <!-- Reviews Tab -->
                <div class="tab-pane fade" id="course-detailsreviews" role="tabpanel">
                  <div class="accordion" id="FaqAccordion">
                    <div class="accordion-item">
                      <h2 class="accordion-header">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                          What level is required for Ausbildung or work in Germany?
                        </button>
                      </h2>
                      <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#FaqAccordion">
                        <div class="accordion-body">
                          Most routes require B1/B2, though requirements may vary by profession.
                        </div>
                      </div>
                    </div>
                    <div class="accordion-item">
                      <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                          data-bs-target="#faq2">
                          How long does it take to complete each German language level?
                        </button>
                      </h2>
                      <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#FaqAccordion">
                        <div class="accordion-body">
                          The duration depends on the learning intensity and the learner’s background. On average, each
                          level (A1, A2, B1, B2) takes about 8–12 weeks in a regular course
                        </div>
                      </div>
                    </div>
                    <div class="accordion-item">
                      <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                          data-bs-target="#faq3">
                          Is exam registration included in the course fee?
                        </button>
                      </h2>
                      <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#FaqAccordion">
                        <div class="accordion-body">
                          No. We provide guidance, but exam fees are paid directly to test centers.
                        </div>
                      </div>
                    </div>
                    <div class="accordion-item">
                      <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                          data-bs-target="#faq4">
                          Are German language courses available online?
                        </button>
                      </h2>
                      <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#FaqAccordion">
                        <div class="accordion-body">
                          Yes. Online and hybrid options are available.
                        </div>
                      </div>
                    </div>
                    <div class="accordion-item">
                      <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                          data-bs-target="#faq5">
                          Which official language exam do you prepare student for?
                        </button>
                      </h2>
                      <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#FaqAccordion">
                        <div class="accordion-body">
                          We prepare students for internationally recognized exams such as Goethe-Zertifikat, TestDaF,
                          ÖSD, and telc, depending on the student’s academic, professional, or visa requirements.
                        </div>
                      </div>
                    </div>
                  </div>
                </div><!-- End Reviews Tab -->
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
                    <img src="{{ asset('assets/img/course/hero_german.webp') }}" alt="Course Preview" class="img-fluid">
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
                    <span>German / English support</span>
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