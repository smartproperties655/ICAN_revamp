@extends('layouts.app')

@section('title', __('Settings Menus'))

@section('content')
    <div class="page-heading">
        <div class="page-title">
            <div class="row align-items-center">
                <div class="col-12 col-md-8 ">
                    <h3 class="mb-0">{{ __('Settings') }}</h3>
                    <p class="text-subtitle text-muted mb-0">
                        {{ __('List of All Menus') }}
                    </p>
                    <x-breadcrumb class="mt-2">
                    <li class="breadcrumb-item"><a href="/">{{ __('Dashboard') }}</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ __('Setting') }}</li>
                </x-breadcrumb>
                </div>
                <div class="col-12 col-md-4 text-md-end mt-3 mt-md-0">
                    <a href="{{ route('settings.menus.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> {{ __('Create') }}
                    </a>
                </div>
                
            </div>
        </div>

        <section class="section">
            <x-alert></x-alert>

                

            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h5>Menus List</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive p-1">
                                <table class="table " id="data-table" width="100%">
                                    <thead>
                                        <tr>
                                            <th>{{ __('#') }}</th>
                                            <th>{{ __('Name') }}</th>
                                            <th>{{ __('Parent') }}</th>
											<th>{{ __('URL') }}</th>
											<th>{{ __('ICON') }}</th>
											<th>{{ __('SLUG') }}</th>
											<th>{{ __('TYPE') }}</th>
											<th>{{ __('VISIBILITY') }}</th>
											<th>{{ __('SORT') }}</th>
											<th>{{ __('Status') }}</th>
                                            <th>{{ __('Action') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($menus as $index => $menu)
                                            <tr>
                                                <td>{{ $index + 1 }}</td>
                                                <td>{{$menu->name}}</td>
                                                <td>{{$menu->Parent ? $menu->Parent->name : '-'}}</td>
                                                <td>{{$menu->uri}}</td>
                                                <td>{!! $menu->icon !!}</td>
                                                <td>{{$menu->slug}}</td>
                                                <td>{{$menu->menu_type}}</td>
                                                <td>
                                                    <div class="form-check form-switch">
                                                        <input class="form-check-input toggle-visibility" 
                                                            type="checkbox" 
                                                            role="switch" 
                                                            data-id="{{ $menu->id }}" 
                                                            {{ $menu->visibility == 'yes' ? 'checked' : '' }}>
                                                    </div>
                                                </td>


                                                <!-- <td>{{$menu->visibility}}</td> -->
                                                <td>{{$menu->sort}}</td>
                                                <td>{{$menu->status?'Active':'In Active'}}</td>
                                                <td>
                                                    @if($menu->menu_type === 'sub-menu')
                                                        <a href="{{ route('settings.menus.subMenu', $menu->id) }}" class="btn btn-outline-success btn-sm">
                                                            <i class="fa fa-plus-circle"></i>
                                                        </a>
                                                    @endif
                                                    <a href="{{ route('settings.menus.edit', $menu->id) }}" class="btn btn-outline-primary btn-sm">
                                                        <i class="fa fa-pencil-alt"></i>
                                                    </a>
                                                    <form action="{{ route('settings.menus.destroy', $menu->id) }}" method="post" class="d-inline"
                                                        onsubmit="return confirm('Are you sure to delete this record?')">
                                                        @csrf
                                                        @method('delete')

                                                        <button class="btn btn-outline-danger btn-sm">
                                                            <i class="ace-icon fa fa-trash-alt"></i>
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

@push('css')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" integrity="sha512-KfkfwYDsLkIlwQp6LFnl8zNdLGxu9YAA1QvwINks4PhcElQSvqcyVLLD9aMhXd13uQjoXtEKNosOWaZqXgel0g==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet"/>
@endpush

@push('js')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

    <!-- Toastr (for beautiful toast notifications) -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

  <script>
    $("#data-table").DataTable({})
    // Change visibility on switch button 
    $(document).ready(function() {
        $('.toggle-visibility').change(function() {
            var menuId = $(this).data('id');
            var visibility = $(this).is(':checked') ? 'yes' : 'no';

            $.ajax({
                url: '/settings/menus/' + menuId + '/visibility',  // <-- Update to your actual route
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    visibility: visibility
                },
                success: function(response) {
                    toastr.success(response.message || 'Visibility updated successfully.');
                },
                error: function(xhr) {
                    toastr.error('Failed to update visibility.');
                }
            });
        });
    });
</script>

@endpush
