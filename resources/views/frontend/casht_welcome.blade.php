@extends('frontend.layout.casht_master')
@section('title', 'CASHT | Center of Advanced Studies in Health & Technology')
@section('content')
<main class="main">
   {{-- HOME HERO SECTION --}}
   <section id="courses-hero" class="courses-hero section light-background">
      <div class="hero-content">
         <div class="container">
            <div class="row align-items-center">
               <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
                  <div class="hero-text">
                     <h2 class="top_welcome">Welcome to CASHT</h2>
                     <h1>Industry-Integrated Education System</h1>
                     <p class="csl_hero_subheading">
                        Connecting education with skills, workplaces, and global career pathways.
                     </p>
                     <div class="hero-buttons mt-4">
                        <a href="{{ url('#programs') }}" class="btn btn-primary">Explore Programs</a>
                        <a href="https://wa.me/923000729710" target="_blank"
                           class="btn btn-outline ">
                           Whatsapp
                        </a>
                     </div>
                  </div>
               </div>
               <div class="col-lg-6 csl_mob_hidden" data-aos="fade-up" data-aos-delay="200">
                  <div class="hero-image">
                     <div class="main-image  hero">
                        <img src="{{asset('assets/img/casht/demo.png')}}" alt="" class="img-fluid">
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </section>
   <section class="casht_home_intro py-5">
      <div class="container">
        


         <div class="row justify-content-center g-5 text-center">
            <!-- ===== Mission Card ===== -->
            <div class="col-lg-4 col-md-6">
               <div class="p-5 rounded-4 mission-card text-white h-100">
                  <!-- Icon -->
                  <div class="icon-circle mb-4">
                     <i class="bi bi-bullseye"></i>
                  </div>
                  <!-- Title -->
                  <h3 class="fw-bold mb-3">Our Mission</h3>
                  <!-- Text -->
                  <p class="mb-0">
                     Address skill shortages and unemployment.
                  </p>
               </div>
            </div>
            <!-- ===== Motto Card ===== -->
            <div class="col-lg-4 col-md-6">
               <div class="p-5 rounded-4 mission-card text-white h-100">
                  <div class="icon-circle mb-4">
                     <i class="bi bi-mic"></i>
                  </div>
                  <h3 class="fw-bold mb-3">Our Motto</h3>
                  <p class="mb-0">
                     Learn what matters,
                     learn by doing and
                     earn with dignity.
                  </p>
               </div>
            </div>
            <!-- ===== Approach Card ===== -->
            <div class="col-lg-4 col-md-6">
               <div class="p-5 rounded-4 mission-card text-white h-100">
                  <div class="icon-circle mb-4">
                     <i class="bi bi-arrow-repeat"></i>
                  </div>
                  <h3 class="fw-bold mb-3">Our Approach</h3>
                  <p class="mb-0">
                     Industry collaboration and work-based learning.
                  </p>
               </div>
            </div>
         </div>
         <!-- Cards -->
         <div class="row g-4 justify-content-center" style="display: none;">
            <!-- Learners -->
            <div class="col-md-4 col-lg-4">
               <div class="casht_intro_card text-center">
                  <div class="casht_intro_icon mb-3">
                     <i class="bi bi-mortarboard-fill"></i>
                  </div>
                  <div class="casht_card_title mb-2">
                     For Learners
                  </div>
                  <p class="casht_card_text">
                     Start your learning and career journey.
                  </p>
                  <a href="#" class="btn-blue mt-2">
                     Explore Programs
                  </a>
               </div>
            </div>
            <!-- Employers -->
            <div class="col-md-4 col-lg-4">
               <div class="casht_intro_card text-center">
                  <div class="casht_intro_icon mb-3">
                     <i class="bi bi-briefcase-fill"></i>
                  </div>
                  <div class="casht_card_title mb-2">
                     For Employers
                  </div>
                  <p class="casht_card_text">
                     Hire skilled talent and strengthen your workforce.
                  </p>
                  <a href="#" class="btn-blue mt-2">
                     Hire Talent
                  </a>
               </div>
            </div>
            <!-- Partners -->
            <div class="col-md-4 col-lg-4">
               <div class="casht_intro_card text-center">
                  <div class="casht_intro_icon mb-3">
                     <i class="bi bi-person-plus-fill"></i>
                  </div>
                  <div class="casht_card_title mb-2">
                     For Partners
                  </div>
                  <p class="casht_card_text">
                     Collaborate on education, training, and global pathways
                  </p>
                  <a href="#" class="btn-blue mt-2">
                     Partner With CASHT
                  </a>
               </div>
            </div>
         </div>
      </div>
   </section>

   {{-- COUNTER SECTION --}}
   <section class="py-5 light-background">

    <!-- Intro Text -->
         <div class="row justify-content-center text-center mb-5">
            <div class="col-lg-8">
               <div class=" section-title mb-0 pb-0">
                  <h2>Education That Works</h2>
               </div>
               <p>CASHT integrates academic education, professional training, language readiness, and global career pathways within a single system.</p>
            </div>
         </div>
      <div class="container text-center">
         <div class="row gy-4">

            <div class="col-6 col-md-3">
               <div class="stat-item">
                  <i class="bi bi-people-fill stat-icon"></i>
                  <h4 class="fw-bold">
                     <span class="purecounter"
                        data-purecounter-start="0"
                        data-purecounter-end="62000"
                        data-purecounter-duration="2">0</span>+
                  </h4>
                  <p class="mb-0">Professionals <br> Trained</p>
               </div>
            </div>

            <div class="col-6 col-md-3">
               <div class="stat-item">
                  <i class="bi bi-calendar2-check-fill stat-icon"></i>
                  <h4 class="fw-bold">
                     <span class="purecounter"
                        data-purecounter-start="0"
                        data-purecounter-end="20"
                        data-purecounter-duration="2">0</span>+
                  </h4>
                  <p class="mb-0">Years in <br>Workforce Development</p>
               </div>
            </div>

            <div class="col-6 col-md-3">
               <div class="stat-item">
                  <i class="bi bi-building-fill-gear stat-icon"></i>
                  <h4 class="fw-bold">
                     <span class="purecounter"
                        data-purecounter-start="0"
                        data-purecounter-end="50"
                        data-purecounter-duration="2">0</span>+
                  </h4>
                  <p class="mb-0">Industry <br>Collaborations</p>
               </div>
            </div>

            <div class="col-6 col-md-3">
               <div class="stat-item">
                  <i class="bi bi-journal-bookmark-fill stat-icon"></i>
                  <h4 class="fw-bold">
                     <span class="purecounter"
                        data-purecounter-start="0"
                        data-purecounter-end="100"
                        data-purecounter-duration="2">0</span>+
                  </h4>
                  <p class="mb-0">Programs & <br> Courses</p>
               </div>
            </div>

         </div>
      </div>
   </section>
   <!-- Schools Section -->
   <section id="schools" class="testimonials section ">
      <div class="container section-title" data-aos="fade-up">
         <h2>Schools & Institutes</h2>
         <p>Explore our academic schools and institutes offering specialized programs</p>
      </div>
      <div class="container" data-aos="fade-up" data-aos-delay="100">
         <div class="swiper schools-slider init-swiper">
            <!-- Swiper Config -->
            <script type="application/json" class="swiper-config">
               {
                  "loop": true,
                  "speed": 600,
                  "autoplay": {
                     "delay": 6000
                  },
                  "slidesPerView": 1,
                  "spaceBetween": 30,
                  "pagination": {
                     "el": ".swiper-pagination",
                     "clickable": true
                  },
                  "breakpoints": {
                     "768": {
                        "slidesPerView": 2
                     },
                     "992": {
                        "slidesPerView": 3
                     }
                  }
               }
            </script>
            <div class="swiper-wrapper">
               <!-- CIHT -->
               <div class="swiper-slide">
                  <div class="school-card">
                     <img src="{{ asset('assets/img/casht/2.webp') }}" class="img-fluid mb-3 rounded">
                     <h4 class="fw-bold">Institute of Health & Technology</h4>
                     <p>Degree and diploma programs aligned with industry standards.</p>
                     <a href="{{ url('/page/institute-of-health-technology') }}" class="btn-link-arrow">Visit CIHT <i class="bi bi-arrow-right"></i></a>
                  </div>
               </div>
               <!-- CSMT -->
               <div class="swiper-slide">
                  <div class="school-card">
                     <img src="{{ asset('assets/img/casht/5.webp') }}" class="img-fluid mb-3 rounded">
                     <h4 class="fw-bold">School of Medical Technologies</h4>
                     <p>Professional HSSC level programs focused on healthcare competence.</p>
                     <a href="{{ url('/page/school-of-medical-technologies') }}" class="btn-link-arrow">Visit CSMT <i class="bi bi-arrow-right"></i></a>
                  </div>
               </div>
               <!-- CSL -->
               <div class="swiper-slide">
                  <div class="school-card">
                     <img src="{{ asset('assets/img/casht/4.webp') }}" class="img-fluid mb-3 rounded">
                     <h4 class="fw-bold">School of <br>Languages</h4>
                     <p>Language proficiency programs supporting academic readiness.</p>
                     <a href="{{ url('https://csl.casht.edu.pk/') }}" class="btn-link-arrow">Visit CSL <i class="bi bi-arrow-right"></i></a>
                  </div>
               </div>
               <!-- CSS -->
               <div class="swiper-slide">
                  <div class="school-card">
                     <img src="{{ asset('assets/img/casht/3.webp') }}" class="img-fluid mb-3 rounded">
                     <h4 class="fw-bold">School of <br>Skills</h4>
                     <p>Professional and workforce development programs aligned with employer demand.</p>
                     <a href="{{ url('/page/school-of-skills') }}" class="btn-link-arrow">Visit CSS <i class="bi bi-arrow-right"></i></a>
                  </div>
               </div>
               <!-- CIRI -->
               <div class="swiper-slide">
                  <div class="school-card">
                     <img src="{{ asset('assets/img/casht/5.webp') }}" class="img-fluid mb-3 rounded">
                     <h4 class="fw-bold">Institute of Research & Innovation</h4>
                     <p>Research facilitation, collaboration, and capacity-building initiatives.</p>
                     <a href="{{ url('/page/institute-of-research-innovation') }}" class="btn-link-arrow">Visit CIRI <i class="bi bi-arrow-right"></i></a>
                  </div>
               </div>
               <!-- CICE -->
               <div class="swiper-slide">
                  <div class="school-card">
                     <img src="{{ asset('assets/img/casht/1.webp') }}" class="img-fluid mb-3 rounded">
                     <h4 class="fw-bold">International Career Exchange</h4>
                     <p>Structured global study and workforce mobility pathways.</p>
                     <a href="{{ url('/page/international-career-exchange') }}" class="btn-link-arrow">Visit CICE <i class="bi bi-arrow-right"></i></a>
                  </div>
               </div>
            </div>
            <div class="swiper-pagination"></div>
         </div>
      </div>
   </section>
   <section class="leadership-section section light-background">
      <div class="container">
         <div class="row align-items-start g-3">

            <!-- LEFT: Image — fixed height, never grows -->
            <div class="col-lg-4 col-md-5">
               <div class="leadership-img-wrapper">
                  <img src="{{ asset('assets/img/home/founder-profile.webp') }}"
                     class="leadership-img"
                     alt="Dr Tayyab H Malik">
                  <div class="leader-overlay">
                     <h5 class="leader-name">Dr. Tayyab H. Malik</h5>
                     <p class="leader-role">Founder & CEO – CASHT</p>
                  </div>
               </div>
            </div>

            <!-- RIGHT: Panel — expands independently on Read More -->
            <div class="col-lg-8 col-md-7">
               <div class="leader-panel">

                  <h6 class="leader-section-title">LEADERSHIP MESSAGE</h6>

                  <div class="leader-message" id="leaderMessage">
                     <p>
                        Across systems and economies, a persistent gap remains between learning and livelihood.
                        Graduates earn qualifications but often lack practical competence. Industries demand
                        skilled professionals yet struggle to find job-ready candidates. When education
                        operates in isolation from workforce realities, talent remains underutilized and
                        the transition from learning to earning becomes inefficient.
                     </p>
                     <p>CASHT was established to address this structural divide.</p>
                     <p>
                        We believe education must align with economic and social realities. Skills must
                        translate into employability. Knowledge must enable mobility. Our model integrates
                        industry collaboration, structured learning pathways, and performance-driven training
                        to deliver measurable outcomes—competence, adaptability, and global competitiveness.
                     </p>
                     <p>
                        Whether through workforce development initiatives, industry-integrated programs,
                        language education, or international mobility pathways, our objective remains clear:
                        remove barriers and unlock human potential.
                     </p>
                  </div>

                  <button class="btn-link-arrow read-toggle mt-3 mb-3" id="readToggle">
                     &rarr; Read Full Message
                  </button>

                  <blockquote class="leader-quote">
                     <strong>The future belongs to those who are prepared, <br>skilled, and globally competent. <br>
                        <span class="text_red"> Our responsibility is to build that readiness.</span></strong>
                  </blockquote>

               </div>
            </div>

         </div>
      </div>
   </section>




   <section id="programs" class="py-5 ">
      <div class="container section-title" data-aos="fade-up">
         <h2>Programs & Pathways</h2>
         <p>Programs that prepare you. Pathways that take you forward.</p>
      </div>



      <div class="container programs-pathways">

         <!-- Tabs -->
         <ul class="nav nav-tabs border-0 programs-tab-nav" id="programTabs" role="tablist">
            <li class="nav-item" role="presentation">
               <button class="nav-link active" id="academic-tab" data-bs-toggle="tab" data-bs-target="#academic" type="button" role="tab">
                  <i class="bi bi-mortarboard-fill"></i> Academic Programs
               </button>
            </li>
            <li class="nav-item" role="presentation">
               <button class="nav-link" id="language-tab" data-bs-toggle="tab" data-bs-target="#language" type="button" role="tab">
                  <i class="bi bi-translate"></i> Language Programs
               </button>
            </li>
            <li class="nav-item" role="presentation">
               <button class="nav-link" id="skills-tab" data-bs-toggle="tab" data-bs-target="#skills" type="button" role="tab">
                  <i class="bi bi-patch-check-fill"></i> Skills & Certifications
               </button>
            </li>
            <li class="nav-item" role="presentation">
               <button class="nav-link" id="global-tab" data-bs-toggle="tab" data-bs-target="#global" type="button" role="tab">
                  <i class="bi bi-globe2"></i> Global Pathways
               </button>
            </li>
         </ul>

         <!-- Tab Content -->
         <div class="tab-content programs-tab-content" id="programTabsContent">

            <!-- Academic Programs -->
            <div class="tab-pane fade show active" id="academic" role="tabpanel">
               <div class="row g-4">

                  <!-- Degree Programs -->
                  <div class="col-md-6">
                     <h6 class="programs-col-heading"><i class="bi bi-award-fill"></i> Degree Programs</h6>
                     <ul class="programs-list">
                        <li><i class="bi bi-caret-right-fill"></i> Doctor of Physical Therapy (DPT)</li>
                        <li><i class="bi bi-caret-right-fill"></i> BS Medical Laboratory Technology (MLT)</li>
                        <li><i class="bi bi-caret-right-fill"></i> BS Radiography & Imaging Technology (RIT)</li>
                        <li><i class="bi bi-caret-right-fill"></i> BS Human Nutrition & Dietetics (HND)</li>
                        <li><i class="bi bi-caret-right-fill"></i> BS Computer Science (BSCS)</li>
                     </ul>
                     <div class="programs-tab-footer">
                        <a href="{{ url('/page/degree-diploma') }}" class="btn-link-arrow">Explore Degree Programs <i class="bi bi-chevron-right"></i></a>
                     </div>
                  </div>

                  <!-- Intermediate Programs -->
                  <div class="col-md-6">
                     <h6 class="programs-col-heading"><i class="bi bi-book-fill"></i> Intermediate Programs</h6>
                     <ul class="programs-list">
                        <li><i class="bi bi-caret-right-fill"></i> HSSC Medical Laboratory Technology</li>
                        <li><i class="bi bi-caret-right-fill"></i> HSSC Medical Imaging Technology</li>
                        <li><i class="bi bi-caret-right-fill"></i> HSSC Operation Theatre Technology</li>
                        <li><i class="bi bi-caret-right-fill"></i> HSSC Physiotherapy Technology</li>
                        <li><i class="bi bi-caret-right-fill"></i> HSSC Nursing Techniques</li>
                     </ul>
                     <div class="programs-tab-footer">
                        <a href="{{ url('/page/professional-hssc') }}" class="btn-link-arrow">Explore Intermediate Programs <i class="bi bi-chevron-right"></i></a>
                     </div>
                  </div>

               </div>
            </div>

            <!-- Language Programs -->
            <div class="tab-pane fade" id="language" role="tabpanel">
               <ul class="programs-list">
                  <li><i class="bi bi-caret-right-fill"></i> German Language</li>
                  <li><i class="bi bi-caret-right-fill"></i> English Language & Communication</li>
                  <li><i class="bi bi-caret-right-fill"></i> Japanese Language</li>
                  <li><i class="bi bi-caret-right-fill"></i> IELTS Preparation</li>
                  <li><i class="bi bi-caret-right-fill"></i> Arabic Language</li>
                  <li><i class="bi bi-caret-right-fill"></i> Korean Language</li>
               </ul>
               <div class="programs-tab-footer">
                  <a href="{{ url('https://csl.casht.edu.pk/programs') }}" class="btn-link-arrow">Explore Language Programs <i class="bi bi-chevron-right"></i></a>
               </div>
            </div>

            <!-- Skills & Certifications -->
            <div class="tab-pane fade" id="skills" role="tabpanel">
               <ul class="programs-list">
                  <li><i class="bi bi-caret-right-fill"></i> Computer & IT</li>
                  <li><i class="bi bi-caret-right-fill"></i> Digital Media & Marketing</li>
                  <li><i class="bi bi-caret-right-fill"></i> Freelancing</li>
                  <li><i class="bi bi-caret-right-fill"></i> AI & Emerging Technologies</li>
                  <li><i class="bi bi-caret-right-fill"></i> Healthcare Support</li>
                  <li><i class="bi bi-caret-right-fill"></i> Safety & Compliance</li>
                  <li><i class="bi bi-caret-right-fill"></i> Technical & Vocational</li>
                  <li><i class="bi bi-caret-right-fill"></i> Career & Job Readiness</li>
               </ul>
               <div class="programs-tab-footer">
                  <a href="{{ url('/page/skills-certifications') }}" class="btn-link-arrow">Explore Skills Programs <i class="bi bi-chevron-right"></i></a>
               </div>
            </div>

            <!-- Global Pathways -->
            <div class="tab-pane fade" id="global" role="tabpanel">
               <ul class="programs-list">
                  <li><i class="bi bi-caret-right-fill"></i> Germany (Study | Ausbildung | Jobs)</li>
                  <li><i class="bi bi-caret-right-fill"></i> Japan (Study | TITP | SSW)</li>
                  <li><i class="bi bi-caret-right-fill"></i> Korea (EPS | Study)</li>
                  <li><i class="bi bi-caret-right-fill"></i> Finland (Study | Work)</li>
                  <li><i class="bi bi-caret-right-fill"></i> Europe (Study | Research | Healthcare)</li>
                  <li><i class="bi bi-caret-right-fill"></i> USA (Study | Research | Healthcare)</li>
                  <li><i class="bi bi-caret-right-fill"></i> China (Study | Research)</li>
                  <li><i class="bi bi-caret-right-fill"></i> Scholarship Pathways (MS / PhD)</li>
               </ul>
               <div class="programs-tab-footer">
                  <a href="{{ url('/page/global-pathways') }}" class="btn-link-arrow">Explore Global Pathways <i class="bi bi-chevron-right"></i></a>
               </div>
            </div>

         </div><!-- /tab-content -->
      </div>
   </section>





   @if(isset($gallery) && $gallery)
   @php
   $lia_slides = array_filter([
   $gallery->slide1 ?: null,
   $gallery->slide2 ?: null,
   $gallery->slide3 ?: null,
   ]);
   $lia_slides = array_values($lia_slides);
   @endphp

   @if(count($lia_slides) > 0)
   <section class="lia-section">
      <div class="container section-title" data-aos="fade-up">
         <h2>Learning in Action</h2>
         <p>At CASHT, learning goes beyond classrooms. Our programs combine practical training,
            real-world exposure, and applied learning to prepare students for professional environments.
         </p>
      </div>
      <div class="container">

         <div class="lia-carousel" id="liaCarousel">
            @foreach($lia_slides as $slideIndex => $images)
            @php usort($images, fn($a, $b) => ($a['sort_order'] ?? 0) <=> ($b['sort_order'] ?? 0)); @endphp
               <div class="lia-slide {{ $slideIndex === 0 ? 'active' : '' }}">
                  <div class="lia-grid">
                     @foreach($images as $image)
                     <div class="lia-cell">
                        <img src="{{ asset('storage/' . $image['src']) }}"
                           alt="{{ $image['alt'] ?? 'Gallery image' }}"
                           loading="lazy" />
                     </div>
                     @endforeach
                  </div>
               </div>
               @endforeach
         </div>

         <div class="lia-dots">
            @foreach($lia_slides as $i => $_)
            <button class="lia-dot {{ $i === 0 ? 'active' : '' }}"
               data-index="{{ $i }}"
               aria-label="Slide {{ $i + 1 }}">
            </button>
            @endforeach
         </div>

      </div>
   </section>

   <script>
      (function() {
         const slides = document.querySelectorAll('#liaCarousel .lia-slide');
         const dots = document.querySelectorAll('.lia-dot');
         let current = 0;
         let timer = null;

         function goToSlide(next) {
            if (next === current) return;
            slides[current].classList.add('fade-out');
            dots[current].classList.remove('active');
            setTimeout(function() {
               slides[current].classList.remove('active', 'fade-out');
               current = next;
               slides[current].classList.add('active');
               dots[current].classList.add('active');
            }, 600);
         }

         function nextSlide() {
            goToSlide((current + 1) % slides.length);
         }

         function startAutoplay() {
            timer = setInterval(nextSlide, 4000);
         }

         function stopAutoplay() {
            clearInterval(timer);
         }

         dots.forEach(function(dot, i) {
            dot.addEventListener('click', function() {
               stopAutoplay();
               goToSlide(i);
               startAutoplay();
            });
         });

         var carousel = document.getElementById('liaCarousel');
         carousel.addEventListener('mouseenter', stopAutoplay);
         carousel.addEventListener('mouseleave', startAutoplay);

         startAutoplay();
      })();
   </script>
   @endif
   @endif


   <section id="casht-advantage" class="casht-advantage section">

      <div class="container advantage-title" data-aos="fade-up">
         <span class="advantage-eyebrow">Why CASHT</span>
         <h2>The CASHT Advantage</h2>
         <p>How we prepare talent and connect education to opportunity.</p>
      </div>

      <div class="container" data-aos="fade-up" data-aos-delay="100">
         <div class="row g-4">

            <div class="col-lg-4 col-md-6" data-aos="zoom-in" data-aos-delay="100">
               <div class="advantage-card is-dark">
                  <div class="advantage-icon"><i class="bi bi-briefcase-fill"></i></div>
                  <h5>Work-Based Learning</h5>
                  <span class="advantage-divider"></span>
                  <p>Practical training through real workplace exposure.</p>
               </div>
            </div>

            <div class="col-lg-4 col-md-6" data-aos="zoom-in" data-aos-delay="200">
               <div class="advantage-card is-light">
                  <div class="advantage-icon"><i class="bi bi-building-fill-check"></i></div>
                  <h5>Employer-Aligned Programs</h5>
                  <span class="advantage-divider"></span>
                  <p>Programs developed around industry and employer needs.</p>
               </div>
            </div>

            <div class="col-lg-4 col-md-6" data-aos="zoom-in" data-aos-delay="300">
               <div class="advantage-card is-dark">
                  <div class="advantage-icon"><i class="bi bi-book-fill"></i></div>
                  <h5>Future-Ready Curriculum</h5>
                  <span class="advantage-divider"></span>
                  <p>Skills aligned with changing careers and technologies.</p>
               </div>
            </div>

            <div class="col-lg-4 col-md-6" data-aos="zoom-in" data-aos-delay="100">
               <div class="advantage-card is-light">
                  <div class="advantage-icon"><i class="bi bi-signpost-split-fill"></i></div>
                  <h5>Integrated Career Pathways</h5>
                  <span class="advantage-divider"></span>
                  <p>Structured routes connecting education with employment.</p>
               </div>
            </div>

            <div class="col-lg-4 col-md-6" data-aos="zoom-in" data-aos-delay="200">
               <div class="advantage-card is-dark">
                  <div class="advantage-icon"><i class="bi bi-globe-americas"></i></div>
                  <h5>Global Mobility Readiness</h5>
                  <span class="advantage-divider"></span>
                  <p>Language and professional preparation for international careers.</p>
               </div>
            </div>

            <div class="col-lg-4 col-md-6" data-aos="zoom-in" data-aos-delay="300">
               <div class="advantage-card is-light">
                  <div class="advantage-icon"><i class="bi bi-bullseye"></i></div>
                  <h5>Outcome-Driven Approach</h5>
                  <span class="advantage-divider"></span>
                  <p>Education focused on competence and measurable results.</p>
               </div>
            </div>

         </div>
      </div>

   </section>



   <section class="sp-section">
      <div class="container section-title" data-aos="fade-up">
         <h2>Strategic Partnerships</h2>
         <p class="sp-desc">
            CASHT collaborates with institutions and industry to develop talent, deliver training, and create global opportunities.
         </p>
      </div>
      <div class="container">
         <!-- Partner Type Cards -->
         <div class="row sp-cards-row justify-content-center mb-2">

            <!-- Industry Collaborations -->
            <div class="col-12 col-md-4">
               <div class="sp-card">
                  <div class="sp-card__icon">
                     <i class="bi bi-gear-wide-connected"></i>
                  </div>
                  <h3 class="sp-card__title">Industry Collaborations</h3>
                  <p class="sp-card__text">
                     Work with CASHT to design training programs, align skills with industry needs, and build a future-ready workforce.
                  </p>

                  <a href="{{ url('/page/industry-collaborations') }}" class="sp-btn">
                     Collaborate With Us
                  </a>

               </div>
            </div>

            <!-- Institutional Partnerships -->
            <div class="col-12 col-md-4">
               <div class="sp-card">
                  <div class="sp-card__icon">
                     <i class="bi bi-bank2"></i>
                  </div>
                  <h3 class="sp-card__title">Institutional Partnerships</h3>
                  <p class="sp-card__text">
                     Partner on education, research, and international pathways to create impactful and scalable programs.
                  </p>
                  <a href="{{ url('/page/institutional-partnerships') }}" class="sp-btn">
                     Partner With CASHT
                  </a>

               </div>
            </div>

            <!-- Talent Solutions -->
            <div class="col-12 col-md-4">
               <div class="sp-card">
                  <div class="sp-card__icon">
                     <i class="bi bi-people-fill"></i>
                  </div>
                  <h3 class="sp-card__title">Talent Solutions</h3>
                  <p class="sp-card__text">
                     Access trained, job-ready professionals prepared to contribute to your organization <br>from day one.
                  </p>
                  <a href="{{ url('/page/talent-solutions') }}" class="sp-btn">
                     Hire Talent
                  </a>

               </div>
            </div>

         </div>
         <!-- /cards row -->
         <!-- Trusted Partners Marquee -->
         <div class="text-center sp-trusted-label mt-5">Trusted by Leading Organizations</div>


         @if(isset($partners) && $partners->isNotEmpty())
         <div class="sp-marquee-wrap">
            <div class="sp-marquee-track">

               {{-- Set 1 --}}
               @foreach($partners as $partner)
               <div class="sp-logo-item">
                  <img src="{{ $partner->logo_url }}"
                     alt="{{ $partner->title }}"
                     style="width:120px;height:120px;object-fit:contain;">
               </div>
               @endforeach

               {{-- Set 2 — duplicate for seamless loop --}}
               @foreach($partners as $partner)
               <div class="sp-logo-item">
                  <img src="{{ $partner->logo_url }}"
                     alt="{{ $partner->title }}"
                     style="width:120px;height:120px;object-fit:contain;">
               </div>
               @endforeach

            </div>
         </div>
         @endif
         <!-- /marquee -->
         <!-- CTA -->
         <div class="text-center">
            <a href="{{ url('/page/hire-talent') }}" class="sp-btn">
               Hire Talent
            </a>

            <a href="{{ url('/page/partner-with-casht') }}" class="sp-btn">
               Partner with CASHT
            </a>
         </div>
      </div>
   </section>

   @if(isset($latestBlogs) && $latestBlogs->isNotEmpty())
   @php
   $featured = $latestBlogs->get(0);
   $second = $latestBlogs->get(1);
   $third = $latestBlogs->get(2);
   @endphp

   <section class="news-section">

      <div class="container section-title" data-aos="fade-up">
         <h2>Latest Insights</h2>
         <p class="sp-desc">
            Stay up-to-date with articles, expert commentary, and the latest industry news.
         </p>
      </div>

      <div class="container">

         <!-- News Layout -->
         <div class="row news-row g-3">

            <!-- LEFT: Featured Card (70%) -->
            <div class="col-12 col-md-8">
               <div class="news-card h-100">
                  <div class="news-card__thumb" style="height: 420px;">
                     <img src="{{ $featured->feature_image_url }}" alt="{{ $featured->title }}" />
                     @if($featured->blog_category)
                     <span class="news-card__badge">{{ $featured->blog_category->title }}</span>
                     @endif
                  </div>
                  <div class="news-card__body">
                     <div class="news-card__meta">
                        <span>
                           <i class="bi bi-calendar3"></i>
                           {{ ($featured->published_at ?? $featured->created_at)->format('F d, Y') }}
                        </span>
                     </div>
                     <h3 class="news-card__title" style="font-size: 1.15rem;">
                        {{ $featured->title }}
                     </h3>
                     <p class="news-card__excerpt">
                        {{ Str::limit($featured->short_desp, 180) }}
                     </p>
                     <a href="{{ url('blog', $featured->slug) }}" class="news-card__link">
                        Read More <i class="bi bi-arrow-right"></i>
                     </a>
                  </div>
               </div>
            </div>

            <!-- RIGHT: Two stacked cards (30%) -->
            <div class="col-12 col-md-4 d-flex flex-column gap-3">

               @if($second)
               <!-- Card 2 -->
               <div class="news-card flex-fill">
                  <div class="news-card__thumb" style="height: 140px;">
                     <img src="{{ $second->feature_image_url }}" alt="{{ $second->title }}" />
                     @if($second->blog_category)
                     <span class="news-card__badge">{{ $second->blog_category->title }}</span>
                     @endif
                  </div>
                  <div class="news-card__body">
                     <div class="news-card__meta">
                        <span>
                           <i class="bi bi-calendar3"></i>
                           {{ ($second->published_at ?? $second->created_at)->format('F d, Y') }}
                        </span>
                     </div>
                     <h3 class="news-card__title" style="font-size: .9rem;">
                        {{ $second->title }}
                     </h3>
                     <a href="{{ url('blog', $second->slug) }}" class="news-card__link">
                        Read More <i class="bi bi-arrow-right"></i>
                     </a>
                  </div>
               </div>
               @endif

               @if($third)
               <!-- Card 3 -->
               <div class="news-card flex-fill">
                  <div class="news-card__thumb" style="height: 140px;">
                     <img src="{{ $third->feature_image_url }}" alt="{{ $third->title }}" />
                     @if($third->blog_category)
                     <span class="news-card__badge">{{ $third->blog_category->title }}</span>
                     @endif
                  </div>
                  <div class="news-card__body">
                     <div class="news-card__meta">
                        <span>
                           <i class="bi bi-calendar3"></i>
                           {{ ($third->published_at ?? $third->created_at)->format('F d, Y') }}
                        </span>
                     </div>
                     <h3 class="news-card__title" style="font-size: .9rem;">
                        {{ $third->title }}
                     </h3>
                     <a href="{{ url('blog', $third->slug) }}" class="news-card__link">
                        Read More <i class="bi bi-arrow-right"></i>
                     </a>
                  </div>
               </div>
               @endif

            </div><!-- /right col -->

         </div><!-- /row -->

         <!-- All News button: bottom center -->
         <div class="text-center mt-4">
            <a href="{{ route('blogs') }}" class="news-btn">
               All News <i class="bi bi-arrow-right"></i>
            </a>
         </div>

      </div>
   </section>
   @endif


   <section class="ea-section">
      <div class="container">

         <!-- Section heading -->
         <div class="text-center mb-4">
            <h2 class="ea-section-title">Events &amp; Announcements</h2>
            <p class="ea-section-sub">
               Stay informed about upcoming CASHT events, deadlines, and important updates.
            </p>
            <div class="ea-divider"></div>
         </div>

         <div class="row g-4">

            <!-- ══ EVENTS COLUMN (70%) ══ -->
            {{-- ================================================================
     Replace the static events col-12 col-lg-8 div in your homepage
     ================================================================ --}}

            <div class="col-12 col-lg-8">
               <div class="ea-panel h-100">

                  <div class="ea-panel__header ea-panel__header--events">
                     <h3 class="ea-panel__heading">
                        <i class="bi bi-calendar-event-fill"></i> Upcoming Events
                     </h3>
                     <a href="{{ route('events.frontend.index') }}" class="ea-panel__view-all">
                        View All <i class="bi bi-arrow-right"></i>
                     </a>
                  </div>

                  <div class="ea-panel__body">

                     @if($upcomingEvents->isNotEmpty())

                     {{-- Featured Event (first/latest) --}}
                     @php $featured = $upcomingEvents->first(); @endphp
                     <a href="{{ route('events.frontend.show', $featured->slug) }}" class="ea-event ea-event--featured">
                        <div class="ea-event__featured-img">
                           <img src="{{ $featured->hero_image_url }}" alt="{{ $featured->title }}" />
                           <span class="ea-event__featured-badge">Featured</span>
                           @if($featured->event_date)
                           <div class="ea-event__featured-date">
                              <span class="ea-event__day">{{ $featured->event_date->format('d') }}</span>
                              <span class="ea-event__month">{{ $featured->event_date->format('M') }}</span>
                           </div>
                           @endif
                        </div>
                        <div class="ea-event__featured-body">
                           @if($featured->event_category)
                           <span class="ea-event__tag">{{ $featured->event_category->title }}</span>
                           @endif
                           <div class="ea-event__featured-title">{{ $featured->title }}</div>
                           @if($featured->tagline)
                           <p class="ea-event__featured-desc">{{ $featured->tagline }}</p>
                           @elseif($featured->desp)
                           <p class="ea-event__featured-desc">{{ Str::limit($featured->desp, 150) }}</p>
                           @endif
                           <div class="ea-event__meta">
                              @if($featured->event_time)
                              <span><i class="bi bi-clock"></i> {{ $featured->event_time }}</span>
                              @endif
                              @if($featured->venue)
                              <span><i class="bi bi-geo-alt"></i> {{ $featured->venue }}</span>
                              @endif
                           </div>
                        </div>
                     </a>

                     {{-- Regular Events (2nd, 3rd, 4th) --}}
                     @foreach($upcomingEvents->skip(1)->take(3) as $event)
                     <a href="{{ route('events.frontend.show', $event->slug) }}" class="ea-event ea-event--thumb">
                        <div class="ea-event__thumb">
                           <img src="{{ $event->hero_image_url }}" alt="{{ $event->title }}" />
                           @if($event->event_date)
                           <div class="ea-event__thumb-date">
                              <span class="ea-event__day">{{ $event->event_date->format('d') }}</span>
                              <span class="ea-event__month">{{ $event->event_date->format('M') }}</span>
                           </div>
                           @endif
                        </div>
                        <div class="ea-event__content">
                           @if($event->event_category)
                           <span class="ea-event__tag">{{ $event->event_category->title }}</span>
                           @endif
                           <div class="ea-event__title">{{ $event->title }}</div>
                           <div class="ea-event__meta">
                              @if($event->event_time)
                              <span><i class="bi bi-clock"></i> {{ $event->event_time }}</span>
                              @endif
                              @if($event->venue)
                              <span><i class="bi bi-geo-alt"></i> {{ $event->venue }}</span>
                              @endif
                           </div>
                        </div>
                     </a>
                     @endforeach

                     @else
                     <div class="text-center py-5 text-muted">
                        <i class="bi bi-calendar-x fs-1 d-block mb-2"></i>
                        No upcoming events at the moment.
                     </div>
                     @endif

                  </div>

                  <div class="ea-panel__footer">
                     <a href="{{ route('events.frontend.index') }}" class="ea-panel__footer-btn">
                        <i class="bi bi-calendar3"></i> View Full Event Calendar
                        <i class="bi bi-arrow-right"></i>
                     </a>
                  </div>

               </div>
            </div>

            <!-- ══ ANNOUNCEMENTS COLUMN (30%) ══ -->
            <div class="col-12 col-lg-4">
               <div class="ea-announce-panel h-100">

                  <div class="ea-announce-panel__header">
                     <i class="bi bi-megaphone-fill"></i>
                     <span>Announcements</span>
                     <a href="{{ route('announcements.frontend.index') }}" class="ea-panel__view-all ms-auto">
                        View All <i class="bi bi-arrow-right"></i>
                     </a>
                  </div>

                  <div class="ea-announce-panel__body">

                     @forelse($announcements as $ann)
                     <a href="{{ $ann->cta_link ?? route('announcements.frontend.index') }}"
                        {{ $ann->cta_link ? 'target="_blank"' : '' }}
                        class="ea-ann-item">

                        {{-- Category as label --}}
                        @if($ann->announcement_category)
                        <span class="ea-ann-item__label ea-ann-item__label--info">
                           {{ $ann->announcement_category->title }}
                        </span>
                        @endif

                        <div class="ea-ann-item__title">{{ $ann->title }}</div>

                        <div class="ea-ann-item__footer">
                           <i class="bi bi-calendar3"></i>
                           <span>
                              {{ $ann->announcement_date
                            ? $ann->announcement_date->format('F d, Y')
                            : $ann->created_at->format('F d, Y') }}
                           </span>
                        </div>

                     </a>
                     @empty
                     <div class="text-center py-4 text-muted">
                        <i class="bi bi-megaphone fs-2 d-block mb-2"></i>
                        No announcements at the moment.
                     </div>
                     @endforelse

                  </div>

                  <div class="ea-announce-panel__footer">
                     <a href="{{ route('announcements.frontend.index') }}" class="ea-panel__footer-btn">
                        <i class="bi bi-bell"></i> All Announcements
                        <i class="bi bi-arrow-right"></i>
                     </a>
                  </div>

               </div>
            </div>

         </div>
      </div>
   </section>

   <section class="cta-section">
      <div class="cta-grid"></div>
      <div class="container position-relative" style="z-index:1;">
         <div class="cta-inner">

            <div class="cta-icon">
               <i class="bi bi-mortarboard-fill"></i>
            </div>

            <h2 class="cta-title">Start Your Journey at CASHT</h2>

            <p class="cta-desc">
               Explore programs, develop professional skills, and prepare for global opportunities.
            </p>

            <div class="cta-buttons">
               <a href="https://www.admissions.casht.edu.pk#" class="cta-btn-ghost"><i class="bi bi-pencil-square"></i> Apply Now</a>

               <a href="https://wa.me/923000729710" class="cta-btn-ghost"><i class="bi bi-chat-dots"></i> Talk to an Advisor</a>
            </div>

         </div>
      </div>
   </section>


   <section class="comm-section" style="display:none;">
      <div class="container">
         <div class="comm-inner">

            <!-- Left: Title + bullets -->
            <div class="comm-left">
               <h2 class="comm-title">Join the CASHT Community</h2>
               <ul class="comm-bullets">
                  <li><i class="bi bi-check-circle-fill"></i> Get latest scholarship alerts</li>
                  <li><i class="bi bi-check-circle-fill"></i> Stay updated on programs &amp; events</li>
                  <li><i class="bi bi-check-circle-fill"></i> Global career &amp; mobility opportunities</li>
               </ul>
            </div>

            <!-- Right: Form -->
            <div class="comm-right" id="commForm">
               <div class="comm-fields">
                  <input type="text" class="comm-input" placeholder="First Name *" required />
                  <input type="text" class="comm-input" placeholder="Last Name" />
                  <input type="email" class="comm-input" placeholder="Your Email *" required />
                  <button type="button" class="comm-btn" onclick="handleSubscribe()">Submit</button>
               </div>
            </div>

            <!-- Success (hidden) -->
            <div class="comm-success" id="commSuccess">
               <i class="bi bi-check-circle-fill"></i>
               <span>Thank you! You're subscribed.</span>
            </div>

         </div>
      </div>
   </section>





</main>
@endsection