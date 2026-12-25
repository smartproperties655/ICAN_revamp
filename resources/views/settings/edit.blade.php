@extends('layouts.app')

@section('title', __('Edit Schedules'))

@section('content')
    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-8 order-md-1 order-last">
                    <h3 class="mb-0">{{ __('Schedules') }}</h3>
                    <p class="text-subtitle text-muted mb-0">
                        {{ __('Edit a schedule.') }}
                    </p>
                    <x-breadcrumb class="mt-2">
                    <li class="breadcrumb-item">
                        <a href="/">{{ __('Dashboard') }}</a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('settings.menus') }}">{{ __('Menu List') }}</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">
                        {{ __('Edit') }}
                    </li>
                </x-breadcrumb>
                </div>

                
            </div>
        </div>

        <section class="section">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-body">
                            <form action="{{ route('settings.menus.update', $menu->id) }}" method="POST">
                                @csrf
                                @method('PUT')

                                @include('settings.include.form')

                                <a href="{{ route('settings.menus') }}" class="btn btn-secondary">{{ __('Back') }}</a>

                                <button type="submit" class="btn btn-primary">{{ __('Update') }}</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
