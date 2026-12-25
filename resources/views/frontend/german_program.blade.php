@extends('layout.master')
@section('title', 'German Language Program')
@section('content')
  <main class="main">
    <!-- Hero Section -->
      <div id="courses-hero" class="courses-hero">
        <div class="hero-content">
          <div class="container">
            <div class="row align-items-center">
              <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
                <div class="hero-text">
                  <h1 class="text-red">German Language Program</h1>
                  <p class="csl_hero_subheading"
                  >
                   Language Training to Study, Ausbildung & Work in German
                  </p>
                

                  <div class="hero-buttons">
                    <a href="#german-courses" class="btn btn-primary"
                      >View Courses</a
                    >
                    <a href="#about" class="btn btn-outline">Talk to an Advisor</a>
                  </div>
                </div>
              </div>
              <div class="col-lg-6 csl_mob_hidden" data-aos="fade-up" data-aos-delay="200">
                <div class="hero-image">
                  <div class>
                    <img
                      src="{{asset(path:'assets/img/program/german.webp') }}"
                      alt="German Language Program"
                      class="img-fluid"
                      style="border-radius: 20px"
                    />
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
      </div>
      <!-- Why Learn German Section -->
      <section id="about" class="about section bg-light">
        <div class="container">
          <div class="row align-items-center">
            <div
              class="col-lg-6 order-lg-2"
              data-aos="fade-up"
              data-aos-delay="200"
            >
              <div class="about-gallery">
                <div class="row g-3">
                  <div class="col-6">
                    <img
                      src="{{ asset(path: 'assets/img/program/German-program-why-learn-german-1.webp')}}"
                      alt="German Language Learning"
                      class="img-fluid rounded-3"
                    />
                  </div>
                  <div class="col-6">
                    <img
                      src="{{asset(path:'assets/img/program/German-program-why-learn-german-2.webp')}}"
                      alt="Students learning German"
                      class="img-fluid rounded-3"
                    />
                  </div>
                  <div class="col-12 mt-3">
                    <img
                      src="{{asset(path:'assets/img/program/German-program-why-learn-german-3.webp')}}"
                      alt="Study and career opportunities in Germany"
                      class="img-fluid rounded-3"
                    />
                  </div>
                </div>
              </div>
            </div>
            <div
              class="col-lg-6 order-lg-1"
              data-aos="fade-up"
              data-aos-delay="300"
            >
              <div class="achievements">
                <h2 class="text-red">Why Learn German?</h2>

                <p>
                  Germany is one of the most respected and opportunity-rich
                  destinations in Europe. However, access to these opportunities
                  requires certified German language proficiency.
                </p>

                <ul class="achievements-list">
                  <li>
                    <i class="bi bi-check-circle-fill"></i>
                    Public universities with low or no tuition
                  </li>
                  <li>
                    <i class="bi bi-check-circle-fill"></i>
                    Paid vocational training programs (Ausbildung)
                  </li>
                  <li>
                    <i class="bi bi-check-circle-fill"></i>
                    Skilled worker immigration pathways
                  </li>
                  <li>
                    <i class="bi bi-check-circle-fill"></i>
                    Healthcare and technical career opportunities
                  </li>
                  <li>
                    <i class="bi bi-check-circle-fill"></i>
                    Long-term professional growth and settlement options
                  </li>
                </ul>

                <a href="#" class="btn-explore csl_btn_mob_w_100 justify-content-center">
                  Discover More
                </a>
              </div>
            </div>
          </div>
        </div>
      </section>
	   <!-- Program Overview Section -->
      <section id="program-overview" class="about section">
        <div class="container" data-aos="fade-up" data-aos-delay="100">
          <div class="row align-items-center csl_mob_content_center">
            <!-- Content -->
            <div class="col-lg-8" data-aos="fade-up" data-aos-delay="300">
              <div class="about-content">
                <h2 class="text-blue">Program Overview</h2>

                <p>
                  Our German Language Program is a structured, level-based
                  course designed to prepare students and professionals for
                  study, Ausbildung, skilled work, and long-term opportunities
                  in Germany.<br>
				   From foundational grammar to confident communication, we focus
                  on measurable progress and real-world readiness. Each level
                  builds toward practical competence aligned with international
                  standards and Germany’s academic and professional
                  expectations.
                </p>
              </div>
            </div>
            <!-- Image -->
            <div class="col-lg-4" data-aos="fade-up" data-aos-delay="200">
              <img
                src="{{asset(path:'assets/img/program/German-language-course-overview.webp')}}"
                alt="German Language Program Overview"
                class="img-fluid rounded-4"
              />
            </div>
          </div>
        </div>
      </section>
	   <!----COURSE CARDS SLIDER Section-->
      <section id="german-courses" class=" section light-background">
        <div class="container" data-aos="fade-up">
            <div class="section-title">
                <h2>German Language Courses</h2>
                <p>Small Steps Toward Your Future in Germany</p>
            </div>
          <!-- ============================= -->
          <!-- German Courses Slider START -->
          <!-- Uses Learner template swiper -->
          <!-- ============================= -->

           <div
            class="swiper init-swiper course-slider featured-courses"
            data-aos="fade-up"
            data-aos-delay="200"
          >
            <!-- Swiper configuration (same system as testimonials slider) -->
            <script type="application/json" class="swiper-config">
              {
                "loop": true,
                "speed": 600,
                "autoplay": { "delay": 6000 },
                "slidesPerView": 1,
                "spaceBetween": 24,
                "pagination": {
                  "el": ".course-slider .swiper-pagination",
                  "type": "bullets",
                  "clickable": true
                },
                "breakpoints": {
                  "768": { "slidesPerView": 2 },
                  "992": { "slidesPerView": 3 }
                }
              }
            </script>

            <!-- Swiper wrapper -->
            <div class="swiper-wrapper course-slider">
              <!-- ================= Slide 1 ================= -->
              <div class="swiper-slide">
                <!-- German A1 Card (original – not changed) -->
                <div
                  class="col-lg-4 col-md-6"
                  data-aos="fade-up"
                  data-aos-delay="200"
                >
                  <div class="course-card">
                    <div class="course-image">
                      <img
                        src="assets/img/education/students-9.webp"
                        alt="German A1"
                        class="img-fluid"
                      />
                      <div class="badge featured">Beginner</div>
                      <div class="price-badge">PKR 40,000</div>
                    </div>
                    <div class="course-content">
                      <h3 class="fw-bold">
                        <a href="#">German A1 – Beginner</a>
                      </h3>
                      <p>
                        Begin your pathway toward study and work in Germany with
                        foundational communication skills.
                      </p>
                      <a href="enroll.html" class="btn-course">Enroll Now</a>
                    </div>
                  </div>
                </div>
              </div>

              <!-- ================= Slide 2 ================= -->
              <div class="swiper-slide">
                <!-- German A2 Card (original – not changed) -->
                <div
                  class="col-lg-4 col-md-6"
                  data-aos="fade-up"
                  data-aos-delay="300"
                >
                  <div class="course-card">
                    <div class="course-image">
                      <img
                        src="assets/img/education/campus-4.webp"
                        alt="German A2"
                        class="img-fluid"
                      />
                      <div class="badge new">Elementary</div>
                      <div class="price-badge">PKR 50,000</div>
                    </div>
                    <div class="course-content">
                      <h3 class="fw-bold">
                        <a href="#">German A2 – Elementary</a>
                      </h3>
                      <p>
                        Develop practical language skills for integration and
                        entry-level roles.
                      </p>
                      <a href="enroll.html" class="btn-course">Enroll Now</a>
                    </div>
                  </div>
                </div>
              </div>

              <!-- ================= Slide 3 ================= -->
              <div class="swiper-slide">
                <!-- German B1 Card (original – not changed) -->
                <div
                  class="col-lg-4 col-md-6"
                  data-aos="fade-up"
                  data-aos-delay="400"
                >
                  <div class="course-card">
                    <div class="course-image">
                      <img
                        src="assets/img/education/students-7.webp"
                        alt="German B1"
                        class="img-fluid"
                      />
                      <div class="badge popular">Most Popular</div>
                      <div class="price-badge">PKR 60,000</div>
                    </div>
                    <div class="course-content">
                      <h3 class="fw-bold">
                        <a href="#">German B1 – Intermediate</a>
                      </h3>
                      <p>
                        Meet language requirements for Ausbildung and skilled
                        employment pathways.
                      </p>
                      <a href="enroll.html" class="btn-course">Enroll Now</a>
                    </div>
                  </div>
                </div>
              </div>

              <!-- ================= Slide 4 ================= -->
              <div class="swiper-slide">
                <!-- German B2 Card (original – not changed) -->
                <div
                  class="col-lg-4 col-md-6"
                  data-aos="fade-up"
                  data-aos-delay="200"
                >
                  <div class="course-card">
                    <div class="course-image">
                      <img
                        src="assets/img/education/education-5.webp"
                        alt="German B2"
                        class="img-fluid"
                      />
                      <div class="badge certificate">Advanced</div>
                      <div class="price-badge">PKR 70,000</div>
                    </div>
                    <div class="course-content">
                      <h3 class="fw-bold">
                        <a href="#">German B2 – Upper Intermediate</a>
                      </h3>
                      <p>
                        Advance toward university admission and
                        professional-level opportunities.
                      </p>
                      <a href="enroll.html" class="btn-course">Enroll Now</a>
                    </div>
                  </div>
                </div>
              </div>

              <!-- ================= Slide 5 ================= -->
              <div class="swiper-slide">
                <!-- Practical German Card (original – not changed) -->
                <div
                  class="col-lg-4 col-md-6"
                  data-aos="fade-up"
                  data-aos-delay="300"
                >
                  <div class="course-card">
                    <div class="course-image">
                      <img
                        src="assets/img/education/activities-3.webp"
                        alt="Practical German"
                        class="img-fluid"
                      />
                      <div class="badge new">Practical</div>
                      <div class="price-badge">PKR 40,000</div>
                    </div>
                    <div class="course-content">
                      <h3 class="fw-bold"><a href="#">Practical German</a></h3>
                      <p>
                        Essential communication skills for daily life,
                        workplace, and integration.
                      </p>
                      <a href="enroll.html" class="btn-course">Enroll Now</a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <!-- End swiper-wrapper -->

            <!-- Slider pagination (dots) -->
            <!-- <div class="swiper-pagination pt-5"></div> -->
          </div>

          <!-- ============================= -->
          <!-- German Courses Slider END -->
          <!-- ============================= -->
        </div>
      </section>
      <!----Our training approach Section -->

	   <section id="course-categories" class="course-categories section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Our Training Approach</h2>
            <p>A Structured Path to Language Mastery</p>
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row training-cards text-center">
            <div
              class="col-lg-3 col-md-6 mb-4"
              data-aos="fade-up"
              data-aos-delay="200"
            >
              <div class="card-color card-red">
                <div class="icon-box mb-3">
                  <i class="bi bi-clipboard-check"></i>
                </div>
                <h4>Evaluate</h4>
                <p>
                  We assess your current German level and define a clear target
                  aligned with your study, Ausbildung, or career pathway in
                  Germany.
                </p>
              </div>
            </div>

            <div
              class="col-lg-3 col-md-6 mb-4"
              data-aos="fade-up"
              data-aos-delay="300"
            >
              <div class="card-color card-blue">
                <div class="icon-box mb-3">
                  <i class="bi bi-building"></i>
                </div>
                <h4>Build</h4>
                <p>
                  Structured lessons strengthen grammar, vocabulary,
                  pronunciation, and communication foundations.
                </p>
              </div>
            </div>

            <div
              class="col-lg-3 col-md-6 mb-4"
              data-aos="fade-up"
              data-aos-delay="400"
            >
              <div class="card-color card-red">
                <div class="icon-box mb-3">
                  <i class="bi bi-people"></i>
                </div>
                <h4>Apply</h4>
                <p>
                  Role-plays, mock exams, interview simulations, and real-life
                  tasks build confidence and fluency.
                </p>
              </div>
            </div>

            <div
              class="col-lg-3 col-md-6 mb-4"
              data-aos="fade-up"
              data-aos-delay="500"
            >
              <div class="card-color card-blue">
                <div class="icon-box mb-3">
                  <i class="bi bi-trophy"></i>
                </div>
                <h4>Achieve</h4>
                <p>
                  Final evaluation and exam readiness help you move forward with
                  confidence and certified German proficiency.
                </p>
              </div>
            </div>
          </div>

      </div>

    </section>
     <!-- why train with us Section -->
    <section id="cta" class="cta section light-background">

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row align-items-center">

          <div class="col-lg-6" data-aos="fade-right" data-aos-delay="200">
           <div class="cta-content">

                            <h2>The CSL Advantage</h2>
							<p>Join thousands of successful students who achieved their Germany dreams with our expert guidance</p>

                            <div class="features-list">

                                <div class="feature-item aos-init aos-animate" data-aos="fade-up" data-aos-delay="300">
                                    <i class="bi bi-check-circle-fill"></i>
                                    <span>
                                        <span class="head_s  text_red">Structured Learning</span><br>
                                       <span class="fw-normal">Every student begins with a placement assessment and receives a clear roadmap.</span>
                                    </span>
                                </div>

                                <div class="feature-item aos-init aos-animate" data-aos="fade-up" data-aos-delay="350">
                                    <i class="bi bi-check-circle-fill"></i>
                                    <span>
                                        <span class="head_s text_red">Performance-Based Training</span><br>
                                        <span class="fw-normal">Speaking drills, role-plays, writing corrections, and mock exams.</span>
                                    </span>
                                </div>

                                <div class="feature-item aos-init aos-animate" data-aos="fade-up" data-aos-delay="400">
                                    <i class="bi bi-check-circle-fill"></i>
                                    <span>
                                        <span class="head_s text_red">Real-World Focus</span><br>
                                        <span class="fw-normal">Language aligned with study visas, job interviews, workplace communication, and exam
                                        success.</span>
                                    </span>
                                </div>

                                <div class="feature-item aos-init aos-animate" data-aos="fade-up" data-aos-delay="450">
                                    <i class="bi bi-check-circle-fill"></i>
                                    <span>
                                        <span class="head_s text_red">Continuous Evaluation</span><br>
                                        <span class="fw-normal">Weekly mock tests and feedback-driven improvement.</span>
                                    </span>
                                </div>

                                <div class="feature-item aos-init aos-animate" data-aos="fade-up" data-aos-delay="500">
                                    <i class="bi bi-check-circle-fill"></i>
                                    <span>
                                        <span class="head_s text_red">Hybrid Flexibility</span><br>
                                        <span class="fw-normal">On-campus and online learning options.</span>
                                    </span>
                                </div>

                            </div>

                            <div class="hero-buttons mt-4">
                                <a href="https://csl.casht.edu.pk/courses" class="btn btn-primary btn-blue csl_btn_mob_w_100">Explore Courses</a>
                            </div>

                        </div>
          </div>

          <div class="col-lg-6" data-aos="fade-left" data-aos-delay="300">
            <div class="cta-image">
              <img src="{{asset(path:'assets/img/education/courses-4.webp')}}" alt="Online Learning Platform" class="img-fluid">
             
            </div>
          </div>

        </div>

      </div>

    </section>
    <!-- Cta Section -->
	 <div id="cta-main" class="about-section pt-5">
            <div class="container">
                <div class="row align-items-center  csl_m_rr">


                    <div class="col-lg-6">
                        <div class="about-img-box rounded-4  overflow-hidden">
                            <img src="{{asset('assets/img/program/German-program-good-to-know.webp')}}" class="img-fluid"
                                alt="Dundee Removals Team at Work">
                        </div>
                    </div>


                    <div class="col-lg-6">
                        <div class="about-content">
                            <h2 class="about-title bold mb-4"><span class="blue">Good to Know!
								</span><br>
                                <span class="red">It’s More Than a Language Course</span>
                            </h2>
                            <p class="csl_text_border">
                                This program is part of a structured Germany pathway. From assessment to preparation and onward guidance, we support your journey with clarity and discipline.
                            </p>
                


                            <div class="hero-buttons justify-content-center mt-4">
                                <a href="#" target="_blank" class="btn btn-primary btn-blue w-100">
                                 Begin Your German Journey
                                </a>


                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    
    </main>
@endsection