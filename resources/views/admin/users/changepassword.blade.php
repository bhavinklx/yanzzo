@extends('admin.layouts.app')

@section('title', 'Change Administrator Password | Yanzzo Admin')

@section('content')
    @php
        $initials = collect(explode(' ', trim($userDetail->name ?? 'A')))
            ->filter()
            ->take(2)
            ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
            ->implode('') ?: 'A';
    @endphp

    <!-- App hero header starts -->
    <div class="app-hero-header d-flex align-items-center">
        <!-- Breadcrumb starts -->
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item">
                <i class="ri-home-8-line lh-1 pe-3 me-3 border-end"></i>
                <a href="{{ route('dashboard') }}">Home</a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{ route('user-list') }}">Administrator List</a>
            </li>
            <li class="breadcrumb-item text-primary" aria-current="page">
                Change Password
            </li>
        </ol>
        <!-- Breadcrumb ends -->

        <div class="ms-auto">
            <a href="{{ route('user-list') }}" class="btn btn-outline-secondary btn-sm">
                <i class="ri-arrow-left-line me-1"></i> Back to List
            </a>
        </div>
    </div>
    <!-- App Hero header ends -->

    <!-- App body starts -->
    <div class="app-body">
        <div class="row justify-content-center">
            <div class="col-xl-6 col-lg-8 col-md-10">
                <div class="card shadow-sm border-0">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        <h5 class="card-title mb-0">
                            <i class="ri-lock-password-line me-2 text-primary"></i>Change Administrator Password
                        </h5>
                    </div>

                    <div class="card-body">
                        <!-- Administrator summary banner -->
                        <div class="d-flex align-items-center gap-3 p-3 rounded-3 bg-light border mb-4">
                            <div class="rounded-circle bg-primary bg-opacity-10 text-primary fw-semibold d-flex align-items-center justify-content-center flex-shrink-0"
                                 style="width: 48px; height: 48px; font-size: 1rem;">
                                {{ $initials }}
                            </div>
                            <div class="min-w-0">
                                <h6 class="mb-1 text-truncate">{{ $userDetail->name }}</h6>
                                <div class="d-flex flex-wrap gap-3 small text-muted">
                                    @if(!empty($userDetail->email))
                                        <span><i class="ri-mail-line me-1"></i>{{ $userDetail->email }}</span>
                                    @endif
                                    @if(!empty($userDetail->phone))
                                        <span><i class="ri-phone-line me-1"></i>{{ $userDetail->phone }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div id="formErrorAlert" class="alert alert-danger d-none" role="alert"></div>

                        <form id="userFrm" method="post" action="{{ route('user-changepassword-update') }}" novalidate>
                            @csrf
                            <input type="hidden" name="user_id" value="{{ $userDetail->id }}">

                            <div class="mb-3">
                                <label class="form-label" for="password">
                                    New Password <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="ri-lock-line"></i></span>
                                    <input type="password"
                                           class="form-control"
                                           name="password"
                                           id="password"
                                           placeholder="Enter new password"
                                           autocomplete="new-password">
                                    <button type="button"
                                            class="btn btn-outline-secondary toggle-password"
                                            data-target="password"
                                            aria-label="Toggle new password visibility">
                                        <i class="ri-eye-off-line"></i>
                                    </button>
                                </div>
                                <div id="msg_password" class="invalid-feedback"></div>
                                <div class="form-text text-muted mt-1">Minimum 6 characters required.</div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label" for="password_confirmation">
                                    Confirm New Password <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="ri-lock-line"></i></span>
                                    <input type="password"
                                           class="form-control"
                                           name="password_confirmation"
                                           id="password_confirmation"
                                           placeholder="Re-enter new password"
                                           autocomplete="new-password">
                                    <button type="button"
                                            class="btn btn-outline-secondary toggle-password"
                                            data-target="password_confirmation"
                                            aria-label="Toggle confirm password visibility">
                                        <i class="ri-eye-off-line"></i>
                                    </button>
                                </div>
                                <div id="msg_password_confirmation" class="invalid-feedback"></div>
                            </div>

                            <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                                <a href="{{ route('user-list') }}" class="btn btn-outline-secondary">Cancel</a>
                                <button type="submit" id="submitBtn" class="btn btn-primary">
                                    <i class="ri-save-line me-1"></i> Update Password
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- App body ends -->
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

        $('#password, #password_confirmation').on('input', function () {
            $(this).removeClass('is-invalid');
            $('#msg_' + this.id).text('').removeClass('d-block');
            $('#formErrorAlert').addClass('d-none').text('');
        });

        $('#userFrm').on('submit', function (e) {
            e.preventDefault();

            var $form = $(this);
            var formData = new FormData($form[0]);
            var $submitBtn = $('#submitBtn');

            $form.find('.is-invalid').removeClass('is-invalid');
            $form.find('.invalid-feedback').text('').removeClass('d-block');
            $('#formErrorAlert').addClass('d-none').text('');

            $submitBtn.prop('disabled', true);
            $('#loading-wrapper').fadeIn(200);

            $.ajax({
                type: 'POST',
                headers: {
                    'X-CSRF-TOKEN': "{{ csrf_token() }}",
                    'Accept': 'application/json'
                },
                url: $form.attr('action'),
                dataType: 'json',
                cache: false,
                contentType: false,
                processData: false,
                data: formData,
                success: function (response) {
                    if (response && response.redirect_url) {
                        window.location.href = response.redirect_url;
                    } else {
                        window.location.href = "{{ route('user-list') }}";
                    }
                },
                error: function (xhr) {
                    $('#loading-wrapper').fadeOut(200);
                    $submitBtn.prop('disabled', false);

                    if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                        var errors = xhr.responseJSON.errors;
                        $.each(errors, function (key, messages) {
                            var message = Array.isArray(messages) ? messages[0] : messages;
                            $('#' + key).addClass('is-invalid');
                            $('#msg_' + key).text(message).addClass('d-block');

                            if (key === 'password' && typeof message === 'string' && message.toLowerCase().indexOf('match') !== -1 && !errors.password_confirmation) {
                                $('#password_confirmation').addClass('is-invalid');
                            }
                        });
                    } else {
                        var msg = (xhr.responseJSON && xhr.responseJSON.message)
                            ? xhr.responseJSON.message
                            : 'Unable to update password. Please try again.';
                        $('#formErrorAlert').text(msg).removeClass('d-none');
                    }
                }
            });
        });
    </script>
@endsection
