<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Reset Password - Kontrakan</title>
    <link rel="icon" type="image/png" href="{{ asset('logo-favicon.png') }}">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">

    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>

<body>
    <!-- Enhanced Background -->
    <div class="position-absolute top-0 start-0 w-100 h-100 bg-pattern"></div>

    <!-- Main Container -->
    <div class="container-fluid position-relative py-4 min-vh-100 d-flex align-items-center">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12" style="max-width: 600px;">
                    <!-- Card -->
                    <div class="auth-card">
                        <!-- Logo -->
                        <div class="text-center mb-4">
                            <div class="logo-wrapper d-inline-block">
                                <img src="{{ asset('logo.png') }}" alt="Logo" class="auth-logo">
                            </div>
                        </div>

                        <!-- Title -->
                        <h2 class="auth-title text-center mb-2">Reset Password</h2>
                        <p class="auth-subtitle text-center mb-4">
                            Masukkan password baru Anda
                        </p>

                        <!-- Form -->
                        <form action="{{ route('password.update') }}" method="POST">
                            @csrf

                            <input type="hidden" name="token" value="{{ $token }}">

                            <!-- Email Input (readonly) -->
                            <div class="form-group mb-4">
                                <label for="email" class="form-label">Email Address</label>
                                <div class="input-wrapper">
                                    <span class="input-icon">
                                        <i class="fas fa-envelope"></i>
                                    </span>
                                    <input type="email" 
                                           class="form-control modern-input @error('email') is-invalid @enderror" 
                                           name="email" 
                                           id="email" 
                                           value="{{ $email ?? old('email') }}"
                                           required
                                           readonly>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Password Input -->
                            <div class="form-group mb-4">
                                <label for="password" class="form-label">Password Baru</label>
                                <div class="input-wrapper position-relative">
                                    <span class="input-icon">
                                        <i class="fas fa-lock"></i>
                                    </span>
                                    <input type="password" 
                                           class="form-control modern-input @error('password') is-invalid @enderror" 
                                           name="password" 
                                           id="password" 
                                           placeholder="Enter new password"
                                           required
                                           autofocus>
                                    <button type="button" 
                                            class="password-toggle-btn" 
                                            onclick="togglePassword('password', 'toggleIcon1')">
                                        <i class="fas fa-eye" id="toggleIcon1"></i>
                                    </button>
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <small class="text-muted">Minimal 8 karakter</small>
                            </div>

                            <!-- Password Confirmation Input -->
                            <div class="form-group mb-4">
                                <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                                <div class="input-wrapper position-relative">
                                    <span class="input-icon">
                                        <i class="fas fa-lock"></i>
                                    </span>
                                    <input type="password" 
                                           class="form-control modern-input" 
                                           name="password_confirmation" 
                                           id="password_confirmation" 
                                           placeholder="Confirm new password"
                                           required>
                                    <button type="button" 
                                            class="password-toggle-btn" 
                                            onclick="togglePassword('password_confirmation', 'toggleIcon2')">
                                        <i class="fas fa-eye" id="toggleIcon2"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <button type="submit" class="btn modern-btn w-100 mb-4">
                                <span>Reset Password</span>
                                <i class="fas fa-check ms-2"></i>
                            </button>

                            <!-- Back to Login -->
                            <div class="text-center">
                                <a href="{{ route('login') }}" class="back-link">
                                    <i class="fas fa-arrow-left me-2"></i>
                                    Back to Login
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        /* Variables */
        :root {
            --primary-blue: #071658;
            --primary-blue-hover: #0a1d75;
            --accent-yellow: #FDB715;
            --accent-yellow-hover: #e6a303;
            --white: #ffffff;
            --gray-50: #f9fafb;
            --gray-100: #f3f4f6;
            --gray-200: #e5e7eb;
            --gray-300: #d1d5db;
            --gray-400: #9ca3af;
            --gray-500: #6b7280;
            --gray-600: #4b5563;
            --gray-700: #374151;
            --gray-800: #1f2937;
            --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            --shadow-xl: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #e8eef5 100%);
            min-height: 100vh;
        }

        .bg-pattern {
            background-image: 
                radial-gradient(circle at 20% 50%, rgba(7, 22, 88, 0.03) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(253, 183, 21, 0.03) 0%, transparent 50%);
        }

        .auth-card {
            background: white;
            border-radius: 24px;
            padding: 3rem 2.5rem;
            box-shadow: var(--shadow-xl);
            border: 1px solid var(--gray-200);
        }

        .logo-wrapper {
            background: linear-gradient(135deg, rgba(253, 183, 21, 0.1), rgba(7, 22, 88, 0.05));
            padding: 1.5rem;
            border-radius: 20px;
        }

        .auth-logo {
            height: 70px;
            width: auto;
            filter: drop-shadow(0 4px 6px rgba(0, 0, 0, 0.1));
        }

        .auth-title {
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary-blue);
        }

        .auth-subtitle {
            color: var(--gray-600);
            font-size: 0.95rem;
        }

        .form-label {
            font-weight: 600;
            color: var(--gray-700);
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
        }

        .input-wrapper {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--accent-yellow);
            font-size: 1.1rem;
            z-index: 2;
        }

        .modern-input {
            width: 100%;
            padding: 0.875rem 1rem 0.875rem 3.25rem;
            border: 2px solid var(--gray-300);
            border-radius: 12px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: var(--white);
        }

        .modern-input:focus {
            outline: none;
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 4px rgba(7, 22, 88, 0.1);
        }

        .modern-input::placeholder {
            color: var(--gray-400);
        }

        .modern-input[readonly] {
            background-color: var(--gray-100);
            cursor: not-allowed;
        }

        .password-toggle-btn {
            position: absolute;
            right: 18px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--gray-500);
            cursor: pointer;
            padding: 0.5rem;
            transition: color 0.3s ease;
            z-index: 2;
        }

        .password-toggle-btn:hover {
            color: var(--accent-yellow);
        }

        .modern-btn {
            padding: 1rem 1.5rem;
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--primary-blue-hover) 100%);
            border: none;
            border-radius: 12px;
            color: white;
            font-size: 1.05rem;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(7, 22, 88, 0.3);
        }

        .modern-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(7, 22, 88, 0.4);
            color: white;
        }

        .modern-btn:active {
            transform: translateY(0);
        }

        .back-link {
            color: var(--primary-blue);
            text-decoration: none;
            font-weight: 600;
            font-size: 0.95rem;
            transition: color 0.3s ease;
        }

        .back-link:hover {
            color: var(--accent-yellow);
        }

        @media (max-width: 575.98px) {
            .auth-card {
                padding: 2rem 1.5rem;
            }

            .auth-logo {
                height: 50px;
            }

            .auth-title {
                font-size: 1.5rem;
            }
        }
    </style>

    <script>
        function togglePassword(inputId, iconId) {
            const passwordInput = document.getElementById(inputId);
            const toggleIcon = document.getElementById(iconId);

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }
    </script>
</body>

</html>
