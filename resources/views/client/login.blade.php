<!DOCTYPE html>
<html dir="ltr">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="keywords" content="wrappixel, admin dashboard, html css dashboard, web dashboard, bootstrap 5 admin, bootstrap 5, css3 dashboard, bootstrap 5 dashboard, Matrix lite admin bootstrap 5 dashboard, frontend, responsive bootstrap 5 admin template, Matrix admin lite design, Matrix admin lite dashboard bootstrap 5 dashboard template" />
    <meta name="description" content="Matrix Admin Lite Free Version is powerful and clean admin dashboard template, inspired from Bootstrap Framework" />
    <meta name="robots" content="noindex,nofollow" />
    <title>Matrix Admin Lite Free Versions Template by WrapPixel</title>

    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('be/assets/images/favicon.png') }}" />

    <link href="{{ asset('be/assets/css/style.min.css') }}" rel="stylesheet" />

    <script src="https://lipis.github.io/bootstrap-sweetalert/dist/sweetalert.js"></script>
    <link rel="stylesheet" href="https://lipis.github.io/bootstrap-sweetalert/dist/sweetalert.css">
</head>

<body>
    <div class="main-wrapper">
        <div class="preloader">
            <div class="lds-ripple">
                <div class="lds-pos"></div>
                <div class="lds-pos"></div>
            </div>
        </div>

        <div class="auth-wrapper d-flex no-block justify-content-center align-items-center bg-dark">
            <div class="auth-box bg-dark border-top border-secondary">
                <div id="loginform">
                    <div class="text-center pt-3 pb-3">
                        <span class="db">
                            <img src="{{ asset('be/assets/images/logo.png') }}" alt="logo" />
                        </span>
                    </div>

                    <form class="form-horizontal mt-3" action="{{ route('client.login') }}" method="POST" id="frm">
                        @csrf
                        <div class="row pb-4">
                            <div class="col-12">
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text bg-success text-white h-100" id="basic-addon1">
                                            <i class="mdi mdi-account fs-4"></i>
                                        </span>
                                    </div>
                                    <input type="email" name="email" id="email" class="form-control form-control-lg" placeholder="Email" aria-label="Email" aria-describedby="basic-addon1" required />
                                </div>

                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text bg-warning text-white h-100" id="basic-addon2">
                                            <i class="mdi mdi-lock fs-4"></i>
                                        </span>
                                    </div>
                                    <input type="password" name="password" id="password" class="form-control form-control-lg" placeholder="Password" aria-label="Password" aria-describedby="basic-addon1" required />
                                </div>
                            </div>
                        </div>

                        <div class="row border-top border-secondary mb-3">
                            <div class="col-12">
                                <div class="form-group">
                                    <div class="pt-3">
                                        <a class="btn btn-info" id="btnregister" href="{{ route('client.register') }}">
                                            Already Have Account?
                                        </a>
                                        <button class="btn btn-success float-end text-white" type="submit">
                                            Login
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('be/assets/libs/jquery/dist/jquery.min.js') }}"></script>
    <script src="{{ asset('be/assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>

    <script>
        // Preloader fade out
        $(".preloader").fadeOut();

        const frm = document.getElementById('frm');
        let email = document.getElementById('email');
        let password = document.getElementById('password');

        // Validasi email secara real-time
        email.addEventListener('keyup', function() {
            if (email.validity.typeMismatch) {
                email.setCustomValidity("Please enter a valid email address");
            } else {
                email.setCustomValidity('');
            }
        });

        // SweetAlert untuk pesan error dari session
        @if (session('email'))
            swal("Invalid!", "{{ session('email') }}", "error");
        @endif
    </script>
</body>

</html>