@extends('layouts.app')

@section('title', __('Create Menu'))

@section('content')
    <div class="page-heading">
        <div class="page-title">
            <div class="row">

                <div class="col-12 col-md-8 order-md-1 order-last">
                    <!-- <p class="text-subtitle text-muted">
                            {{ __('Create a new schedule.') }}
                        </p> -->
                    <x-breadcrumb>
                        <li class="breadcrumb-item">
                            <a href="/">{{ __('Dashboard') }}</a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="{{ route('settings.menus') }}">{{ __('Menu List') }}</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">
                            {{ __('Create') }}
                        </li>
                    </x-breadcrumb>
                </div>


            </div>
        </div>

        <section class="section">

            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title"><i class="bi bi-plus-circle"></i> Add New Menu Record </h3>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('settings.menus.store') }}" method="POST">
                                @csrf
                                @method('POST')

                                @include('settings.include.form')

                                <a href="{{ route('settings.menus') }}" class="btn btn-secondary">{{ __('Back') }}</a>

                                <button type="submit" class="btn btn-primary">{{ __('Save') }}</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
