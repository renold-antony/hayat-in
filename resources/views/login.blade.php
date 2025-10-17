<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | Hayat in</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">


    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #007bff 0%, #00c6ff 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
        }

        .login-section {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            max-width: 1500px;
            width: 100%;
        }

        .login-image {
            min-height: 200px;
            display: flex;
        }

        .login-image img {
            object-fit: cover;
            width: 100%;
            height: 100%;
            display: block;
        }


        .login-card {
            padding: 2.5rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-card h2 {
            font-weight: 700;
            margin-bottom: 1.5rem;
            color: #333;
        }

        .form-label {
            font-weight: 500;
            margin-bottom: 0.3rem;
        }

        .form-control {
            padding: 0.7rem 1rem;
            border-radius: 8px;
            border: 1px solid #ccc;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: #007bff;
            box-shadow: 0 0 0 0.25rem rgba(0, 123, 255, 0.2);
        }

        .btn-primary {
            width: 100%;
            padding: 0.75rem;
            font-size: 1rem;
            font-weight: 600;
            border-radius: 8px;
            background: linear-gradient(135deg, #007bff, #00c6ff);
            border: none;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(0, 123, 255, 0.4);
        }

        .register-link {
            font-size: 0.9rem;
            margin-top: 1rem;
            text-align: right;
        }

        .register-link a {
            text-decoration: none;
            color: #007bff;
            transition: color 0.3s ease;
        }

        .register-link a:hover {
            color: #0056b3;
        }

        .email-icon {
            position: absolute;
            top: 50%;
            left: 12px;
            /* Distance from left edge */
            transform: translateY(-50%);
            width: 18px;
            height: 18px;
            pointer-events: none;
            /* Prevent the icon from blocking input clicks */
            opacity: 0.7;
        }

        .password-icon-left {
            position: absolute;
            top: 50%;
            left: 12px;
            transform: translateY(-50%);
            width: 18px;
            height: 18px;
            pointer-events: none;
            opacity: 0.7;
        }

        .password-icon-right {
            position: absolute;
            top: 50%;
            right: 12px;
            transform: translateY(-50%);
            font-size: 18px;
            color: #6c757d;
            /* Bootstrap gray */
        }



        @media (max-width: 768px) {
            .login-image {
                display: none;
            }
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="row login-section">
            <div class="col-md-8 login-image p-0">
                <img src="{{ asset('img/towersrotana.jpg') }}" alt="Towers Rotana" class="img-fluid h-100 w-100 object-fit-cover">
            </div>


            <div class="col-md-4 login-card">
                <h2 class="text-center text-primary">Hayat in</h2>

                @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                </div>
                @endif

                <form action="{{ route('check') }}" method="post">
                    @csrf
                    <div class="mb-3">
                        <!-- <label for="email" class="form-label">Email address</label> -->
                        <div class="mb-3 position-relative">
                            <input type="text"
                                class="form-control ps-5"
                                name="email"
                                id="email"
                                placeholder="Enter your email"
                                required>
                            <img src="{{ asset('img/email.png') }}"
                                alt="email icon"
                                class="email-icon">
                        </div>

                    </div>

                    <div class="mb-3 position-relative">
                        <div class="mb-3 position-relative">
                            <input type="password"
                                class="form-control ps-5 pe-5"
                                name="password"
                                id="password"
                                placeholder="Enter your password"
                                required>

                            <img src="{{ asset('img/approved.png') }}"
                                alt="password icon"
                                class="password-icon-left">

                            <i class="bi bi-eye password-icon-right" id="togglePassword" style="cursor: pointer;"></i>
                        </div>

                    </div>


                    <button type="submit" class="btn btn-primary mt-2">Login</button>
                </form>

                <div class="register-link">
                    <span><b>Forgotn Password?</b></span>
                </div>
                <div class="text-center">
                    <h2>
                        <img src="https://www.gstatic.com/images/branding/product/1x/gsa_64dp.png"
                            alt="Google icon"
                            style="width: 30px; height: 30px; vertical-align: middle; margin-right: 8px;">

                    </h2>
                </div>
                <h5 class="text-center ">New user?</h5>

                <div class="text-center">
                    <a href="{{route('reg')}}" class="text-muted">Create a new account</a>
                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
    <script>
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');

        togglePassword.addEventListener('click', function() {
            const isPassword = passwordInput.getAttribute('type') === 'password';
            passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
            this.classList.toggle('bi-eye');
            this.classList.toggle('bi-eye-slash');
        });
    </script>


</body>

</html>