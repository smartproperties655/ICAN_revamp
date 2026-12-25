@extends('layout.master')
@section('title', $title)

@section('content')
    <main class="main">


        <div class="page-title">
            <div class="heading">
                <div class="container">
                    <div class="row d-flex justify-content-center text-center">
                        <div class="col-lg-8">
                            <h1>{{ $title }}</h1>

                        </div>
                    </div>
                </div>
            </div>

        </div>

        <section id="service-details" class="service-details section">

            <div class="container">

                <div class="row gy-5">


                    <div class="col-lg-8 ps-lg-5 sec-left " data-aos="fade-up" data-aos-delay="200">

                        <div class="product-gallery">

                            <!-- Featured Image -->
                            <div class="mb-4">
                                <a data-fancybox="gallery" data-caption="Featured Image"
                                    href="{{ asset('storage/' . $image) }}">
                                    <img src="{{ asset('storage/' . $image) }}"
                                        class="img-fluid rounded shadow-sm feature_img_b" alt="Featured Image">
                                </a>
                            </div>



                        </div>






                        <div class="description_div border-start ps-4">

                            <div class="product-description">
                                {!! $detail !!}
                            </div>
                        </div>





                    </div>


                    <div class="col-lg-4 sec-right" data-aos="fade-up" data-aos-delay="100">

                        @include('market_list')


                        <section class="buy-contact-whatsapp py-4 mb-4 text-center">
                            <div class="container">
                                <h3 class="mb-3 fw-semibold">Ready to Make Your Move in Dundee? <br>
                                    <span class="wht_para"> Contact Us on WhatsApp!</span>
                                </h3>
                                <a href="https://wa.me/447308420884" target="_blank"
                                    class="btn btn-success btn-lg d-inline-flex align-items-center justify-content-center gap-2 shadow-sm rounded-pill">
                                    <i class="bi bi-whatsapp fs-3"></i>
                                    <span>+44 7308 420884</span>
                                </a>
                            </div>
                        </section>

                        <div
                            class="help-box d-flex flex-column justify-content-center align-items-center text-center p-4 shadow rounded">
                            <i class="bi bi-headset help-icon fs-1 icon_white mb-3"></i>
                            <h4 class="mb-3">Have a Question?</h4>
                            <p class="d-flex align-items-center justify-content-center mb-0">
                                <i class="bi bi-envelope me-2"></i>
                                <a href="mailto:dundeeremovals@outlook.com"
                                    class="text-decoration-none icon_white">dundeeremovals@outlook.com</a>
                            </p>
                        </div>






                    </div>



                </div>

        </section>

    </main>

@endsection
