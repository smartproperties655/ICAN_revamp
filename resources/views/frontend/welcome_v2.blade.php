@extends('frontend.layout.casht_master')
@section('title', 'CASHT School of Languages')
@section('content')
	<main class="main">

		{{-- HOME HERO SECTION --}}
		<section id="courses-hero" class="courses-hero section light-background">

			<div class="hero-content">
				<div class="container">
					<div class="row align-items-center">

						<div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
							<div class="hero-text">
								<h2 class="top_welcome">Welcome to CASHTaa</h2>
								<h1>School of Languages</h1>
								<p class="csl_hero_subheading">
									Language is the passport to opportunity. We help you earn it
								</p>
								<div class="hero-buttons mt-4">
									<a href="{{ url('/courses') }}" class="btn btn-primary">Explore Courses</a>
									<a href="https://wa.me/923000729710" target="_blank" class="btn btn-outline ">
										Talk to an Advisor

									</a>


								</div>


							</div>
						</div>

						<div class="col-lg-6 csl_mob_hidden" data-aos="fade-up" data-aos-delay="200">
							<div class="hero-image">
								<div class="main-image  hero">
									<img src="{{asset('assets/img/home/hero-v2.webp')}}" alt="" class="img-fluid">
								</div>


							</div>
						</div>

					</div>
				</div>
			</div>

			{{-- <div class="hero-background">
				<div class="bg-shapes">
					<div class="shape shape-1"></div>
					<div class="shape shape-2"></div>
					<div class="shape shape-3"></div>
				</div>
			</div> --}}

		</section>
		{{-- MISSION MOTO APPROACH SECTION --}}
		<section id="mission_moto" class="about-section ">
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
								To address language<br>
								barriers and unlock<br>
								global opportunity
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
								Learn<br>
								What Matters<br>
								& Learn by Doing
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
								Structured,<br>
								Progress-Based Language<br>
								Training
							</p>

						</div>
					</div>

				</div>
			</div>
		</section>
		{{-- FOUNDERS NOTE SECTION --}}
		<section class="about-section light-background">
			<div class="container">
				<div class="row align-items-stretch g-4">

					<!-- ================= Founder Image ================= -->
					<div class="col-lg-4">

						<div class="founder-card text-center h-100">

							<!-- Founder Image -->
							<img src="{{ asset(path: 'assets/img/home/founder-profile.webp') }}"
								class="img-fluid founder-img" alt="Founder">

							<!-- Founder Name Box -->
							<div class="founder-info">
								<h5 class="mb-1">Dr. Tayyab H. Malik</h5>
								<p class="mb-0">Founder & CEO – CASHT</p>
							</div>

						</div>

					</div>


					<!-- ================= Founder Note ================= -->
					<div class="col-lg-8">

						<div class="founder-note h-100">

							<!-- Title -->
							<h5 class="founder-title">FOUNDER'S NOTE</h5>

							<p>
								Language is more than communication. It is a bridge to new cultures, knowledge,
								and opportunity. When language becomes a barrier, it limits academic growth,
								professional mobility, and global participation.
							</p>

							<p class="mt-4">
								Centuries ago, Rumi expressed this helplessness:
							</p>

							<!-- Quote -->
							<div class="rumi-quote">
								<p class="mb-1">“Zabān-e yār man turki wa man Turki nemi-dānam”</p>
								<small>My beloved speaks a language I do not know.</small><br>
								<small>— Rumi (1207–1273)</small>
							</div>

							<p class="mt-4">
								CASHT School of Languages was established to ensure that language never
								stands between a learner and opportunity.
							</p>

							<!-- Mission Highlight -->
							<div class="mission-highlight">
								<h4 class="mb-1">Remove language barriers.</h4>
								<h4 class="text-danger">Unlock human potential.</h4>
							</div>

						</div>

					</div>

				</div>
			</div>
		</section>
		{{-- OUR PROGRAMS SECTION --}}
		<section id="featured-courses" class="featured-courses section">

			<div class="container section-title" data-aos="fade-up">
				<h2>Our Programs</h2>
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


				</div>

				<div class="more-courses text-center" data-aos="fade-up" data-aos-delay="600">
					<a href="{{ url('/courses') }}" class="btn-more">View All Courses</a>
				</div>

			</div>

		</section>

		{{-- WHY CSL SECTION --}}


		<section id="why_csl" class="cta section light-background">

			<div class="container" data-aos="fade-up" data-aos-delay="100">

				<div class="row align-items-center">

					<!-- ============================= -->
					<!-- LEFT SIDE CONTENT -->
					<!-- ============================= -->
					<div class="col-lg-6" data-aos="fade-right" data-aos-delay="200">

						<div class="cta-content">

							<!-- Section Heading -->
							<h2 class="fw-bold mb-3">Why CASHT School of Languages?</h2>

							<!-- Short intro text -->
							<p class="mb-4 fs-5">
								A professional learning environment designed to help students achieve
								international academic and career goals.
							</p>

							<!-- ============================= -->
							<!-- FEATURES LIST -->
							<!-- ============================= -->
							<div class="features-list">

								<!-- Feature 1 -->
								<div class="feature-item mb-4" data-aos="fade-up" data-aos-delay="300">
									<i class="bi bi-check-circle-fill text-danger fs-4 me-2"></i>
									<span>
										<span class="head_s text_red fs-5 fw-bold">Purpose-Driven Training</span><br>
										<span class="fw-normal fs-6">Built around outcomes, not hours.</span>
									</span>
								</div>

								<!-- Feature 2 -->
								<div class="feature-item mb-4" data-aos="fade-up" data-aos-delay="350">
									<i class="bi bi-check-circle-fill text-danger fs-4 me-2"></i>
									<span>
										<span class="head_s text_red fs-5 fw-bold">AI & VR Language Lab</span><br>
										<span class="fw-normal fs-6">Smart practice. Real-world simulation.</span>
									</span>
								</div>

								<!-- Feature 3 -->
								<div class="feature-item mb-4" data-aos="fade-up" data-aos-delay="400">
									<i class="bi bi-check-circle-fill text-danger fs-4 me-2"></i>
									<span>
										<span class="head_s text_red fs-5 fw-bold">Performance-Based Methodology</span><br>
										<span class="fw-normal fs-6">Learn by doing. Improve by feedback.</span>
									</span>
								</div>

								<!-- Feature 4 -->
								<div class="feature-item mb-4" data-aos="fade-up" data-aos-delay="450">
									<i class="bi bi-check-circle-fill text-danger fs-4 me-2"></i>
									<span>
										<span class="head_s text_red fs-5 fw-bold">Professional Learning
											Environment</span><br>
										<span class="fw-normal fs-6">Serious training for serious goals.</span>
									</span>
								</div>

								<!-- Feature 5 -->
								<div class="feature-item mb-4" data-aos="fade-up" data-aos-delay="500">
									<i class="bi bi-check-circle-fill text-danger fs-4 me-2"></i>
									<span>
										<span class="head_s text_red fs-5 fw-bold">Certified Global Instructors</span><br>
										<span class="fw-normal fs-6">Experience. Standards. Credibility.</span>
									</span>
								</div>

								<!-- Feature 6 -->
								<div class="feature-item mb-4" data-aos="fade-up" data-aos-delay="550">
									<i class="bi bi-check-circle-fill text-danger fs-4 me-2"></i>
									<span>
										<span class="head_s text_red fs-5 fw-bold">Pathway-Connected Programs</span><br>
										<span class="fw-normal fs-6">Language linked to real opportunity.</span>
									</span>
								</div>

							</div>

							<!-- ============================= -->
							<!-- BUTTON -->
							<!-- ============================= -->
							<div class="hero-buttons mt-4">
								<a href="https://csl.casht.edu.pk/courses"
									class="btn btn-primary btn-blue csl_btn_mob_w_100">
									Explore Courses
								</a>
							</div>

						</div>
					</div>

					<!-- ============================= -->
					<!-- RIGHT SIDE IMAGE -->
					<!-- ============================= -->
					<div class="col-lg-6" data-aos="fade-left" data-aos-delay="300">

						<div class="cta-image text-center">

							<!-- Image -->
							<img src="{{asset(path: 'assets/img/education/courses-4.webp')}}"
								alt="CASHT School of Languages" class="img-fluid rounded-4 shadow">

						</div>

					</div>

				</div>

			</div>

		</section>
		{{-- COUNTER SECTION --}}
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

		<!-- ================================= -->
		<!-- FULL WIDTH IMAGE SECTION (ABOVE CTA) -->
		<!-- ================================= -->

		<div class="fullwidth-image-section">

			<!-- Container-fluid makes image stretch full width -->
			<div class="container-fluid p-0">

				<!-- Image -->
				<img src="{{ asset(path: 'assets/img/home/cta-girl.webp') }}" alt="Language Students Learning"
					class="img-fluid w-100" style=" object-fit:cover;">

			</div>

		</div>
		<section class="text-center pt-0 mt-0 ">
			<div class="container pt-2 mt-0">
				<h2 class="fw-bold mb-3"><span class="text_red">Opportunity </span><span class="text_blue">speaks many
						languages.</span> </h2>
				<h2 class="fw-bold mb-3 text_red">Do you?</h2>

				<a href="#" class="btn btn-primary btn-blue csl_btn_mob_w_100">
					Start Your Journey Now
				</a>
			</div>
		</section>

		<!-- Instructors Section -->
		<section id="instructors" class="instructors section light-background">

			<div class="container" data-aos="fade-up" data-aos-delay="100">
				<div class="container section-title" data-aos="fade-up">
					<h2>Our Instructors</h2>
				</div>
				<div class="row">

					<div class="col-xl-3 col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="400">
						<div class="instructor-card">
							<div class="instructor-image">
								<img src="assets/img/education/teacher-6.webp" class="img-fluid" alt="">
							</div>
							<div class="instructor-info">
								<h5>Lisa Williams</h5>
								<p class="specialty">Business Analytics</p>
								<p class="description">Mauris blandit aliquet elit eget tincidunt nibh pulvinar a proin
									gravida hendrerit lectus.</p>
								<div class="action-buttons">
									<a href="#" class="btn-view">View Profile</a>
									<div class="social-links">
										<a href="#"><i class="bi bi-linkedin"></i></a>
										<a href="#"><i class="bi bi-youtube"></i></a>
									</div>
								</div>
							</div>
						</div>
					</div>

					<div class="col-xl-3 col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="450">
						<div class="instructor-card">
							<div class="instructor-image">
								<img src="assets/img/education/teacher-1.webp" class="img-fluid" alt="">
							</div>
							<div class="instructor-info">
								<h5>James Anderson</h5>
								<p class="specialty">Machine Learning</p>
								<p class="description">Donec rutrum congue leo eget malesuada vestibulum ac diam sit amet
									quam vehicula elementum.</p>
								<div class="action-buttons">
									<a href="#" class="btn-view">View Profile</a>
									<div class="social-links">
										<a href="#"><i class="bi bi-github"></i></a>
										<a href="#"><i class="bi bi-twitter"></i></a>
									</div>
								</div>
							</div>
						</div>
					</div>

					<div class="col-xl-3 col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="500">
						<div class="instructor-card">
							<div class="instructor-image">
								<img src="assets/img/education/teacher-8.webp" class="img-fluid" alt="">
							</div>
							<div class="instructor-info">
								<h5>Rachel Martinez</h5>
								<p class="specialty">Cybersecurity</p>
								<p class="description">Sed porttitor lectus nibh cras ultricies ligula sed magna dictum
									porta lorem ipsum dolor.</p>
								<div class="action-buttons">
									<a href="#" class="btn-view">View Profile</a>
									<div class="social-links">
										<a href="#"><i class="bi bi-linkedin"></i></a>
										<a href="#"><i class="bi bi-shield-check"></i></a>
									</div>
								</div>
							</div>
						</div>
					</div>

					<div class="col-xl-3 col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="550">
						<div class="instructor-card">
							<div class="instructor-image">
								<img src="assets/img/education/teacher-10.webp" class="img-fluid" alt="">

							</div>
							<div class="instructor-info">
								<h5>Kevin Taylor</h5>
								<p class="specialty">Cloud Computing</p>
								<p class="description">Vestibulum ante ipsum primis in faucibus orci luctus et ultrices
									posuere cubilia curae.</p>

								<div class="action-buttons">
									<a href="#" class="btn-view">View Profile</a>
									<div class="social-links">
										<a href="#"><i class="bi bi-linkedin"></i></a>
										<a href="#"><i class="bi bi-cloud"></i></a>
									</div>
								</div>
							</div>
						</div>
					</div>

				</div>

			</div>

		</section><!-- /Instructors Section -->
		{{-- CTA SECTION --}}
		<section class="cta-section py-5 text-center bg_blue">
			<div class="container">

				<!-- CTA Icon (Good to know: using Bootstrap Icons) -->
				<div class="cta-icon mb-3">
					<i class="bi bi-chat-dots-fill text-light" style="font-size:50px;"></i>
				</div>

				<!-- CTA Heading -->
				<h2 class="fw-bold mb-3 text-light">
					Not sure which program is right for you?
				</h2>

				<!-- CTA Button -->
				<a href="#" class="btn btn-red mt-3 csl_btn_mob_w_100">
					Talk To An Advisor
				</a>

			</div>
		</section>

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