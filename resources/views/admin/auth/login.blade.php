<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login | Yanzzo</title>

    <!-- Meta -->
    <meta name="description" content="Yanzzo Admin Panel Login">
    <meta name="robots" content="noindex, nofollow">
    <link rel="shortcut icon" href="{{ asset('image/favicon.png') }}">

    <link rel="stylesheet" href="{{ asset('assets/fonts/remix/remixicon.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/main.min.css') }}">

    <style>
        body.yanzzo-login-bg {
            min-height: 100vh;
            background:
                linear-gradient(135deg, rgba(20, 35, 78, 0.92) 0%, rgba(13, 110, 122, 0.85) 100%),
                url("{{ asset('assets/images/login-bg.jpg') }}") center / cover no-repeat fixed;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .yanzzo-login-card {
            width: 100%;
            max-width: 420px;
            background: #ffffff;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 20px 50px rgba(10, 20, 50, 0.35);
            border: 1px solid rgba(255, 255, 255, 0.14);
        }
        .yanzzo-login-brand {
            background: #f4b400;
            padding: 20px 24px;
            text-align: center;
            border-bottom: 4px solid #2d4487;
        }
        .yanzzo-login-brand img {
            height: 42px;
            width: auto;
            object-fit: contain;
        }
        .yanzzo-login-body {
            padding: 28px 28px 24px;
        }
        .yanzzo-btn-login {
            background: linear-gradient(135deg, #1b2f63 0%, #2d4487 100%);
            border: none;
            color: #ffffff;
            font-weight: 600;
            padding: 10px 16px;
            border-radius: 8px;
            transition: all 0.2s ease;
        }
        .yanzzo-btn-login:hover,
        .yanzzo-btn-login:focus {
            background: linear-gradient(135deg, #0d6e7a 0%, #2d4487 100%);
            color: #ffffff;
            box-shadow: 0 6px 16px rgba(45, 68, 135, 0.28);
        }
        .yanzzo-login-body .input-group-text {
            background-color: #f8fafc;
            color: #2d4487;
        }
        .yanzzo-login-body .form-control:focus {
            border-color: #2d4487;
            box-shadow: 0 0 0 0.2rem rgba(45, 68, 135, 0.16);
        }
    </style>
</head>

<body class="yanzzo-login-bg">
    <div class="yanzzo-login-card">
        <div class="yanzzo-login-brand">
            <img src="{{ asset('image/logo.png') }}" alt="Yanzzo">
        </div>

        <div class="yanzzo-login-body">
            <div class="text-center pb-3 mb-4 border-bottom">
                <h4 class="fw-bold mb-1" style="color: #1b2f63;">Welcome Back</h4>
                <p class="mb-0" style="color: #64748b; font-size: 13.5px;">Sign in with your administrator credentials</p>
            </div>

            <form id="loginFrm" role="form" method="post" action="{{ route('login') }}">
                {{ csrf_field() }}

                <div class="mb-3">
                    <label class="form-label fw-medium" for="email">Email Address <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="ri-mail-line"></i></span>
                        <input type="email"
                               name="email"
                               id="email"
                               value="{{ old('email') }}"
                               class="form-control @error('email') is-invalid @enderror"
                               placeholder="Enter your email"
                               autofocus>
                    </div>
                    @error("email")
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label fw-medium" for="password">Password <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="ri-lock-line"></i></span>
                        <input type="password"
                               name="password"
                               id="password"
                               class="form-control @error('password') is-invalid @enderror"
                               autocomplete="current-password"
                               placeholder="Enter password">
                        <button type="button"
                                class="btn btn-outline-secondary toggle-login-password"
                                aria-label="Toggle password visibility">
                            <i class="ri-eye-off-line"></i>
                        </button>
                    </div>
                    @error("password")
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-grid mb-3">
                    <button name="submit" type="submit" class="btn yanzzo-btn-login">
                        <i class="ri-login-box-line me-1"></i> Sign In
                    </button>
                </div>

                <div class="text-center pt-2 border-top">
                    <a href="{{ url('/') }}" class="small text-decoration-none text-muted">
                        <i class="ri-arrow-left-line me-1"></i> Back to Yanzzo Website
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script src="{{ asset('assets/js/jquery.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/jquery.validate.min.js"></script>

    <script type="text/javascript">
        $(document).on('click', '.toggle-login-password', function () {
            var $input = $('#password');
            var $icon = $(this).find('i');
            if ($input.attr('type') === 'password') {
                $input.attr('type', 'text');
                $icon.removeClass('ri-eye-off-line').addClass('ri-eye-line');
            } else {
                $input.attr('type', 'password');
                $icon.removeClass('ri-eye-line').addClass('ri-eye-off-line');
            }
        });

        if ($("#loginFrm").length > 0) {
            $("#loginFrm").validate({
                errorElement: "div",
                errorClass: "invalid-feedback d-block",
                highlight: function (element) {
                    $(element).addClass("is-invalid");
                },
                unhighlight: function (element) {
                    $(element).removeClass("is-invalid");
                },
                errorPlacement: function (error, element) {
                    var $group = element.closest(".input-group");
                    if ($group.length) {
                        error.insertAfter($group);
                    } else {
                        error.insertAfter(element);
                    }
                },
                rules: {
                    email: {
                        required: true,
                        maxlength: 50,
                        email: true,
                    },
                    password: {
                        required: true,
                    },
                },
                messages: {
                    email: {
                        required: "Please enter your email",
                        email: "Please enter a valid email address",
                        maxlength: "The email must be 50 characters or less",
                    },
                    password: {
                        required: "Please enter your password",
                    },
                },
            });
        }
    </script>
</body>
</html>
