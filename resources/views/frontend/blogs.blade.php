@extends('frontend.layout.casht_master')
@section('title', 'Blogs')

@section('content')
  <main class="main">

    {{-- Page Title --}}
    <div class="page-title light-background">
      <div class="container d-lg-flex justify-content-between align-items-center">
        <h1 class="mb-2 mb-lg-0">Blog</h1>
        <nav class="breadcrumbs">
          <ol>
            <li><a href="{{ url('/') }}">Home</a></li>
            <li class="current">Blog</li>
          </ol>
        </nav>
      </div>
    </div>

    {{-- Blog Posts Section --}}
    <section id="blog-posts" class="blog-posts section">
      <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="row gy-4">

          @forelse($blogs as $blog)
            <div class="col-lg-4">
              <article class="position-relative h-100">

                <div class="post-img position-relative overflow-hidden">
                  <img src="{{ $blog->feature_image_url }}" class="img-fluid" alt="{{ $blog->title }}">
                </div>

                <div class="meta d-flex align-items-end">
                  @if($blog->published_at)
                    <span class="post-date">
                      <span>{{ $blog->published_at->format('d') }}</span>
                      {{ $blog->published_at->format('F') }}
                    </span>
                  @elseif($blog->created_at)
                    <span class="post-date">
                      <span>{{ $blog->created_at->format('d') }}</span>
                      {{ $blog->created_at->format('F') }}
                    </span>
                  @endif

                  @if($blog->author)
                    <div class="d-flex align-items-center">
                      <i class="bi bi-person"></i>
                      <span class="ps-2">{{ $blog->author }} /</span>
                    </div>
                  @endif

                  @if($blog->blog_category)
                    <!-- <span class="px-3 text-black-50">/</span> -->
                    <div class="d-flex align-items-center">
                      <i class="bi bi-folder2"></i>
                      <span class="ps-2">{{ $blog->blog_category->title }}</span>
                    </div>
                  @endif
                </div>

                <div class="post-content d-flex flex-column">
                  <h3 class="post-title">{{ $blog->title }}</h3>
                  <a href="{{ url('blog', $blog->slug) }}" class="readmore stretched-link">
                    <span>Read More</span>
                    <i class="bi bi-arrow-right"></i>
                  </a>
                </div>

              </article>
            </div>
          @empty
            <div class="col-12 text-center py-5">
              <i class="bi bi-journal-x fs-1 text-muted d-block mb-3"></i>
              <p class="text-muted">No blog posts available yet.</p>
            </div>
          @endforelse

        </div>
      </div>
    </section>

    {{-- Pagination --}}
    @if($blogs->hasPages())
      <section id="pagination-2" class="pagination-2 section">
        <div class="container">
          <nav class="d-flex justify-content-center" aria-label="Page navigation">
            {{ $blogs->links() }}
          </nav>
        </div>
      </section>
    @endif

  </main>
@endsection