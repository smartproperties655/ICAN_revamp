@extends('frontend.layout.casht_master')
@section('title', 'Contact')

@section('content')
    <main class="main">
        <!-- Page Title -->
        <div class="page-title light-background">
            <div class="container d-lg-flex justify-content-between align-items-center">
                <h1 class="mb-2 mb-lg-0 red">Contact</h1>
            </div>
        </div>
        <!-- End Page Title -->

        <section id="contact" class="contact section">
            <div class="container" data-aos="fade-up" data-aos-delay="100">

                <div class="row g-4 align-items-stretch">

                    <!-- Left: Map -->
                    <div class="col-lg-6">
                        <div style="height: 400px; border-radius: 12px; overflow: hidden;">
                            <iframe
                                src="https://maps.google.com/maps?q=Satellite+Town+B+Block+Rawalpindi+Pakistan&output=embed&z=16"
                                width="100%" height="100%" style="border: 0" allowfullscreen="" loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"></iframe>
                        </div>
                    </div>

                    <!-- Right: 2x2 Contact Cards -->
                    <div class="col-lg-6">
                        <div class="row g-3 h-100">

                            <!-- Location -->
                            <div class="col-6">
                                <div class="contact-card h-100">
                                    <div class="icon-box">
                                        <i class="bi bi-geo-alt-fill"></i>
                                    </div>
                                    <div class="contact-text">
                                        <h4>Location</h4>
                                        <p>
                                            <a href="https://maps.app.goo.gl/5WZCuNRdHAY2KkHU6" target="_blank" rel="noopener">
                                                B-Block, Satellite Town,<br>Rawalpindi &mdash; Pakistan
                                            </a>
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- Phone -->
                            <div class="col-6">
                                <div class="contact-card h-100">
                                    <div class="icon-box">
                                        <i class="bi bi-telephone-fill"></i>
                                    </div>
                                    <div class="contact-text">
                                        <h4>Contact Number</h4>
                                        <p><a href="tel:+925187475555">(+92) 51-8747555</a></p>
                                    </div>
                                </div>
                            </div>

                            <!-- Email -->
                            <div class="col-6">
                                <div class="contact-card h-100">
                                    <div class="icon-box">
                                        <i class="bi bi-envelope-fill"></i>
                                    </div>
                                    <div class="contact-text">
                                        <h4>Email Address</h4>
                                        <p><a href="mailto:info@casht.edu.pk">info@casht.edu.pk</a></p>
                                    </div>
                                </div>
                            </div>

                            <!-- WhatsApp -->
                            <div class="col-6">
                                <div class="contact-card h-100">
                                    <div class="icon-box">
                                        <i class="bi bi-whatsapp"></i>
                                    </div>
                                    <div class="contact-text">
                                        <h4>WhatsApp</h4>
                                        <p><a href="https://wa.me/923000729710" target="_blank" rel="noopener">(+92) 300-0729710</a></p>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </section>
    </main>

@endsection
