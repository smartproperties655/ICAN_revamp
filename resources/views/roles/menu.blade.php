@extends('layouts.app')

@section('title', __('Detail Role'))

@section('content')
<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-8 order-md-1 order-last">
                <h3>{{ __('Role Menu') }}</h3>
            </div>

            <x-breadcrumb>
                <li class="breadcrumb-item">
                    <a href="/">{{ __('Dashboard') }}</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="{{ route('roles.index') }}">{{ __('Role') }}</a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">
                    {{ __('Role Menu') }}
                </li>
            </x-breadcrumb>
        </div>
    </div>

    <section class="section">
    <div class="row">
        {{-- Role Menus --}}
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5>Menus Granted to Role <span class="badge rounded-pill bg-primary badge">{{ $role->name}}</span></h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive p-1">
                        <table class="table" id="granted-table" width="100%">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Name</th>
                                    <th>URL</th>
                                    <th>SLUG</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($roleMenu as $index => $rolemenu)
                                    <tr id="role-menu-{{ $rolemenu->id }}">
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $rolemenu->menu->name }}</td>
                                        <td>{{ $rolemenu->menu->uri }}</td>
                                        <td>{{ $rolemenu->menu->slug }}</td>
                                        <td>
                                            <button class="btn btn-danger btn-sm" onclick="removeAccess({{ $rolemenu->id }})">Remove Access</button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- Menus List --}}
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5>Menus List</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive p-1">
                        <table class="table" id="menus-table" width="100%">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Name</th>
                                    <th>URL</th>
                                    <th>SLUG</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($menus as $index => $menu)
                                    <tr id="menu-{{ $menu->id }}">
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $menu->name }}</td>
                                        <td>{{ $menu->uri }}</td>
                                        <td>{{ $menu->slug }}</td>
                                        <td>
                                            <button class="btn btn-success btn-sm" onclick="grantAccess({{ $menu->id }})">Grant Access</button>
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
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js" integrity="sha512-894YE6QWD5I59HgZOGReFYm4dnWc1Qt5NtvYSaNcOP+u1T9qYdvdihz0PPSiiqn/+/3e7Jo4EaG7TubfWGUrMQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js" integrity="sha512-894YE6QWD5I59HgZOGReFYm4dnWc1Qt5NtvYSaNcOP+u1T9qYdvdihz0PPSiiqn/+/3e7Jo4EaG7TubfWGUrMQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script> -->
    <script type="text/javascript" src="https://cdn.datatables.net/v/bs5/dt-1.12.0/datatables.min.js"></script>

    <!-- Toastr (for beautiful toast notifications) -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
   
<script>
    $("#granted-table").DataTable({})
    $("#menus-table").DataTable({})

    function grantAccess(menuId) {
        $.ajax({
            url: "{{ route('roles.grantAccess') }}", 
            method: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                role_id: "{{ $roleId }}",  // you need to pass roleId from controller
                menu_id: menuId
            },
            success: function(response) {
                toastr.success('Access Granted Successfully');
                location.reload(); // optional reload, or you can dynamically update
            },
            error: function(xhr) {
                toastr.error('Failed to grant access');
            }
        });
    }

    function removeAccess(roleMenuId) {
        $.ajax({
            url: "{{ route('roles.removeAccess') }}",
            method: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                role_menu_id: roleMenuId
            },
            success: function(response) {
                toastr.success('Access Removed Successfully');
                location.reload();
            },
            error: function(xhr) {
                toastr.error('Failed to remove access');
            }
        });
    }
</script>
@endpush