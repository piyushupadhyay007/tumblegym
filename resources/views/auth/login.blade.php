<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Tumblegym Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- Bootstrap CDN --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Google Fonts --}}
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(to right, #111827 50%, #1f0330 50%);
            font-family: 'Inter', sans-serif;
            color: white;
            height: 100vh;
            margin: 0;
            padding: 0;
        }

        .login-container {
            display: flex;
            height: 100%;
            background: #7B1F45;
        }

        .left-panel {
            flex: 1;
            background-color: #0f1625;
            padding: 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            border-top-right-radius: 100px;
            border-bottom-right-radius: 100px;
            box-shadow: 1px 0 0 #1f2937;
        }

        .left-panel img.logo {
            width: 150px;
            margin-bottom: 20px;
        }

        .form-label {
            color: #cbd5e0;
        }

        .form-control {
            background-color: #1f2937;
            color: white;
            border: 2px solid transparent;
            transition: border-color 0.3s;
        }

        .form-control.is-invalid {
            border-color: #e11d48 !important;
            /* red */
        }

        .form-control.is-valid {
            border-color: #22c55e !important;
            /* green */
        }

        .form-control:focus {
            background-color: #1f2937;
            box-shadow: none;
            color: white;
        }

        .btn-primary {
            background-color: #00aaff;
            border: none;
        }

        .right-panel {
            flex: 1;
            background: url('{{ asset('images/log-in.png') }}') no-repeat center center;
            background-size: cover;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            padding: 40px;
        }

        @media (max-width: 768px) {
            .login-container {
                flex-direction: column;
            }

            .right-panel {
                display: none;
            }
        }
    </style>
</head>

<body>
    <div class="login-container">
        <!-- Left Panel (Login Form) -->
        <div class="left-panel">
            <div class="text-center">
                <img src="{{ asset('images/gym-logo.png') }}" alt="Logo" class="logo">
            </div>
            <h4 class="text-white mt-4 mb-3">Welcome Back to Tumblegym</h4>

            <form method="POST" action="{{ route('login') }}" id="loginForm" novalidate>
                @csrf
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input id="email" type="email" class="form-control" name="email" required autofocus>
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label">Password</label>
                    <input id="password" type="password" class="form-control" name="password" required minlength="6">
                </div>

                <button type="submit" class="btn btn-primary w-100">
                    Sign in
                </button>
            </form>
        </div>

        <!-- Right Panel -->
        <div class="right-panel text-center"></div>
    </div>

    <script>
        // Email Regex
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        const emailInput = document.getElementById('email');
        const passwordInput = document.getElementById('password');
        const form = document.getElementById('loginForm');

        // Validate Email
        emailInput.addEventListener('input', () => {
            if (emailRegex.test(emailInput.value)) {
                emailInput.classList.add('is-valid');
                emailInput.classList.remove('is-invalid');
            } else {
                emailInput.classList.add('is-invalid');
                emailInput.classList.remove('is-valid');
            }
        });

        // Validate Password
        passwordInput.addEventListener('input', () => {
            if (passwordInput.value.length >= 3) {
                passwordInput.classList.add('is-valid');
                passwordInput.classList.remove('is-invalid');
            } else {
                passwordInput.classList.add('is-invalid');
                passwordInput.classList.remove('is-valid');
            }
        });

        // Prevent form submit if invalid
        form.addEventListener('submit', (e) => {
            if (!emailRegex.test(emailInput.value) || passwordInput.value.length < 3) {
                e.preventDefault();
                emailInput.dispatchEvent(new Event('input'));
                passwordInput.dispatchEvent(new Event('input'));
            }
        });
    </script>
</body>

</html>
