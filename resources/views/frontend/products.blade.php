@extends('layout.master')
@section('title', 'Products')

@section('content')
<main class="main">


  <div class="page-title">
    <div class="heading">
      <div class="container">
        <div class="row d-flex justify-content-center text-center">
          <div class="col-lg-8">
            <h1>
              @if(request('category') && $categories->firstWhere('id', request('category')))
              {{ $categories->firstWhere('id', request('category'))->title }}
              @else
              Our Products
              @endif
            </h1>
          </div>
        </div>
      </div>
    </div>
  </div>


  <section id="products" class="values section ">



    <div class="container">

      <div class="row gy-4">
        @if ($products)
        @foreach ($products as $product)

        <div class="col-lg-3" data-aos="fade-up" data-aos-delay="100">
          <a href="{{ url('product/'.$product->id) }}" class="text-decoration-none text-dark">
            <div class="card h-100 hover-shadow">
              <img src="{{ asset('storage/'.$product->image) }}" alt="" class="img-fluid market_img">

              <div class="">
                <h3>{{ $product->title }}</h3>

                @if ($product->category)
                <span class="badge bg-brand">{{ $product->category->title }}</span>
                @else
                <span class="badge bg-secondary">Uncategorized</span>
                @endif

                <div class="d-flex justify-content-between align-items-center mt-2">
                  <h4 class="price mb-0">Rs. {{ number_format($product->price) }}</h4>
                  <div class="btn btn-sm  d-flex align-items-center pointer-events-none">
                    <span>Detail</span>
                    <i class="bi bi-arrow-right ms-1"></i>
                  </div>
                </div>
              </div>
            </div>
          </a>
        </div>


        @endforeach
        @endif


      </div>


    </div>

  </section>

</main>

@endsection