<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Create | Towers Rotana</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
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
            max-width: 1200px;
            width: 100%;
        }

        .login-image {
            padding: 0;
        }

        .login-image img {
            object-fit: cover;
            width: 100%;
            height: 100%;
        }

        .login-card {
            padding: 2rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            height: 100%;
        }

        .logo-text {
            font-size: 1.8rem;
            font-weight: 700;
            color: #1877f2;
            text-align: center;
            margin-bottom: 1rem;
        }

        .logo-text span {
            color: #f4c20d;
        }

        .position-relative {
            margin-bottom: 15px;
        }

        .form-control {
            border-radius: 12px;
            padding-left: 2.5rem;
            height: 45px;
            border: 1px solid #ccc;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: #007bff;
            box-shadow: 0 0 0 0.25rem rgba(0, 123, 255, 0.2);
        }

        .input-icon {
            position: absolute;
            top: 50%;
            left: 14px;
            transform: translateY(-50%);
            color: #6c757d;
            font-size: 1rem;
            pointer-events: none;
        }

        .password-toggle {
            position: absolute;
            top: 50%;
            right: 14px;
            transform: translateY(-50%);
            cursor: pointer;
            color: #6c757d;
        }

        .btn-register {
            background-color: #1877f2;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            height: 45px;
            width: 100%;
        }

        .btn-register:hover {
            background-color: #0d6efd;
        }

        .divider {
            display: flex;
            align-items: center;
            text-align: center;
            color: #6c757d;
            margin-top: 20px;
            margin-bottom: 10px;
        }

        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid #ccc;
        }

        .divider:not(:empty)::before {
            margin-right: 0.75em;
        }

        .divider:not(:empty)::after {
            margin-left: 0.75em;
        }

        a {
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }

        @media (max-width: 768px) {
            .login-image {
                display: none;
            }
        }
    </style>
</head>

<body>

    <div class="container login-section">
        <div class="row min-vh-100">
            <div class="col-md-8 login-image">
                <img src="{{ asset('img/towersrotana.jpg') }}" alt="Towers Rotana">
            </div>

            <div class="col-md-4 d-flex align-items-center justify-content-center">
                <div class="login-card w-100" style="max-width: 380px;">
                    <div class="logo-text">Hayat<span>·</span>in</div>

                    <form action="{{ route('sign') }}" method="post">
                        @csrf
                        <div class="position-relative">
                            <i class="bi bi-person input-icon"></i>
                            <input type="text" class="form-control" name="name" placeholder="Your Name" required>
                        </div>

                        <div class="position-relative">
                            <i class="bi bi-envelope input-icon"></i>
                            <input type="email" class="form-control" name="email" placeholder="Email Address" required>
                        </div>

                        <div class="position-relative">
                            <i class="bi bi-telephone input-icon"></i>
                            <input type="text" class="form-control" name="phone" placeholder="+971  Mobile Number" required>
                        </div>

                        <div class="position-relative">
                            <i class="bi bi-lock input-icon"></i>
                            <input type="password" class="form-control" name="password" id="password" placeholder="Password" required>
                            <i class="bi bi-eye password-toggle" id="togglePassword"></i>
                        </div>

                        <div class="position-relative">
                            <i class="bi bi-lock input-icon"></i>
                            <input type="password" class="form-control" name="password_confirmation" placeholder="Confirm Password" required>
                        </div>

                        <div class="position-relative">
                            <i class="bi bi-stars input-icon"></i>
                            <input type="text" class="form-control" name="refid" placeholder="Referral ID">
                        </div>

                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" id="policyCheck" required>
                            <label class="form-check-label" for="policyCheck">
                                I agree with <a href="#">Privacy Policy</a> and <a href="#">Terms of Use</a>
                            </label>
                        </div>

                        <button type="submit" class="btn btn-register">Register</button>

                        <div class="divider fw-bold">Have an Account?</div>
                        <div class="text-center">
                            <a href="{{route('login')}}" class="text-muted">Continue with Login</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const togglePassword = document.querySelector('#togglePassword');
        const password = document.querySelector('#password');

        togglePassword.addEventListener('click', function() {
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
            this.classList.toggle('bi-eye');
            this.classList.toggle('bi-eye-slash');
        });
    </script>

</body>

</html>