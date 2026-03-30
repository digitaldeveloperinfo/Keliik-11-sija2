<!DOCTYPE html>
<html dir="ltr">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Register - Klinik 11 SIJA 2</title>
    
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('be/assets/images/favicon.png') }}" />
    <link href="{{ asset('be/assets/css/style.min.css') }}" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.materialdesignicons.com/7.3.67/css/materialdesignicons.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
                <div>
                    <div class="text-center pt-3 pb-3">
                        <span class="db">
                            <img src="{{ asset('be/assets/images/logo.png') }}" alt="logo" width="200" />
                        </span>
                    </div>

                    <form class="form-horizontal mt-3" action="{{ route('client.register.store') }}" method="POST">
                        @csrf
                        
                        {{-- Nama Lengkap --}}
                        <div class="input-group mb-3">
                            <div class="input-group-prepend">
                                <span class="input-group-text bg-success text-white h-100">
                                    <i class="mdi mdi-account fs-4"></i>
                                </span>
                            </div>
                            <input type="text" name="nama_lengkap" class="form-control form-control-lg @error('nama_lengkap') is-invalid @enderror" 
                                placeholder="Nama Lengkap" value="{{ old('nama_lengkap') }}" required />
                            @error('nama_lengkap')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Email --}}
                        <div class="input-group mb-3">
                            <div class="input-group-prepend">
                                <span class="input-group-text bg-danger text-white h-100">
                                    <i class="mdi mdi-email fs-4"></i>
                                </span>
                            </div>
                            <input type="email" name="email" class="form-control form-control-lg @error('email') is-invalid @enderror" 
                                placeholder="Email Address" value="{{ old('email') }}" required />
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Password --}}
                        <div class="input-group mb-3">
                            <div class="input-group-prepend">
                                <span class="input-group-text bg-warning text-white h-100">
                                    <i class="mdi mdi-lock fs-4"></i>
                                </span>
                            </div>
                            <input type="password" name="password" class="form-control form-control-lg @error('password') is-invalid @enderror" 
                                placeholder="Password" required />
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Confirm Password --}}
                        <div class="input-group mb-3">
                            <div class="input-group-prepend">
                                <span class="input-group-text bg-info text-white h-100">
                                    <i class="mdi mdi-lock-check fs-4"></i>
                                </span>
                            </div>
                            <input type="password" name="password_confirmation" class="form-control form-control-lg" 
                                placeholder="Confirm Password" required />
                        </div>

                        <div class="row border-top border-secondary pt-3">
                            <div class="col-12">
                                <div class="d-flex justify-content-between">
                                    <a class="btn btn-success text-white" href="{{ route('client.loginForm') }}">
                                        <i class="mdi mdi-arrow-left"></i> Back to Login
                                    </a>
                                    <button class="btn btn-info text-white" type="submit">
                                        <i class="mdi mdi-account-plus"></i> Sign Up
                                    </button>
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
        $(".preloader").fadeOut();

        // SweetAlert for Success Session
        @if(session('success'))
            Swal.fire({
                title: 'Berhasil!',
                text: "{{ session('success') }}",
                icon: 'success',
                confirmButtonText: 'Go to Login'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "{{ route('client.loginForm') }}";
                }
            });
        @endif

        // SweetAlert for Error Session
        @if(session('error'))
            Swal.fire({
                title: 'Gagal!',
                text: "{{ session('error') }}",
                icon: 'error',
                confirmButtonText: 'OK'
            });
        @endif

        // SweetAlert for Validation Errors
        @if($errors->any())
            let errorMsg = '<ul style="text-align:left;">';
            @foreach($errors->all() as $error)
                errorMsg += '<li>{{ $error }}</li>';
            @endforeach
            errorMsg += '</ul>';
            Swal.fire({
                title: 'Validasi Gagal!',
                html: errorMsg,
                icon: 'warning',
                confirmButtonText: 'OK'
            });
        @endif
    </script>
</body>
</html>
