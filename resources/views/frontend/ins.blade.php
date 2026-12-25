@extends('layout.master')
@section('title', 'Instructor Profile')

@section('content')

<style>
    /* About Me Section - Full Viewport */
    .about-section {
        min-height: 100vh;
        display: flex;
        align-items: center;
        background: #ffffff;
        padding: 60px 0;
    }
    
    .about-row {
        display: flex;
        align-items: center;
        gap: 40px;
    }
    
    .about-text-col {
        flex: 1;
        max-height: 600px;
    }
    
    .about-text-content {
        max-height: 550px;
        overflow: hidden;
        text-align: justify;
        line-height: 1.8;
        color: #333;
        font-size: 16px;
    }
    
    .about-image-col {
        flex: 1;
        display: flex;
        justify-content: center;
        align-items: center;
    }
    
    .about-image-col img {
        max-width: 100%;
        height: auto;
        max-height: 500px;
        object-fit: cover;
        border-radius: 10px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    }
    
    /* Career Highlights Section - Fixed Height with Scroll */
    .career-section {
        height: 500px;
        background: #ffffff;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        margin-bottom: 30px;
    }
    
    .career-content {
        height: 400px;
        overflow-y: auto;
        padding-right: 15px;
    }
    
    .career-content::-webkit-scrollbar {
        width: 8px;
    }
    
    .career-content::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }
    
    .career-content::-webkit-scrollbar-thumb {
        background: #1e3a8a;
        border-radius: 10px;
    }
    
    .career-list {
        list-style: none;
        padding-left: 0;
        line-height: 2;
    }
    
    .career-list li {
        margin-bottom: 15px;
        padding-left: 25px;
        position: relative;
        color: #1e3a8a;
    }
    
    .career-list li:before {
        content: "•";
        position: absolute;
        left: 0;
        top: 0;
        font-size: 20px;
    }
    
    /* Skills Section - Fixed Height with Scroll */
    .skills-section {
        height: 450px;
        background: #ffffff;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        margin-bottom: 30px;
    }
    
    .skills-grid {
        height: 350px;
        overflow-y: auto;
        padding-right: 15px;
    }
    
    .skills-grid::-webkit-scrollbar {
        width: 8px;
    }
    
    .skills-grid::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }
    
    .skills-grid::-webkit-scrollbar-thumb {
        background: #28a745;
        border-radius: 10px;
    }
    
    .skills-list {
        list-style: none;
        padding-left: 0;
        line-height: 2.2;
    }
    
    .skills-list li {
        margin-bottom: 10px;
    }
    
    .skills-list i {
        margin-right: 10px;
        font-size: 18px;
    }
    
    /* Courses Section - Carousel */
    .courses-section {
        background: #ffffff;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        position: relative;
    }
    
    .courses-carousel {
        position: relative;
        overflow: hidden;
    }
    
    .courses-track {
        display: flex;
        transition: transform 0.5s ease-in-out;
        gap: 20px;
    }
    
    .course-card {
        min-width: calc(33.333% - 14px);
        flex-shrink: 0;
        border: 1px solid #e0e0e0;
        border-radius: 10px;
        overflow: hidden;
        transition: transform 0.3s;
    }
    
    .course-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 20px rgba(0,0,0,0.15);
    }
    
    .course-thumb {
        position: relative;
        overflow: hidden;
    }
    
    .course-thumb img {
        width: 100%;
        height: 200px;
        object-fit: cover;
    }
    
    .course-info {
        padding: 20px;
        text-align: center;
    }
    
    .course-info h5 {
        font-weight: 600;
        margin-bottom: 10px;
        color: #1e3a8a;
        font-size: 18px;
    }
    
    .course-desc {
        color: #666;
        font-size: 14px;
        margin-bottom: 15px;
    }
    
    .btn-learn-more {
        display: inline-block;
        padding: 10px 25px;
        background: #1e3a8a;
        color: white;
        border-radius: 25px;
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
        transition: background 0.3s;
    }
    
    .btn-learn-more:hover {
        background: #2c5aa0;
        color: white;
    }
    
    .carousel-btn {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        background: #1e3a8a;
        color: white;
        border: none;
        border-radius: 50%;
        width: 45px;
        height: 45px;
        cursor: pointer;
        z-index: 10;
        box-shadow: 0 3px 10px rgba(0,0,0,0.3);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        transition: background 0.3s;
    } 
    
    .carousel-btn:hover {
        background: #2c5aa0;
    }
    
    .carousel-btn.disabled {
        opacity: 0.3;
        cursor: not-allowed;
    }
    
    .carousel-btn-left {
        left: -20px;
    }
    
    .carousel-btn-right {
        right: -20px;
    }
    
    /* Section Titles */
    .section-title {
        font-weight: 700;
        padding-bottom: 17px;
        /*font-size: 24px;*/
        color: #1e3a8a;
    }
    
    /* Header Card */
    .instructor-header-card {
        background: linear-gradient(135deg, #1e3a8a 0%, #3b5998 100%);
        padding: 40px;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        margin-bottom: 50px;
    }
    
    .instructor-avatar-large {
        width: 150px;
        height: 150px;
        margin: 0 auto;
        border: 5px solid rgba(255,255,255,0.3);
        border-radius: 50%;
        overflow: hidden;
        box-shadow: 0 8px 20px rgba(0,0,0,0.3);
    }
    
    .instructor-avatar-large img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    
    .instructor-basic-info h1 {
        color: white;
        font-weight: 700;
        margin-bottom: 8px;
    }
    
    .instructor-basic-info .title {
        color: rgba(255,255,255,0.9);
        font-size: 18px;
        margin-bottom: 20px;
    }
    
    .credentials-badges .badge {
        background-color: white;
        color: #1e3a8a;
        padding: 8px 16px;
        margin-right: 10px;
        font-size: 14px;
        border-radius: 20px;
    }
    
    .instructor-image-secondary {
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 5px 15px rgba(0,0,0,0.3);
    }
    
    .instructor-image-secondary img {
        width: 100%;
        height: 200px;
        object-fit: cover;
    }
    
    /* Mobile Responsive */
    @media (max-width: 991px) {
        .about-row {
            flex-direction: column;
        }
        
        .about-section {
            min-height: auto;
            padding: 40px 0;
        }
        
        .about-text-col,
        .about-image-col {
            flex: none;
            width: 100%;
        }
        
        .about-image-col {
            margin-top: 30px;
        }
        
        .career-section,
        .skills-section {
            height: auto;
        }
        
        .career-content,
        .skills-grid {
            height: 400px;
        }
        
        .course-card {
            min-width: 100%;
        }
        
        .carousel-btn {
            width: 40px;
            height: 40px;
        }
        
        .carousel-btn-left {
            left: -15px;
        }
        
        .carousel-btn-right {
            right: -15px;
        }
    }
    
    @media (max-width: 768px) {
        .instructor-header-card {
            padding: 25px;
        }
        
        .credentials-badges .badge {
            margin-bottom: 8px;
        }
    }
</style>

<main class="main">

    <!-- Page Title -->
    <div class="page-title light-background">
      <div class="container d-lg-flex justify-content-between align-items-center">
        <h1 class="mb-2 mb-lg-0">Instructor Profile</h1>
        <nav class="breadcrumbs">
          <ol>
            <li><a href="index.html">Home</a></li>
            <li class="current">Instructor Profile</li>
          </ol>
        </nav>
      </div>
    </div><!-- End Page Title -->

    <!-- Instructor Profile Section -->
    <section id="instructor-profile" class="instructor-profile section">

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row">

          <div class="col-lg-12">
            <div class="instructor-hero-banner" data-aos="zoom-out" data-aos-delay="200">
              <div class="hero-background">
                <img src="assets/img/education/gen.png" alt="Background" class="img-fluid">
                <div class="hero-overlay"></div>
              </div>
              <div class="hero-content">
                <div class="instructor-avatar">
                  <img src="assets/img/education/teacher-7.webp" alt="Instructor" class="img-fluid">
                </div>
                <div class="instructor-info">
                  <h2>Prof. Alexandra Chen</h2>
                  <p class="title">Machine Learning &amp; AI Specialist</p>
                  <div class="credentials">
                    <span class="credential">Professor</span>
                    <span class="credential">PhD</span>
                    <span class="credential">10+ Years</span>
                  </div>
                </div>
              </div>
            </div>
          </div>

        </div>

        <div class="row gy-5 mt-4">

          <div class="col-lg-8">
            <div class="content-tabs" data-aos="fade-right" data-aos-delay="300">

              <ul class="nav nav-tabs custom-tabs" role="tablist">
                <li class="nav-item" role="presentation">
                  <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#instructor-profile-about" type="button" role="tab">
                    <i class="bi bi-person"></i>
                    Bio
                  </button>
                </li>
                <li class="nav-item" role="presentation">
                  <button class="nav-link" data-bs-toggle="tab" data-bs-target="#instructor-profile-experience" type="button" role="tab">
                    <i class="bi bi-briefcase"></i>
                    Expertise
                  </button>
                </li>
                <li class="nav-item" role="presentation">
                  <button class="nav-link" data-bs-toggle="tab" data-bs-target="#instructor-profile-courses" type="button" role="tab">
                    <i class="bi bi-book"></i>
                    Courses
                  </button>
                </li>
                <li class="nav-item" role="presentation">
                  <button class="nav-link" data-bs-toggle="tab" data-bs-target="#instructor-profile-reviews" type="button" role="tab">
                    <i class="bi bi-star"></i>
                    Portfolio
                  </button>
                </li>
              </ul>

              <div class="tab-content custom-tab-content">

                <div class="tab-pane fade show active" id="instructor-profile-about" role="tabpanel">
                  <div class="about-content">
                    <div class="bio-section">
                      <h4>Professional Biography</h4>
                      <p>Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium, totam rem aperiam, eaque ipsa quae ab illo inventore veritatis et quasi architecto beatae vitae dicta sunt explicabo. Nemo enim ipsam voluptatem quia voluptas sit aspernatur aut odit aut fugit.</p>
                      <p>At vero eos et accusamus et iusto odio dignissimos ducimus qui blanditiis praesentium voluptatum deleniti atque corrupti quos dolores et quas molestias excepturi sint occaecati cupiditate non provident.</p>
                    </div>

                  
                  </div>
                </div>

                <div class="tab-pane fade" id="instructor-profile-experience" role="tabpanel">
                           
  <h4>Area of Expertise</h4>

                 
                    <ul class="custom-list">
                      <li><i class="bi bi-check2"></i>Basic understanding of HTML and CSS</li>
                      <li><i class="bi bi-check2"></i>Familiarity with JavaScript fundamentals</li>
                      <li><i class="bi bi-check2"></i>Computer with internet connection</li>
                      <li><i class="bi bi-check2"></i>Text editor or IDE installed</li>
                    </ul>
                 

                </div>

                <div class="tab-pane fade" id="instructor-profile-courses" role="tabpanel">
                <div class="courses-grid">
                    <div class="course-item">
                      <div class="course-thumb">
                        <img src="assets/img/education/courses-5.webp" alt="Course" class="img-fluid">
                        <div class="course-level">Advanced</div>
                      </div>
                      <div class="course-info">
                        <h5>Deep Learning Mastery</h5>
                    
                        <p class="price">$249</p>
                      </div>
                    </div>

                    <div class="course-item">
                      <div class="course-thumb">
                        <img src="assets/img/education/courses-9.webp" alt="Course" class="img-fluid">
                        <div class="course-level">Intermediate</div>
                      </div>
                      <div class="course-info">
                        <h5>AI Ethics &amp; Applications</h5>
                       
                        <p class="price">$179</p>
                      </div>
                    </div>

                    <div class="course-item">
                      <div class="course-thumb">
                        <img src="assets/img/education/courses-12.webp" alt="Course" class="img-fluid">
                        <div class="course-level">Beginner</div>
                      </div>
                      <div class="course-info">
                        <h5>Python for Data Analysis</h5>
                        
                        <p class="price">$129</p>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="tab-pane fade" id="instructor-profile-reviews" role="tabpanel">
                 <div class="experience-grid">

  <div class="experience-card">
    <div class="experience-details">
      <h5>AI-Based Student Performance Prediction</h5>
      <p class="institution">
        Research Project —
        <a href="https://example.com/ai-student-performance" target="_blank">Learn More</a>
      </p>
    </div>
  </div>

  <div class="experience-card">
    <div class="experience-details">
      <h5>Smart Attendance System using Face Recognition</h5>
      <p class="institution">
        Final Year Project —
        <a href="https://example.com/smart-attendance-system" target="_blank">Learn More</a>
      </p>
    </div>
  </div>

</div>

                </div>

              </div>
            </div>
          </div>

          <div class="col-lg-4">
            <div class="sidebar-widgets" data-aos="fade-left" data-aos-delay="300">


              <div class="contact-widget">
                <h4>Get in Touch</h4>
                <div class="contact-info">
                  <div class="contact-item">
                    <i class="bi bi-envelope"></i>
                    <span>alexandra.chen@cast.edu.pk</span>
                  </div>
                  <div class="contact-item">
                    <i class="bi bi-telephone"></i>
                    <span>051-8747555</span>
                  </div>
                  <div class="contact-item">
                    <i class="bi bi-geo-alt"></i>
                    <span>B-85, Satellite Town, Rawalpindi</span>
                  </div>
                </div>
                
              </div>

            </div>
          </div>

        </div>

      </div>

    </section><!-- /Instructor Profile Section -->

  </main>

<script>
    let currentIndex = 0;
    const track = document.getElementById('coursesTrack');
    const cards = document.querySelectorAll('.course-card');
    const totalCards = cards.length;
    const visibleCards = 3;
    const maxIndex = totalCards - visibleCards;
    
    function updateButtons() {
        const prevBtn = document.getElementById('prevBtn');
        const nextBtn = document.getElementById('nextBtn');
        
        if (currentIndex <= 0) {
            prevBtn.classList.add('disabled');
        } else {
            prevBtn.classList.remove('disabled');
        }
        
        if (currentIndex >= maxIndex) {
            nextBtn.classList.add('disabled');
        } else {
            nextBtn.classList.remove('disabled');
        }
    }
    
    function moveCourses(direction) {
        currentIndex += direction;
        
        if (currentIndex < 0) {
            currentIndex = 0;
        } else if (currentIndex > maxIndex) {
            currentIndex = maxIndex;
        }
        
        const cardWidth = cards[0].offsetWidth;
        const gap = 20;
        const offset = -(currentIndex * (cardWidth + gap));
        
        track.style.transform = `translateX(${offset}px)`;
        updateButtons();
    }
    
    // Initialize buttons
    updateButtons();
    
    // Handle window resize
    window.addEventListener('resize', function() {
        currentIndex = 0;
        track.style.transform = 'translateX(0)';
        updateButtons();
    });
</script>

@endsection