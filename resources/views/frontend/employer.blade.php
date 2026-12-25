@extends('frontend.layout.casht_master')
@section('title', 'Employers — CASHT Talent Solutions')

@section('content')



  {{-- =====================================================================
  MAIN CONTENT
  ===================================================================== --}}
  <main class="main">


    {{-- ─── Hero ─────────────────────────────────────────────────────── --}}
    <section id="courses-hero" class="courses-hero section light-background">
      <div class="hero-content">
        <div class="container">
          <div class="row align-items-center">

            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
              <div class="hero-text">
                <h1>Access Trained, Job-Ready Talent</h1>
                <p class="csl_hero_subheading">
                  Build your workforce with trained, pre-vetted professionals
                  ready to contribute from day one.
                </p>
                <div class="hero-buttons mt-4">
                  <a href="#" class="btn btn-primary">
                    Inquiry Form
                  </a>
                  <a href="https://wa.me/923000729710" target="_blank" class="btn btn-outline">
                    Whatsapp
                  </a>
                </div>
              </div>
            </div>

            <div class="col-lg-6 csl_mob_hidden" data-aos="fade-up" data-aos-delay="200">
              <div class="hero-image">
                <div class="main-image hero">
                  <img src="{{ asset('assets/img/casht/employer_hero.webp') }}" alt="" class="img-fluid">
                </div>
              </div>
            </div>

          </div>
        </div>
      </div>
    </section>



    <section id="course-categories" class="course-categories section">
      <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="row g-4">

          {{-- Problem --}}
          <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12" data-aos="zoom-in" data-aos-delay="100">
            <div class="category-card category-tech">
              
              <div class="category-icon">
                <i class="bi bi-exclamation-triangle-fill"></i>
              </div>
              <h5>The Hiring Challenge</h5>
              <span class="course-count">
                Finding the right talent takes time and effort. International hiring adds further
                challenges with documentation, compliance, and onboarding.
              </span>
              <ul class="emp-ch-points mt-3">
                <li>
                  <div class="emp-ch-dot"><i class="bi bi-x"></i></div>
                  Time-consuming screening and hiring process
                </li>
                <li>
                  <div class="emp-ch-dot"><i class="bi bi-x"></i></div>
                  Tedious verification and credential checks
                </li>
                <li>
                  <div class="emp-ch-dot"><i class="bi bi-x"></i></div>
                  Complex international documents and compliance
                </li>
              </ul>
              <div class="emp-ch-image">
                <img src="{{ asset('assets/img/casht/Hiring_Challange.webp') }}" alt="Hiring Challenge" class="img-fluid">
              </div>
            </div>
          </div>

          {{-- Solution --}}
          <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12" data-aos="zoom-in" data-aos-delay="200">
            <div class="category-card category-tech">
              
              <div class="category-icon">
                <i class="bi bi-check-circle-fill"></i>
              </div>
              <h5>A Structured Workforce Solution</h5>
              <span class="course-count">
                CASHT combines sourcing, screening, and workforce preparation to deliver
                relevant, verified, and job-ready talent.
              </span>
              <ul class="emp-ch-points mt-3">
                <li>
                  <div class="emp-ch-dot"><i class="bi bi-check"></i></div>
                  Pre-trained and screened candidates
                </li>
                <li>
                  <div class="emp-ch-dot"><i class="bi bi-check"></i></div>
                  Language, skills and workplace readiness
                </li>
                <li>
                  <div class="emp-ch-dot"><i class="bi bi-check"></i></div>
                  Structured candidate pipelines
                </li>
              </ul>
              <div class="emp-ch-image">
                <img src="{{ asset('assets/img/casht/Structured_Workforce.webp') }}" alt="Workforce Solution"
                  class="img-fluid">
              </div>
            </div>
          </div>

        </div>
      </div>
    </section>
    {{-- ─── Why Partner ────────────────────────────────────────────────── --}}


    <section id="course-categories" class="course-categories section light-background">

      <div class="container section-title" data-aos="fade-up">
        <h2>Why Partner with CASHT</h2>
        <p>We are more than a recruitment agency. We are a workforce development partner.</p>
      </div>

      <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="row g-4">

          <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12" data-aos="zoom-in" data-aos-delay="100">
            <a href="#" class="category-card category-tech">
              <div class="category-icon"><i class="bi bi-people-fill"></i></div>
              <h5>Access the Right Talent</h5>
              <span class="course-count">We connect you with suitable candidates handpicked from trusted sourcing networks
                and training pipelines.</span>
            </a>
          </div>

          <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12" data-aos="zoom-in" data-aos-delay="200">
            <a href="#" class="category-card category-tech">
              <div class="category-icon"><i class="bi bi-patch-check"></i></div>
              <h5>Pre-Vetted Candidates</h5>
              <span class="course-count">We do not send random CVs. Our candidates are screened and credentials verified
                before being introduced to you.</span>
            </a>
          </div>

          <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12" data-aos="zoom-in" data-aos-delay="300">
            <a href="#" class="category-card category-tech">
              <div class="category-icon"><i class="bi bi-mortarboard-fill"></i></div>
              <h5>Workforce Preparation</h5>
              <span class="course-count">Our pre-placement training helps candidates integrate quickly into your work
                environment.</span>
            </a>
          </div>

          <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12" data-aos="zoom-in" data-aos-delay="400">
            <a href="#" class="category-card category-tech">
              <div class="category-icon"><i class="bi bi-globe2"></i></div>
              <h5>International Mobility Support</h5>
              <span class="course-count">Our experts simplify cross-border hiring, which often involves legal and
                logistical complexities.</span>
            </a>
          </div>

          <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12" data-aos="zoom-in" data-aos-delay="500">
            <a href="#" class="category-card category-tech">
              <div class="category-icon"><i class="bi bi-briefcase-fill"></i></div>
              <h5>Workforce Partnership</h5>
              <span class="course-count">We offer partnerships to build long-term talent pipelines aligned with your
                current and future workforce needs.</span>
            </a>
          </div>

          <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12" data-aos="zoom-in" data-aos-delay="600">
            <a href="#" class="category-card category-tech">
              <div class="category-icon"><i class="bi bi-headset"></i></div>
              <h5>Ongoing Support & Adaptability</h5>
              <span class="course-count">We provide continuous support and adapt to your changing hiring needs as your
                business evolves.</span>
            </a>
          </div>

        </div>
      </div>

    </section>



    {{-- ─── Talent Areas ───────────────────────────────────────────────── --}}
    <section class="emp-talent">

      <div class="container section-title" data-aos="fade-up">
        <h2>Talent Areas We Support</h2>
        <p>We support hiring across key sectors and workforce categories.</p>
      </div>

      <div class="container">
        <div class="emp-talent-grid" data-aos="fade-up" data-aos-delay="80">

          @php
            $talents = [
              ['img' => 'Elderly Care & Nursing.webp', 'label' => 'Elderly Care & Nursing'],
              ['img' => 'Doctors & Healthcare.webp', 'label' => 'Doctors & Healthcare Professionals'],
              ['img' => 'IT & Digital talent.webp', 'label' => 'IT & Digital Talent'],
              ['img' => 'Technical & Skilled Trades.webp', 'label' => 'Technical & Skilled Trades'],
              ['img' => 'Manufacturing & Construction.webp', 'label' => 'Manufacturing & Construction'],
              ['img' => 'Hospitality & Services.webp', 'label' => 'Hospitality & Services'],
              ['img' => 'Agriculture & Farming.webp', 'label' => 'Agriculture & Farming'],
              ['img' => 'Entry Level Workforce.webp', 'label' => 'Entry-Level Workforce'],
            ];
          @endphp

          @foreach ($talents as $t)
            <div class="emp-talent-card">
              <div class="emp-talent-img">
                <img src="{{ asset('assets/img/sectors/' . rawurlencode($t['img'])) }}" alt="{{ $t['label'] }}">
              </div>
              <h5>{{ $t['label'] }}</h5>
            </div>
          @endforeach

        </div>
      </div>
    </section>


    {{-- ─── Hiring Process ─────────────────────────────────────────────── --}}
    <section class="emp-process light-background">

      <div class="container section-title" data-aos="fade-up">
        <h2>How Our Hiring Process Works</h2>
        <p>A structured, transparent process designed to match the right talent with the right employer.</p>
      </div>

      <div class="container">
        <div class="emp-process-grid" data-aos="fade-up" data-aos-delay="80">

          <div class="emp-process-item">
            <div class="emp-process-left">
              <div class="emp-process-number">01</div>
              <div class="emp-process-line"></div>
            </div>
            <div class="emp-process-content">
              <div class="emp-process-icon"><i class="bi bi-file-earmark-text-fill"></i></div>
              <h4>Workforce Requirement</h4>
              <p>You share your hiring needs, role requirements, and expectations.</p>
            </div>
          </div>

          <div class="emp-process-item">
            <div class="emp-process-left">
              <div class="emp-process-number">02</div>
              <div class="emp-process-line"></div>
            </div>
            <div class="emp-process-content">
              <div class="emp-process-icon"><i class="bi bi-search"></i></div>
              <h4>Talent Identification</h4>
              <p>We source suitable candidates through our database, networks, and training pipelines.</p>
            </div>
          </div>

          <div class="emp-process-item">
            <div class="emp-process-left">
              <div class="emp-process-number">03</div>
              <div class="emp-process-line"></div>
            </div>
            <div class="emp-process-content">
              <div class="emp-process-icon"><i class="bi bi-funnel-fill"></i></div>
              <h4>Candidate Screening</h4>
              <p>We evaluate candidates and share shortlisted profiles for your review.</p>
            </div>
          </div>

          <div class="emp-process-item">
            <div class="emp-process-left">
              <div class="emp-process-number">04</div>
              <div class="emp-process-line"></div>
            </div>
            <div class="emp-process-content">
              <div class="emp-process-icon"><i class="bi bi-camera-video-fill"></i></div>
              <h4>Employer Interviews</h4>
              <p>You review profiles and conduct interviews with selected candidates.</p>
            </div>
          </div>

          <div class="emp-process-item">
            <div class="emp-process-left">
              <div class="emp-process-number">05</div>
              <div class="emp-process-line"></div>
            </div>
            <div class="emp-process-content">
              <div class="emp-process-icon"><i class="bi bi-shield-check"></i></div>
              <h4>Skills & Credential Verification</h4>
              <p>We verify qualifications, conduct assessments, and complete background checks as required.</p>
            </div>
          </div>

          <div class="emp-process-item">
            <div class="emp-process-left">
              <div class="emp-process-number">06</div>
              <div class="emp-process-line"></div>
            </div>
            <div class="emp-process-content">
              <div class="emp-process-icon"><i class="bi bi-person-workspace"></i></div>
              <h4>Pre-Placement Preparation</h4>
              <p>Selected candidates undergo role-specific training, language preparation, and workplace readiness.</p>
            </div>
          </div>

          <div class="emp-process-item last">
            <div class="emp-process-left">
              <div class="emp-process-number">07</div>
            </div>
            <div class="emp-process-content">
              <div class="emp-process-icon"><i class="bi bi-airplane-fill"></i></div>
              <h4>Hiring & Mobility Support</h4>
              <p>We support documentation, mobility coordination, and onboarding for international placements.</p>
            </div>
          </div>

        </div>
      </div>
    </section>



    <section id="course-categories" class="course-categories section">

      <div class="container section-title" data-aos="fade-up">
        <h2>Our Services</h2>
        <p>Comprehensive workforce solutions designed to meet your hiring needs.</p>
      </div>

      <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="row g-4">

          <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12" data-aos="zoom-in" data-aos-delay="100">
            <a href="#" class="category-card category-tech">
              <div class="emp-ch-image">
                <img src="{{ asset('assets/img/casht/International Recruitment.webp') }}" alt="International Recruitment"
                  class="img-fluid">
              </div>
              <h5>International Recruitment</h5>
              <span class="course-count">End-to-end support for sourcing and hiring talent across borders.</span>
            </a>
          </div>

          <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12" data-aos="zoom-in" data-aos-delay="200">
            <a href="#" class="category-card category-tech">
              <div class="emp-ch-image">
                <img src="{{ asset('assets/img/casht/Candidate Screening & Verification.webp') }}"
                  alt="Candidate Screening" class="img-fluid">
              </div>
              <h5>Candidate Screening & Verification</h5>
              <span class="course-count">Minimize hiring risk through profile evaluation, credential checks, and
                background verification.</span>
            </a>
          </div>

          <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12" data-aos="zoom-in" data-aos-delay="300">
            <a href="#" class="category-card category-tech">
              <div class="emp-ch-image">
                <img src="{{ asset('assets/img/casht/Workforce Preparation.webp') }}" alt="Workforce Preparation"
                  class="img-fluid">
              </div>
              <h5>Workforce Preparation</h5>
              <span class="course-count">Candidates aligned with your role requirements, including skills, language, and
                workplace readiness.</span>
            </a>
          </div>

          <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12" data-aos="zoom-in" data-aos-delay="400">
            <a href="#" class="category-card category-tech">
              <div class="emp-ch-image">
                <img src="{{ asset('assets/img/casht/Custom Talent Pipeline.webp') }}" alt="Custom Talent Pipeline"
                  class="img-fluid">
              </div>
              <h5>Custom Talent Pipeline</h5>
              <span class="course-count">Build a reliable, long-term supply of talent tailored to your current and future
                workforce needs.</span>
            </a>
          </div>

          <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12" data-aos="zoom-in" data-aos-delay="500">
            <a href="#" class="category-card category-tech">
              <div class="emp-ch-image">
                <img src="{{ asset('assets/img/casht/Remote Workforce Partnership.webp') }}"
                  alt="Remote Workforce Partnership" class="img-fluid">
              </div>
              <h5>Remote Workforce Partnership</h5>
              <span class="course-count">Build and manage a remote team with pre-qualified professionals aligned to your
                requirements.</span>
            </a>
          </div>

          <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12" data-aos="zoom-in" data-aos-delay="600">
            <a href="#" class="category-card category-tech">
              <div class="emp-ch-image">
                <img src="{{ asset('assets/img/casht/Consulting & Workforce Advisory.webp') }}"
                  alt="Consulting & Workforce Advisory" class="img-fluid">
              </div>
              <h5>Consulting & Workforce Advisory</h5>
              <span class="course-count">Plan and optimize your hiring strategy and workforce structure.</span>
            </a>
          </div>

        </div>
      </div>

    </section>




    <section class="emp-cta-section">
      <div class="container">
        <div class="emp-cta-inner">

          {{-- Left: Heading --}}
          <div class="emp-cta-left" data-aos="fade-right">
            <h2 class="emp-cta-heading">
              Let's Discuss Your<br>
              <span class="emp-cta-highlight">Hiring Needs</span>
            </h2>
            <p class="emp-cta-sub">
              Tell us what you're looking for, and our team
              will connect you with the right talent solutions.
            </p>
          </div>

          {{-- Right: Form --}}
          <div class="emp-cta-form-wrap" data-aos="fade-left">
            <form action="#" method="POST" class="emp-cta-form">
              @csrf

              <div class="emp-cta-row">
                <div class="emp-cta-field">
                  <label class="emp-cta-label">Full Name</label>
                  <div class="emp-cta-input-wrap">
                    <i class="bi bi-person emp-cta-icon"></i>
                    <input type="text" name="name" class="emp-cta-input" placeholder="Enter your full name" required>
                  </div>
                </div>
                <div class="emp-cta-field">
                  <label class="emp-cta-label">Work Email</label>
                  <div class="emp-cta-input-wrap">
                    <i class="bi bi-envelope emp-cta-icon"></i>
                    <input type="email" name="email" class="emp-cta-input" placeholder="Enter your work email" required>
                  </div>
                </div>
              </div>

              <div class="emp-cta-field">
                <label class="emp-cta-label">
                  Company
                  <span class="emp-cta-optional">(Optional)</span>
                </label>
                <div class="emp-cta-input-wrap">
                  <i class="bi bi-building emp-cta-icon"></i>
                  <input type="text" name="company" class="emp-cta-input" placeholder="Enter company name">
                </div>
              </div>

              <div class="emp-cta-field">
                <label class="emp-cta-label">Hiring Requirement / Message</label>
                <div class="emp-cta-input-wrap emp-cta-input-wrap--textarea">
                  <i class="bi bi-chat-left-text emp-cta-icon emp-cta-icon--top"></i>
                  <textarea name="message" class="emp-cta-input emp-cta-textarea"
                    placeholder="Tell us about your hiring needs, roles, skills, or any specific requirements..." rows="4"
                    required></textarea>
                </div>
              </div>

              <div class="emp-cta-actions">
                <button type="submit" class="emp-cta-btn-primary">
                  <i class="bi bi-send-fill me-2"></i> Drop a Message
                </button>
                <a href="https://wa.me/923409250555" target="_blank" class="emp-cta-btn-whatsapp">
                  <i class="bi bi-whatsapp me-2"></i> Start a Conversation
                </a>
              </div>

            </form>
          </div>

        </div>
      </div>
    </section>


    {{-- ─── Contact ─────────────────────────────────────────────────────── --}}
    <section class="emp-contact">

      <div class="container section-title" data-aos="fade-up">
        <h2>CASHT Talent Solutions</h2>
        <p>Connecting employers with job-ready, verified talent from Pakistan and beyond.</p>
      </div>

      <div class="container">

        {{-- Hero Contact Banner --}}
        <div class="emp-contact-banner" data-aos="fade-up" data-aos-delay="80">
          <div class="emp-contact-banner-img">
            <img src="{{ asset('assets/img/casht/get.webp') }}" alt="CASHT Talent Solutions Team">
          </div>
          <div class="emp-contact-banner-info">
            <p>Our dedicated talent solutions team is here for all your talent and workforce needs.</p>
            <div class="emp-contact-actions">
              <a href="mailto:talent@casht.edu.pk" class="emp-contact-btn email">
                <i class="bi bi-envelope-fill"></i> talent@casht.edu.pk
              </a>
              <a href="https://wa.me/923409250555" target="_blank" class="emp-contact-btn whatsapp">
                <i class="bi bi-whatsapp"></i> +92 340 9250555
              </a>
            </div>
          </div>
        </div>

        {{-- Office Desks --}}
        <div class="emp-contact-grid" data-aos="fade-up" data-aos-delay="120">

          <div class="emp-contact-card">
            <div class="emp-contact-card-head">
              <img src="https://flagcdn.com/w40/pk.png" alt="Pakistan Flag" class="emp-desk-flag">
              <div>
                <h5><strong>Asia Desk</strong> <span>(Pakistan)</span></h5>
              </div>
            </div>
            <p><i class="bi bi-geo-alt-fill"></i> B-85, Satellite Town, Rawalpindi, Pakistan</p>
            <a href="https://wa.me/923409250555" target="_blank">
              <i class="bi bi-telephone-fill"></i> +92 340 9250555
            </a>
          </div>

          <div class="emp-contact-card">
            <div class="emp-contact-card-head">
              <img src="https://flagcdn.com/w40/fi.png" alt="Finland Flag" class="emp-desk-flag">
              <div>
                <h5><strong>Europe Desk</strong> <span>(Finland)</span></h5>
              </div>
            </div>
            <p><i class="bi bi-geo-alt-fill"></i> Crazy Town, Jyväskylä, Finland</p>
            <a href="tel:+358414993262">
              <i class="bi bi-telephone-fill"></i> +358 41 4993262
            </a>
          </div>

          <div class="emp-contact-card">
            <div class="emp-contact-card-head">
              <img src="https://flagcdn.com/w40/ae.png" alt="UAE Flag" class="emp-desk-flag">
              <div>
                <h5><strong>MENA Desk</strong> <span>(UAE)</span></h5>
              </div>
            </div>
            <p><i class="bi bi-geo-alt-fill"></i> Business Center, SPC Free Zone, Sharjah, UAE</p>
            <a href="tel:+971543790759">
              <i class="bi bi-telephone-fill"></i> +971 54 3790759
            </a>
          </div>

        </div>
      </div>
    </section>


  </main>

@endsection