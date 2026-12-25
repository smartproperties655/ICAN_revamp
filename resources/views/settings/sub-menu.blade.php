@extends('layouts.app')

@section('title', __('Settings Menus'))

@section('content')
<div class="page-heading">
    <div class="page-title">
        <div class="row align-items-center">
            <div class="col-12 col-md-8">
                <h3 class="mb-0">{{ __('Settings') }}</h3>
                <x-breadcrumb class="mt-2">
                    <li class="breadcrumb-item"><a href="/">{{ __('Dashboard') }}</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ __('Setting') }}</li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('settings.menus') }}">{{ __('Menus') }}</a>
                    </li>
                </x-breadcrumb>
            </div>
        </div>
    </div>

    <section class="section">
        <x-alert></x-alert>

        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title"><i class="bi bi-plus-circle"></i> Add New Sub-Menu Record for: <span class="badge rounded-pill bg-primary badge">{{$currentUrl->name}}</span> </h3>
                    </div>
                    <div class="card-body">
                        <form id="menu-form" action="{{ route('settings.menus.storeSubMenu') }}" method="POST">
                            @csrf
                            <input type="hidden" name="_method" id="form-method" value="POST">
                            <input type="hidden" name="parent_id" value="{{$currentUrl->id}}">
                            <input type="hidden" name="menu_type" value="main-menu">
                            <input type="hidden" name="menu_id" id="menu_id" value="">

                            <div class="row mb-2">
                                <!-- Name -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="name">{{ __('Name') }}</label>
                                        <input type="text" name="name" id="name" class="form-control" required>
                                    </div>
                                </div>

                                <!-- Icon -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="icon">Icon</label>
                                        <input type="text" id="icon" name="icon" class="form-control" value="{{ $currentUrl->icon }}" readonly>
                                    </div>
                                </div>

                                <!-- Sort -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="sort">{{ __('Sort') }}</label>
                                        <input type="number" name="sort" id="sort" class="form-control" required>
                                    </div>
                                </div>

                                <!-- URL -->
                                <div class="col-md-6" id="url-section">
                                    <div class="form-group">
                                        <label for="submit-to">{{ __('URL') }}</label>
                                        <input type="text" id="route-search" class="form-control mb-2" placeholder="Search route...">
                                        <input type="hidden" name="method" id="method">

                                        <div class="border rounded p-2" style="max-height: 200px; overflow-y: auto;" id="route-list">
                                            @foreach ($uris as $uri)
                                                @php
                                                    $method = strtoupper(explode(',', $uri->method)[0]);
                                                    $badgeClass = match($method) {
                                                        'GET' => 'bg-success',
                                                        'POST' => 'bg-danger',
                                                        'PUT', 'PATCH' => 'bg-warning text-dark',
                                                        'DELETE' => 'bg-dark',
                                                        default => 'bg-secondary',
                                                    };
                                                @endphp

                                                <div class="custom-control custom-radio mb-2 route-item 
                                                    {{ $uri->is_assigned ? 'bg-light text-muted border border-danger rounded px-2 py-1 opacity-75' : '' }}">
                                                    <input type="radio"
                                                        class="custom-control-input route-radio"
                                                        id="route-{{ md5($uri->uri) }}"
                                                        name="uri"
                                                        value="{{ $uri->uri }}"
                                                        data-method="{{ $method }}"
                                                        {{ $uri->is_assigned ? 'disabled' : '' }}>
                                                    <label class="custom-control-label d-inline-flex justify-content-between align-items-center w-100"
                                                        for="route-{{ md5($uri->uri) }}">
                                                        <span>{{ $uri->uri }}</span>
                                                        <span class="badge {{ $badgeClass }} ms-2">{{ $method }}</span>
                                                        @if($uri->is_assigned)
                                                            <span class="badge bg-secondary ms-2">Already Used</span>
                                                        @endif
                                                    </label>
                                                </div>
                                            @endforeach
                                        </div>

                                    </div>
                                </div>

                                <!-- Slug -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="slug">{{ __('Slug') }}</label>
                                        <input type="text" name="slug" id="slug" class="form-control" placeholder="Slug">
                                    </div>
                                </div>

                                <!-- Visibility -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="visibility">{{ __('Visibility') }}</label>
                                        <div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="visibility" id="visibility_yes" value="yes" checked>
                                                <label class="form-check-label" for="visibility_yes">{{ __('Yes') }}</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="visibility" id="visibility_no" value="no">
                                                <label class="form-check-label" for="visibility_no">{{ __('No') }}</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Status -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="status">{{ __('Status') }}</label>
                                        <select class="form-select" name="status" id="status" required>
                                            <option value="" disabled selected>-- Select status --</option>
                                            <option value="1">Active</option>
                                            <option value="0">Inactive</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <button type="submit" id="submit-btn" class="btn btn-primary">{{ __('Save') }}</button>
                            <button type="button" id="cancel-edit" class="btn btn-secondary d-none">Cancel Edit</button>
                        </form>

                    </div>
                </div>

                <!-- Menu Listing -->
                <div class="card">
                    <div class="card-header">
                        <h5>Sub-Menus List for: <span class="badge rounded-pill bg-primary badge">{{$currentUrl->name}}</span></h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive p-1">
                            <table class="table" id="data-table" width="100%">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Name</th>
                                        <th>URL</th>
                                        <th>ICON</th>
                                        <th>SLUG</th>
                                        <th>Visibility</th>
                                        <th>Sort</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($parentMenus as $index => $menu)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $menu->name }}</td>
                                            <td>{{ $menu->uri }}</td>
                                            <td>{!! $menu->icon !!}</td>
                                            <td>{{ $menu->slug }}</td>
                                            <td>
                                                <div class="form-check form-switch">
                                                    <input class="form-check-input toggle-visibility" type="checkbox"
                                                        role="switch" data-id="{{ $menu->id }}"
                                                        {{ $menu->visibility == 'yes' ? 'checked' : '' }}>
                                                </div>
                                            </td>
                                            <td>{{ $menu->sort }}</td>
                                            <td>{{ $menu->status ? 'Active' : 'Inactive' }}</td>
                                            <td>
                                                <a href="#" 
                                                    class="btn btn-outline-primary btn-sm btn-edit"
                                                    data-menu='@json($menu)'>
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
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css"/>
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet"/>
@endpush

@push('js')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

<script>
$(document).ready(function () {
    $("#data-table").DataTable({});

    // Select route & fill slug
    $(document).on('change', '.route-radio', function () {
        let uri = $(this).val();
        let method = $(this).data('method');
        $('#method').val(method);
        $('#slug').val(uri).prop('readonly', true);
    });

    // Allow manual slug edit
    $('#slug').on('input', function() {
        if (!$(this).val()) $(this).prop('readonly', false);
    });

    // Filter routes dynamically
    $('#route-search').on('keyup', function () {
        let term = $(this).val().toLowerCase();
        $('#route-list .route-item').each(function () {
            let text = $(this).text().toLowerCase();
            $(this).toggle(text.indexOf(term) > -1);
        });
    });

    // Toggle visibility AJAX
    $('.toggle-visibility').change(function () {
        var menuId = $(this).data('id');
        var visibility = $(this).is(':checked') ? 'yes' : 'no';
        $.ajax({
            url: '/settings/menus/' + menuId + '/visibility',
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                visibility: visibility
            },
            success: function (response) {
                toastr.success(response.message || 'Visibility updated successfully.');
            },
            error: function () {
                toastr.error('Failed to update visibility.');
            }
        });
    });

    // ✅ Handle Edit Click
    $(document).on('click', '.btn-edit', function(e) {
        e.preventDefault();
        const menu = $(this).data('menu');

        // Fill form fields
        $('#menu_id').val(menu.id);
        $('#name').val(menu.name);
        $('#slug').val(menu.slug);
        $('#sort').val(menu.sort);
        $('#method').val(menu.method);
        $('#status').val(menu.status);
        $(`input[name="visibility"][value="${menu.visibility}"]`).prop('checked', true);
        $(`.route-radio[value="${menu.uri}"]`).prop('checked', true);

        // Change form to edit mode
        $('#menu-form').attr('action', '/settings/sub-menu/' + menu.id);
        $('#form-method').val('PUT');
        $('#submit-btn').text('Update');
        $('#cancel-edit').removeClass('d-none');

        toastr.info('Editing menu: ' + menu.name);
        $('html, body').animate({ scrollTop: $('#menu-form').offset().top - 100 }, 400);
    });

    // ✅ Cancel Edit
    $('#cancel-edit').click(function() {
        $('#menu-form')[0].reset();
        $('#menu_id').val('');
        $('#form-method').val('POST');
        $('#menu-form').attr('action', '{{ route('settings.menus.storeSubMenu') }}');
        $('#submit-btn').text('Save');
        $(this).addClass('d-none');
    });
});

</script>
@endpush
