@extends('frontend.layout.casht_master')
@section('title', 'Admissions — CSL')

@section('content')
    <main class="main">




    <section id="courses-hero" class="courses-hero section light-background">
        <div class="hero-content">
           <div class="container">
              <div class="row align-items-center">
                 <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="hero-text">
                       
                       <h1>Admissions@CSL</h1>
                       <p class="csl_hero_subheading">
                          CASHT School of Languages offers structured language programs designed to build communication competence for academic progression, professional growth, and international mobility.
 
                       </p>
                       <div class="hero-buttons mt-4">
                          <a href="{{ url('/courses') }}" class="btn btn-primary">Explore Programs</a>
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






       

     

        {{-- ── Eligibility ───────────────────────────────────────────── --}}
        <section class="adm-section adm-elig-section">
            <div class="container section-title" data-aos="fade-up">
                 <h2>Eligibility Criteria</h2>
                <p>Our language programs are open-access and designed for a wide-range of learners</p>
            </div>
            <div class="container" data-aos="fade-up">
                <div class="adm-sec-header text-center">
                    
                    <h2 class="adm-sec-title"></h2>
                    <p class="adm-sec-sub"></p>
                </div>
                <div class="row g-4 mt-2 justify-content-center">
                    @php $elig = [
                        ['icon' => 'bi-x-circle', 'title' => 'No Strict Qualification', 'desc' => 'No specific academic qualifications are required to enroll in our programs.'],
                        ['icon' => 'bi-bar-chart-line', 'title' => 'No Grade Restriction', 'desc' => 'There is no minimum grade or score requirement for any of our programs.'],
                        ['icon' => 'bi-infinity', 'title' => 'No Age Limit', 'desc' => 'We welcome learners of all ages — students, professionals, and retirees alike.'],
                        ['icon' => 'bi-briefcase', 'title' => 'All Backgrounds', 'desc' => 'Suitable for students, working professionals, and career switchers at any stage.'],
                    ]; @endphp
                    @foreach($elig as $i => $item)
                        <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="{{ $i * 80 }}">
                            <div class="adm-elig-card">
                                <div class="adm-elig-icon"><i class="bi {{ $item['icon'] }}"></i></div>
                                <h5>{{ $item['title'] }}</h5>
                                <p>{{ $item['desc'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="adm-sec-header text-center">
                    
                   
                    <p class="adm-sec-sub">However, some advanced levels may require placement assessment or prior certification.
                        </p>
                </div>
                
            </div>
        </section>

        {{-- ── Admission Process ─────────────────────────────────────── --}}
         <section class="adm-section adm-process-section light-background">

         <div class="container section-title" data-aos="fade-up">
           <h2>Admission Process</h2>
           <p>A simple 6-step process to get you started on your language journey.</p>
        </div>
        <div class="container" data-aos="fade-up">
           
 
            @php $steps = [
                ['num'=>'01','icon'=>'bi-journal-bookmark-fill','title'=>'Select your language program',       'desc'=>'Choose your language and preferred level'],
                ['num'=>'02','icon'=>'bi-send-fill',            'title'=>'Submit online application',   'desc'=>'Fill out the online admission form'],
                ['num'=>'03','icon'=>'bi-clipboard2-check-fill','title'=>'Placement assessment (if required)', 'desc'=>'Complete test if required for your level'],
                ['num'=>'04','icon'=>'bi-patch-check-fill',     'title'=>'Confirmation of seat',    'desc'=>'Receive your official seat confirmation'],
                ['num'=>'05','icon'=>'bi-credit-card-fill',     'title'=>'Fee Payment',          'desc'=>'Complete registration with fee payment'],
                ['num'=>'06','icon'=>'bi-people-fill',          'title'=>'Batch Allocation',     'desc'=>'Get placed in your batch and begin'],
            ]; @endphp
 
            <div class="adm-process-grid">
                @foreach($steps as $i => $step)
                <div class="adm-proc-item" data-aos="fade-up" data-aos-delay="{{ $i * 80 }}">
                    {{-- Connector line (hidden on last item) --}}
                    @if(!$loop->last)
                        <div class="adm-proc-connector"></div>
                    @endif
                    <div class="adm-proc-bubble">
                        <i class="bi {{ $step['icon'] }}"></i>
                        <span class="adm-proc-num">{{ $step['num'] }}</span>
                    </div>
                    <div class="adm-proc-label">
                        <strong>{{ $step['title'] }}</strong>
                        
                    </div>
                </div>
                @endforeach
            </div>
 
            <p class="adm-open-note text-center mt-5">
                <i class="bi bi-clock-history me-2"></i>
                Admission remains open until seats are filled.
            </p>
        </div>
    </section>



<section id="course-categories" class="course-categories section">

      <div class="container section-title" data-aos="fade-up">
           <h2>Admission Policies</h2>
           <p>CASHT ensures a fair, transparent, and professional learning environment for all learners.</p>
        </div>
      <div class="container aos-init aos-animate" data-aos="fade-up" data-aos-delay="100">

        <div class="row g-4">
                        <!-- 1. Open Access -->
            <div class="col-xl-4 col-lg-4 col-md-4 col-sm-12" data-aos="zoom-in" data-aos-delay="100">
            <a href="#" class="category-card category-tech">
               <div class="category-icon">
                  <i class="bi bi-door-open-fill"></i>
               </div>
               <h5>Open Access</h5>
               <span class="course-count">Admissions are available to all, without discrimination or strict academic barriers.</span>
            </a>
            </div>

            <!-- 2. Seat Confirmation -->
            <div class="col-xl-4 col-lg-4 col-md-4 col-sm-12" data-aos="zoom-in" data-aos-delay="200">
            <a href="#" class="category-card category-tech">
               <div class="category-icon">
                  <i class="bi bi-check-circle-fill"></i>
               </div>
               <h5>Seat Confirmation</h5>
               <span class="course-count">Enrollment is confirmed upon seat availability and completion of fee payment.</span>
            </a>
            </div>

            <!-- 3. Fees & Refunds -->
            <div class="col-xl-4 col-lg-4 col-md-4 col-sm-12" data-aos="zoom-in" data-aos-delay="300">
            <a href="#" class="category-card category-tech">
               <div class="category-icon">
                  <i class="bi bi-cash-coin"></i>
               </div>
               <h5>Fees & Refunds</h5>
               <span class="course-count">Fees vary by program and level. Refunds are subject to defined conditions.</span>
            </a>
            </div>

            <!-- 4. Attendance & Progress -->
            <div class="col-xl-4 col-lg-4 col-md-4 col-sm-12" data-aos="zoom-in" data-aos-delay="100">
            <a href="#" class="category-card category-tech">
               <div class="category-icon">
                  <i class="bi bi-calendar-check-fill"></i>
               </div>
               <h5>Attendance & Progress</h5>
               <span class="course-count">Regular attendance and participation are required for successful progression.</span>
            </a>
            </div>

            <!-- 5. Professional Environment -->
            <div class="col-xl-4 col-lg-4 col-md-4 col-sm-12" data-aos="zoom-in" data-aos-delay="200">
            <a href="#" class="category-card category-tech">
               <div class="category-icon">
                  <i class="bi bi-person-badge-fill"></i>
               </div>
               <h5>Professional Environment</h5>
               <span class="course-count">Students are expected to maintain respectful and disciplined conduct.</span>
            </a>
            </div>

            <!-- 6. Updates & Changes -->
            <div class="col-xl-4 col-lg-4 col-md-4 col-sm-12" data-aos="zoom-in" data-aos-delay="300">
            <a href="#" class="category-card category-tech">
               <div class="category-icon">
                  <i class="bi bi-arrow-repeat"></i>
               </div>
               <h5>Updates & Changes</h5>
               <span class="course-count">Schedules or course structures may be adjusted when necessary.</span>
            </a>
            </div>
         
          
        </div>

      </div>

    </section>



        {{-- ── Fees & Intake ─────────────────────────────────────────── --}}
        <section class="adm-section adm-fi-section">
            <div class="container" data-aos="fade-up">

                                           <div class="row g-4">

                    <div class="col-lg-6" data-aos="fade-right">
                        <div class="adm-fi-card">
                            <div class="adm-fi-header">
                                <div class="adm-fi-icon"><i class="bi bi-cash-stack"></i></div>
                                <div>
                                    <!-- <span class="adm-sec-label">Tuition</span> -->
                                    <h3 class="adm-fi-title">Fees</h3>
                                </div>
                            </div>
                            <p class="adm-fi-desc">Fee vary based on:</p>
                            <ul class="adm-fi-list">
                                <li><i class="bi bi-check2-circle"></i> Language &amp; Level (Beginner to Advanced)</li>
                                <li><i class="bi bi-check2-circle"></i> Duration of the program</li>
                                <li><i class="bi bi-check2-circle"></i> Mode of Learning (Online / On-Campus / Hybrid)</li>
                                <li><i class="bi bi-check2-circle"></i> Exam preparation modules</li>
                            </ul>
                            <div class="adm-fi-alert">
                                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                                Note: Fee details can be found on individual course pages.
                            </div>
                        </div>

                                               </div>

                    <div class="col-lg-6" data-aos="fade-left">
                        <div class="adm-fi-card adm-fi-card--alt">
                            <div class="adm-fi-header">
                                <div class="adm-fi-icon"><i class="bi bi-calendar3"></i></div>
                                <div>
                                 
                                    <h3 class="adm-fi-title">Intake </h3>
                                </div>
                            </div>
                            <p class="adm-fi-desc">Language programs operate on:</p>
                            <ul class="adm-fi-list">
                                <li><i class="bi bi-check2-circle"></i> Rolling admissions</li>
                                <li><i class="bi bi-check2-circle"></i> Batch-based intake </li>
                                <li><i class="bi bi-check2-circle"></i> Morning / Evening / Weekend options (where applicable)</li>
                                <li><i class="bi bi-check2-circle"></i> New batches are announced periodically based on demand.
</li>
                            </ul>
                            <div class="adm-fi-alert">
                                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                                Seats are limited per batch to maintain instructional quality.
                            </div>
                        </div>
                    </div>


                </div>
            </div>
        </section>

        {{-- ── Policies ──────────────────────────────────────────────── --}}
        <!-- <section class="adm-section adm-policy-section">
            <div class="container" data-aos="fade-up">
                <div class="adm-sec-header text-center">
                    <span class="adm-sec-label">Our Commitment</span>
                    <h2 class="adm-sec-title">Policies &amp; <span>Standards</span></h2>
                    <p class="adm-sec-sub">We are committed to a fair, transparent, and professional learning environment for all students.</p>
                </div>
                <div class="adm-policy-grid">
                    @php $policies = [
                        ['icon' => 'bi-shield-check-fill', 'title' => 'Equal Access', 'desc' => 'Non-discriminatory admissions open to all eligible applicants regardless of background.'],
                        ['icon' => 'bi-eye-fill', 'title' => 'Transparency', 'desc' => 'Clear and honest admission and fee policies with absolutely no hidden costs.'],
                        ['icon' => 'bi-person-check-fill', 'title' => 'Attendance Policy', 'desc' => 'Structured attendance requirements to ensure consistent learning progress.'],
                        ['icon' => 'bi-arrow-repeat', 'title' => 'Refund Conditions', 'desc' => 'Defined and fair refund conditions aligned with our student-first practice guidelines.'],
                        ['icon' => 'bi-building-check-fill', 'title' => 'Learning Environment', 'desc' => 'Professional, inclusive, and supportive classroom environment for all learners.'],
                    ]; @endphp
                    @foreach($policies as $i => $policy)
                        <div class="adm-policy-item" data-aos="fade-up" data-aos-delay="{{ $i * 60 }}">
                            <div class="adm-policy-icon"><i class="bi {{ $policy['icon'] }}"></i></div>
                            <div>
                                <h5>{{ $policy['title'] }}</h5>
                                <p>{{ $policy['desc'] }}</p>

                                                </div>
                        </div>
                    @endforeach
                </div>
                <p class="text-center mt-4" style="font-size:13px;color:#718096;">
                    Students are expected to comply with attendance and assessment guidelines.
                </p>
            </div>
        </section> -->

        {{-- ── CTA ───────────────────────────────────────────────────── --}}
        <section class="adm-cta">
            <div class="container" data-aos="zoom-in">
                <div class="adm-cta-box">
                    <div class="adm-cta-left">
                        <span class="adm-sec-label" style="color:rgba(255,255,255,.7)">Get Started Today</span>
                        <h2>Ready to Begin Your <br>Language Journey?</h2>
                        <p>Join hundreds of students who have already taken the first step toward their international goals.</p>
                    </div>
                    <div class="adm-cta-right">
                        <a href="#" class="adm-cta-primary">
                            <i class="bi bi-send-fill me-2"></i> Apply Now
                        </a>
                        <a href="/contact" class="adm-cta-secondary">
                            <i class="bi bi-chat-dots-fill me-2"></i> Talk to an Advisor
                        </a>
                    </div>
                </div>
            </div>
        </section>

    </main>

 

@endsection