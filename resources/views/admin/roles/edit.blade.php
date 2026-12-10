@extends("admin.layouts.app")
@section('title', 'Edit Role | Yanzzo Admin')
@section('content')
    <!-- App hero header starts -->
    <div class="app-hero-header d-flex align-items-center">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item">
                <i class="ri-home-8-line lh-1 pe-3 me-3 border-end"></i>
                <a href="{{ route("dashboard") }}">Home</a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{ route("role-list") }}">Role List</a>
            </li>
            <li class="breadcrumb-item text-primary" aria-current="page">
                Edit Role
            </li>
        </ol>
    </div>
    <!-- App Hero header ends -->

    <!-- App body starts -->
    <form id="roleFrm" method="post" action="{{ route('role-update') }}">
        <input type="hidden" name="role_id" value="{{ $role->id }}">
        {{ csrf_field() }}
        <div class="app-body">
            <div class="row gx-3">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Edit Role</h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-4">
                                <label class="form-label" for="name">Role Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="name" name="name" placeholder="Enter Role Name" value="{{ $role->name }}">
                                <div class="invalid-feedback" id="msg_name"></div>
                            </div>

                            @include('admin.roles._permission-grid', ['groupedPermissions' => $groupedPermissions, 'selectedIds' => $rolePermissions])

                            <div class="d-flex gap-2 justify-content-end pt-3 border-top">
                                <a href="{{ route("role-list") }}" class="btn btn-outline-secondary">Cancel</a>
                                <button type="submit" name="submit" class="btn btn-primary">Update Role</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection

@section('page-js')
    @include('admin.roles._form-scripts')
@endsection
