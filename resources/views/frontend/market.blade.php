@extends('layout.master')
@section('title', $title)

@section('content')
<main class="main">


  <div class="page-title">
    <div class="heading">
      <div class="container">
        <div class="row d-flex justify-content-center text-center">
          <div class="col-lg-8">
            <h1>{{$title}}</h1>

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
              <a data-fancybox="gallery" data-caption="Featured Image" href="{{ asset('storage/' . $image) }}">
                <img src="{{ asset('storage/' . $image) }}" class="img-fluid rounded shadow-sm feature_img_b" alt="Featured Image">
              </a>
            </div>

            <!-- Gallery Thumbnails -->
            @if(!empty($gallery))
            <div class="d-flex flex-wrap gap-3 justify-content-start">
              @foreach(json_decode($gallery) as $img)
              <a data-fancybox="gallery" href="{{ asset('storage/' . $img) }}">
                <img src="{{ asset('storage/' . $img) }}" class="img-thumbnail gallery-thumb" alt="Gallery Image">
              </a>
              @endforeach
            </div>
            @endif

          </div>

          @if(!empty($video))
          <div class="video_div bg-white border rounded px-4 py-3 mb-4 mt-4 shadow-sm">
            <h5 class="fw-semibold mb-3">Watch Video</h5>
            <div class="ratio ratio-16x9 rounded overflow-hidden">
              <iframe
                src="{{ Str::replace('watch?v=', 'embed/', $video) }}"
                title="YouTube video"
                allowfullscreen
                frameborder="0"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture">
              </iframe>
            </div>
          </div>
          @endif

          {{-- Price Section --}}
          <div class="price_div bg-light border rounded px-4 py-3 mb-4 mt-4 shadow-sm">
            <h3 class=" fw-bold m-0">Rs. {{ number_format($price) }}</h3>
          </div>

          {{-- Description Section --}}
          <div class="description_div border-start ps-4">
            <h4 class="fw-semibold mb-3">Product Description</h4>
            <div class="product-description">
              {!! $detail !!}
            </div>
          </div>

          <div class="description_div border-start my-5 ps-4">
            <h4 class="fw-semibold mb-3">What Clients are saying about this product</h4>
            <div class="testimonials-masonry">
              @if($testimonials)
              @foreach($testimonials as $testimonial)
              <div class="testimonial-card">
                <div class="stars">
                  @for ($i = 0; $i < $testimonial->star; $i++)
                    <i class="bi bi-star-fill text-warning"></i>
                    @endfor
                    @for ($i = $testimonial->star; $i < 5; $i++)
                      <i class="bi bi-star text-warning"></i>
                      @endfor
                </div>
                <p class="quote">"{{ $testimonial->quote }}"</p>
                <div class="profile">
                  <h3 class="name">{{ $testimonial->name }}</h3>
                  <h4 class="designation">{{ $testimonial->designation }}</h4>
                </div>
              </div>
              @endforeach
              @endif
            </div>
          </div>



        </div>


        <div class="col-lg-4 sec-right" data-aos="fade-up" data-aos-delay="100">

          @include('market_list')


          <section class="buy-contact-whatsapp py-4 mb-4 text-center">
            <div class="container">
              <h3 class="mb-3 fw-semibold">Ready to Buy? <br>Contact Us on WhatsApp!</h3>
              <a href="https://wa.me/923232443336" target="_blank" class="btn btn-success btn-lg d-inline-flex align-items-center justify-content-center gap-2 shadow-sm rounded-pill">
                <i class="bi bi-whatsapp fs-3"></i>
                <span>+92 323 2443336</span>
              </a>
            </div>
          </section>

          <div class="help-box d-flex flex-column justify-content-center align-items-center text-center p-4 shadow rounded">
            <i class="bi bi-headset help-icon fs-1 icon_white mb-3"></i>
            <h4 class="mb-3">Have a Question?</h4>


            <p class="d-flex align-items-center justify-content-center mb-0">
              <i class="bi bi-envelope me-2"></i>
              <a href="mailto:info@myhiddenbed.com" class="text-decoration-none icon_white">info@myhiddenbed.com</a>
            </p>
          </div>





        </div>



      </div>

  </section>

</main>

@endsection