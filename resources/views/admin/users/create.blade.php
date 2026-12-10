@extends("admin.layouts.app")
@section('title', 'Add Administrator | Yanzzo Admin')
@section('content')
    <!-- App hero header starts -->
    <div class="app-hero-header d-flex align-items-center">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item">
                <i class="ri-home-8-line lh-1 pe-3 me-3 border-end"></i>
                <a href="{{ route("dashboard") }}">Home</a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{ route("user-list") }}">Administrator List</a>
            </li>
            <li class="breadcrumb-item text-primary" aria-current="page">
                Add Administrator
            </li>
        </ol>
    </div>
    <!-- App Hero header ends -->

    <!-- App body starts -->
    <form id="userFrm" method="post" action="{{ route("user-insert") }}">
        {{ csrf_field() }}
        <div class="app-body">
            <div class="row gx-3">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Add Administrator</h5>
                        </div>
                        <div class="card-body">
                            <div class="row gx-3">
                                <div class="col-xxl-4 col-lg-6 col-sm-6">
                                    <div class="mb-3">
                                        <label class="form-label" for="name">Administrator Name <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="name" name="name" placeholder="Enter Administrator Name">
                                        <div class="invalid-feedback" id="msg_name"></div>
                                    </div>
                                </div>
                                <div class="col-xxl-4 col-lg-6 col-sm-6">
                                    <div class="mb-3">
                                        <label class="form-label" for="email">Administrator Email <span class="text-danger">*</span></label>
                                        <input type="email" class="form-control" id="email" name="email" placeholder="Enter email address">
                                        <div class="invalid-feedback" id="msg_email"></div>
                                    </div>
                                </div>
                                <div class="col-xxl-4 col-lg-6 col-sm-6">
                                    <div class="mb-3">
                                        <label class="form-label" for="phone">Administrator Phone <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="phone" name="phone" placeholder="Enter phone number" maxlength="10">
                                        <div class="invalid-feedback" id="msg_phone"></div>
                                    </div>
                                </div>
                                <div class="col-xxl-4 col-lg-6 col-sm-6">
                                    <div class="mb-3">
                                        <label class="form-label" for="roles">Role Type <span class="text-danger">*</span></label>
                                        <select class="form-select" id="roles" name="roles[]">
                                            <option value="">Select Role</option>
                                            @if(is_array($roleDetail) && count($roleDetail) > 0)
                                                @foreach($roleDetail as $role)
                                                    <option value="{{ $role }}">{{ $role }}</option>
                                                @endforeach
                                            @endif
                                        </select>
                                        <div class="invalid-feedback" id="msg_roles"></div>
                                    </div>
                                </div>
                                <div class="col-xxl-4 col-lg-6 col-sm-6">
                                    <div class="mb-3">
                                        <label class="form-label" for="password">Password <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="ri-lock-line"></i></span>
                                            <input type="password" class="form-control" id="password" name="password" autocomplete="new-password" placeholder="Enter password">
                                            <button type="button" class="btn btn-outline-secondary toggle-password" data-target="password" aria-label="Toggle password visibility">
                                                <i class="ri-eye-off-line"></i>
                                            </button>
                                        </div>
                                        <div class="invalid-feedback" id="msg_password"></div>
                                    </div>
                                </div>
                                <div class="col-xxl-4 col-lg-6 col-sm-6">
                                    <div class="mb-3">
                                        <label class="form-label" for="password_confirmation">Confirm Password <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="ri-lock-line"></i></span>
                                            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" autocomplete="new-password" placeholder="Confirm password">
                                            <button type="button" class="btn btn-outline-secondary toggle-password" data-target="password_confirmation" aria-label="Toggle confirm password visibility">
                                                <i class="ri-eye-off-line"></i>
                                            </button>
                                        </div>
                                        <div class="invalid-feedback" id="msg_password_confirmation"></div>
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <div class="d-flex gap-2 justify-content-end pt-2 border-top">
                                        <a href="{{ route("user-list") }}" class="btn btn-outline-secondary">Cancel</a>
                                        <button type="submit" name="submit" class="btn btn-primary">Add Administrator</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection

@section('page-js')
    <script type="text/javascript">
        $(document).on('click', '.toggle-password', function () {
            var targetId = $(this).data('target');
            var $input = $('#' + targetId);
            var $icon = $(this).find('i');
            if ($input.attr('type') === 'password') {
                $input.attr('type', 'text');
                $icon.removeClass('ri-eye-off-line').addClass('ri-eye-line');
            } else {
                $input.attr('type', 'password');
                $icon.removeClass('ri-eye-line').addClass('ri-eye-off-line');
            }
        });

        $('#userFrm').submit(function(e) {
            e.preventDefault();

            $('#loading-wrapper').fadeIn(200);
            let formData = new FormData(this);
            $('.is-invalid').removeClass('is-invalid');
            $('.invalid-feedback').html('').removeClass('d-block');

            $.ajax({
                url: $(this).attr('action'),
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(res) {
                    $('#loading-wrapper').fadeOut(200);
                    window.location.href = res.redirect_url;
                },
                error: function(xhr) {
                    if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                        $.each(xhr.responseJSON.errors, function(key, val) {
                            $('#' + key).addClass('is-invalid');
                            $('#msg_' + key).html(val[0]).addClass('d-block');
                        });
                    }
                    $('#loading-wrapper').fadeOut(200);
                }
            });
        });
    </script>
@endsection
