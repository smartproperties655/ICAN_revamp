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

        <!-- Main content: shown first on mobile, second on desktop -->
        <div class="col-lg-8 ps-lg-5 order-1 order-lg-2" data-aos="fade-up" data-aos-delay="200">
          <img src="{{url('storage/'.$image)}}" alt="" class="img-fluid services-img">
          <h3></h3>
          <p>
            {!!$detail!!}
          </p>
        </div>

        <!-- Sidebar: shown second on mobile, first on desktop -->
        <div class="col-lg-4 order-2 order-lg-1" data-aos="fade-up" data-aos-delay="100">

          @include('technology_list')


        

           <div class="help-box d-flex flex-column justify-content-center align-items-center text-center p-4 shadow rounded">
            <i class="bi bi-headset help-icon fs-1 icon_white mb-3"></i>
            <h4 class="mb-3">Have a Question?</h4>
            <p class="d-flex align-items-center justify-content-center mb-2">
              <i class="bi bi-telephone me-2"></i>
              <a href="tel:+923125737530" class="text-decoration-none icon_white">+92 312 5737530</a>
            </p>
            <p class="d-flex align-items-center justify-content-center mb-2">
              <i class="bi bi-whatsapp me-2"></i>
              <a href="https://wa.me/923407448013" target="_blank" class="text-decoration-none icon_white">+92 340 7448013</a>
            </p>
            <p class="d-flex align-items-center justify-content-center mb-0">
              <i class="bi bi-envelope me-2"></i>
              <a href="mailto:info@voltroncircuits.com" class="text-decoration-none icon_white">info@voltroncircuits.com</a>
            </p>
          </div>

      </div>



    </div>

  </section>

</main>

@endsection