@extends('layouts.auth')

@section('title', __('Log in'))

@push('css')
    <link rel="stylesheet" href="{{ asset('mazer') }}/css/pages/auth.css">
@endpush

@section('content')
    <div class="auth-modern-wrapper">
        <div class="auth-modern-card">

            <div class="auth-modern-logo">
                <img src="{{ asset('assets/img/casht/casht_logo.webp') }}?v={{ filemtime(public_path('assets/img/casht/casht_logo.webp')) }}" alt="CASHT">
            </div>

            <h1 class="auth-title">{{ __('Log in.') }}</h1>
            <p class="auth-modern-subtitle">{{ __('Sign in to access the admin dashboard') }}</p>

            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible show fade">
                    <ul class="ms-0 mb-0">
                        @foreach ($errors->all() as $error)
                            <li>
                                <p>{{ $error }}</p>
                            </li>
                        @endforeach
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </ul>
                </div>
            @endif

            @if (session('status'))
                <div class="alert alert-success alert-dismissible show fade">
                    {{ session('status') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="input-group auth-modern-input-group mb-4">
                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                    <input type="text" class="form-control @error('email') is-invalid @enderror" name="email"
                        autocomplete="email" placeholder="Email" required autofocus>
                </div>

                <div class="input-group auth-modern-input-group mb-4">
                    <span class="input-group-text"><i class="bi bi-shield-lock"></i></span>
                    <input type="password" class="form-control @error('password') is-invalid @enderror"
                        placeholder="Password" name="password" autocomplete="current-password" required>
                </div>

                <button class="btn btn-primary btn-block btn-lg shadow-lg mt-3 w-100">{{ __('Log in') }}</button>
            </form>

        </div>
    </div>
@endsection