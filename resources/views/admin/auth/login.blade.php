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
</head>

<body class="login-bg">
    <!-- Container starts -->
    <div class="container">
        <!-- Auth wrapper starts -->
        <div class="auth-wrapper">
            <!-- Form starts -->
            <form id="loginFrm" role="form" method="post" action="{{ route('login') }}">
                {{ csrf_field() }}
                <div class="auth-box">
                    <h4 class="mb-4 fw-bold">Yanzzo Admin Login</h4>
                    <div class="mb-3">
                        <label class="form-label" for="email">Your email <span class="text-danger">*</span></label>
                        <input type="email" name="email" id="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" placeholder="Enter your email" autofocus>
                        @error("email")
                            <div class="invalid-feedback d-block">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label" for="password">Your password <span class="text-danger">*</span></label>
                        <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror"
                            autocomplete="current-password" placeholder="Enter password">
                        @error("password")
                            <div class="invalid-feedback d-block">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="mb-3 d-grid gap-2">
                        <button name="submit" type="submit" class="btn btn-primary">Login</button>
                    </div>
                </div>
            </form>
            <!-- Form ends -->
        </div>
        <!-- Auth wrapper ends -->
    </div>
    <!-- Container ends -->

    <script src="{{ asset('assets/js/jquery.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/jquery.validate.min.js"></script>

    <!--Custom JavaScript -->
    <script type="text/javascript">
        if ($("#loginFrm").length > 0) {
            $("#loginFrm").validate({
                errorElement: "div",
                errorClass: "invalid-feedback",
                highlight: function (element) {
                    $(element).addClass("is-invalid");
                },
                unhighlight: function (element) {
                    $(element).removeClass("is-invalid");
                },
                errorPlacement: function (error, element) {
                    error.insertAfter(element);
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
                        email: "Please enter your valid email",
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
