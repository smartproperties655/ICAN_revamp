@extends('frontend.layout.casht_master')

@section('title', $blog->meta_title ?? $blog->title)
@section('description', $blog->meta_description ?? $blog->short_desp)
@section('keywords', $blog->meta_keywords ?? '')
@section('og:title', $blog->meta_title ?? $blog->title)
@section('og:description', $blog->meta_description ?? $blog->short_desp)
@section('og:image', $blog->feature_image_url)
@section('og:type', 'article')

@section('content')
    <main class="main">

        {{-- Page Title --}}
        <div class="page-title light-background">
            <div class="container d-lg-flex justify-content-between align-items-center">
                <h1 class="mb-2 mb-lg-0">Blog Details</h1>
                <nav class="breadcrumbs">
                    <ol>
                        <li><a href="{{ url('/') }}">Home</a></li>
                        <li><a href="{{ route('blogs') }}">Blog</a></li>
                        <li class="current">{{ Str::limit($blog->title, 40) }}</li>
                    </ol>
                </nav>
            </div>
        </div>

        {{-- Blog Details Section --}}
        <section id="blog-details" class="blog-details section">
            <div class="container" data-aos="fade-up">

                <article class="article">

                    {{-- Article Header --}}
                    <div class="article-header">

                        {{-- Category badges --}}
                        @if($blog->blog_category)
                            <div class="meta-categories" data-aos="fade-up">
                                <span class="category">{{ $blog->blog_category->title }}</span>
                            </div>
                        @endif

                        {{-- Title --}}
                        <h1 class="title" data-aos="fade-up" data-aos-delay="100">
                            {{ $blog->title }}
                        </h1>

                        {{-- Author + meta --}}
                        <div class="article-meta" data-aos="fade-up" data-aos-delay="200">

                            @if($blog->author)
                                <!-- <div class="author">
                                                                            <div class="author-info">
                                                                                <h4>{{ $blog->author }}</h4>
                                                                            </div>
                                                                        </div> -->
                            @endif

                            <div class="post-info">
                                @if($blog->published_at)
                                    <span>
                                        <i class="bi bi-calendar4-week"></i>
                                        {{ $blog->published_at->format('F d, Y') }}
                                    </span>
                                @endif
                                @if($blog->read_time)
                                    <span>
                                        <i class="bi bi-clock"></i>
                                        {{ $blog->read_time }}
                                    </span>
                                @endif
                            </div>

                        </div>
                    </div>

                    {{-- Featured Image --}}
                    <div class="article-featured-image" data-aos="zoom-in">
                        <img src="{{ $blog->feature_image_url }}" alt="{{ $blog->title }}" class="img-fluid">
                    </div>

                    {{-- Article Content --}}
                    <div class="article-wrapper">
                        <div class="article-content">
                            <div class="content-section blog-content" data-aos="fade-up">

                                {{-- Short description as lead --}}
                                @if($blog->short_desp)
                                    <p class="lead">{{ $blog->short_desp }}</p>
                                @endif

                                {{-- Full content from TinyMCE --}}
                                {!! $blog->detail !!}

                            </div>
                        </div>
                    </div>

                    {{-- Article Footer --}}
                    <div class="article-footer" data-aos="fade-up">

                        {{-- Share Buttons --}}
                        <div class="share-article">
                            <h4>Share this article</h4>
                            <div class="share-buttons">
                                <a id="twitter-share" href="#" class="share-button twitter" target="_blank">
                                    <i class="bi bi-twitter-x"></i>
                                    <span>Share on X</span>
                                </a>
                                <a id="facebook-share" href="#" class="share-button facebook" target="_blank">
                                    <i class="bi bi-facebook"></i>
                                    <span>Share on Facebook</span>
                                </a>
                                <a id="linkedin-share" href="#" class="share-button linkedin" target="_blank">
                                    <i class="bi bi-linkedin"></i>
                                    <span>Share on LinkedIn</span>
                                </a>
                            </div>
                        </div>

                        {{-- Tags --}}
                        @if(!empty($blog->tags))
                            <!-- <div class="article-tags">
                                                                                        <h4>Related Topics</h4>
                                                                                        <div class="tags">
                                                                                            @foreach($blog->tags as $tag)
                                                                                                <span class="tag">{{ $tag }}</span>
                                                                                            @endforeach
                                                                                        </div>
                                                                                    </div> -->
                        @endif

                    </div>

                </article>

            </div>
        </section>

        {{-- Related / More Articles --}}
        @if($relatedBlogs->isNotEmpty())
            <section id="blog-posts" class="blog-posts section light-background">
                <div class="container" data-aos="fade-up">
                    <div class="container section-title" data-aos="fade-up">
                        <h2>More Articles</h2>
                    </div>
                    <div class="row gy-4">
                        @foreach($relatedBlogs as $related)
                            <div class="col-lg-4">
                                <article class="position-relative h-100">
                                    <div class="post-img position-relative overflow-hidden">
                                        <img src="{{ $related->feature_image_url }}" class="img-fluid" alt="{{ $related->title }}">
                                    </div>
                                    <div class="meta d-flex align-items-end">
                                        @if($related->published_at)
                                            <span class="post-date">
                                                <span>{{ $related->published_at->format('d') }}</span>
                                                {{ $related->published_at->format('F') }}
                                            </span>
                                        @endif
                                        @if($related->author)
                                            <div class="d-flex align-items-center">
                                                <i class="bi bi-person"></i>
                                                <span class="ps-2">{{ $related->author }}</span>
                                            </div>
                                        @endif
                                        @if($related->blog_category)
                                            <span class="px-3 text-black-50">/</span>
                                            <div class="d-flex align-items-center">
                                                <i class="bi bi-folder2"></i>
                                                <span class="ps-2">{{ $related->blog_category->title }}</span>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="post-content d-flex flex-column">
                                        <h3 class="post-title">{{ $related->title }}</h3>
                                        <a href="{{ url('blog', $related->slug) }}" class="readmore stretched-link">
                                            <span>Read More</span>
                                            <i class="bi bi-arrow-right"></i>
                                        </a>
                                    </div>
                                </article>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var postUrl = encodeURIComponent(window.location.href);
            var postTitle = encodeURIComponent('{{ addslashes($blog->title) }}');

            var fb = document.getElementById('facebook-share');
            var li = document.getElementById('linkedin-share');
            var tw = document.getElementById('twitter-share');

            if (fb) fb.href = 'https://www.facebook.com/sharer/sharer.php?u=' + postUrl;
            if (li) li.href = 'https://www.linkedin.com/shareArticle?mini=true&url=' + postUrl + '&title=' + postTitle;
            if (tw) tw.href = 'https://twitter.com/intent/tweet?url=' + postUrl + '&text=' + postTitle;
        });
    </script>

@endsection