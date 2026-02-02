@auth
    @if (auth()->user())
        <script>
            window.location.href = "{{ route('admin.dashboard') }}";
        </script>
    @endif
@else
    <!DOCTYPE html>
    <html lang="id">

    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <title>{{ $title ?? 'Kontrakan' }}</title>
        <link rel="icon" type="image/png" href="{{ asset('logo-favicon.png') }}">

        <!-- Bootstrap 4 CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">

        <!-- Font Awesome Icons -->
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">

        <!-- jQuery (required for Bootstrap 4) -->
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

        <!-- Bootstrap 4 JavaScript Bundle with Popper -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

        @vite(['resources/sass/app.scss', 'resources/js/app.js'])

        @yield('css')
    </head>

    <body>
        <!-- Enhanced Background -->
        <div class="position-absolute w-100 h-100 bg-pattern" style="top: 0; left: 0;"></div>

        <!-- Main Container -->
        <div class="container-fluid position-relative py-4 min-vh-100 d-flex align-items-center">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-12" style="max-width: 1200px;">
                        <!-- Redesigned Card Layout -->
                        <div class="login-container">
                            <!-- Unified Header with Logo -->
                            <div class="company-header text-center mb-4">
                                <div class="logo-wrapper d-inline-block">
                                    <img src="{{ asset('logo.png') }}" alt="Logo" class="main-logo">
                                </div>
                                <h1 class="company-title mt-3 mb-2">Kos Kontrakan</h1>
                                <p class="company-info">
                                    <i class="fas fa-map-marker-alt mr-2"></i>Kp. Curug Dog-Dog RT06/RW02, Sukamenak, Kec. Margahayu, Kabupaten Bandung, Jawa Barat 40228
                                </p>
                                <p class="company-contact">
                                    <i class="fas fa-phone-alt mr-2"></i>TLP/FAX: (081) 9080 80889
                                </p>
                            </div>

                            <!-- Main Card Container -->
                            <div class="main-card shadow-lg">
                                <div class="row no-gutters">
                                    <!-- Left Panel: Welcome Section (35%) -->
                                    <div class="col-lg-5">
                                        <div class="welcome-panel h-100 d-flex flex-column justify-content-center align-items-center p-5">
                                            <!-- Decorative Pattern -->
                                            <div class="pattern-overlay"></div>
                                            
                                            <div class="welcome-content text-center position-relative">
                                                <!-- Logo with consistent styling -->
                                                <div class="welcome-logo-container mb-4">
                                                    <div class="logo-glow"></div>
                                                    <img src="{{ asset('logo.png') }}" alt="Welcome" class="welcome-logo">
                                                </div>
                                                
                                                <h2 class="welcome-title mb-3">Join Us Today!</h2>
                                                <p class="welcome-subtitle mb-4">Create your account and find your perfect home</p>
                                                
                                                <!-- Decorative Elements -->
                                                <div class="decorative-dots">
                                                    <span></span>
                                                    <span></span>
                                                    <span></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Right Panel: Register Form (65%) -->
                                    <div class="col-lg-7">
                                        <div class="form-panel h-100 p-5">
                                            <div class="form-wrapper">
                                                <h2 class="form-title text-center mb-2">Create Account</h2>
                                                <p class="form-subtitle text-center mb-4">Fill in your details to get started</p>

                                                <form action="{{ route('register') }}" method="POST" enctype="multipart/form-data">
                                                    @csrf
                                                    @method('POST')

                                                    <!-- Name Input -->
                                                    <div class="form-group mb-3">
                                                        <label for="name" class="form-label">Full Name</label>
                                                        <div class="input-wrapper">
                                                            <span class="input-icon">
                                                                <i class="fas fa-user"></i>
                                                            </span>
                                                            <input type="text" 
                                                                   class="form-control modern-input @error('name') is-invalid @enderror" 
                                                                   name="name" 
                                                                   id="name" 
                                                                   placeholder="Enter your full name"
                                                                   value="{{ old('name') }}"
                                                                   required>
                                                            @error('name')
                                                                <div class="invalid-feedback">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                    </div>

                                                    <!-- Email Input -->
                                                    <div class="form-group mb-3">
                                                        <label for="email" class="form-label">Email Address</label>
                                                        <div class="input-wrapper">
                                                            <span class="input-icon">
                                                                <i class="fas fa-envelope"></i>
                                                            </span>
                                                            <input type="email" 
                                                                   class="form-control modern-input @error('email') is-invalid @enderror" 
                                                                   name="email" 
                                                                   id="email" 
                                                                   placeholder="Enter your email"
                                                                   value="{{ old('email') }}"
                                                                   required>
                                                            @error('email')
                                                                <div class="invalid-feedback">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                    </div>

                                                    <!-- Password Input -->
                                                    <div class="form-group mb-3">
                                                        <label for="password" class="form-label">Password</label>
                                                        <div class="input-wrapper position-relative">
                                                            <span class="input-icon">
                                                                <i class="fas fa-lock"></i>
                                                            </span>
                                                            <input type="password" 
                                                                   class="form-control modern-input @error('password') is-invalid @enderror" 
                                                                   name="password" 
                                                                   id="password" 
                                                                   placeholder="Enter your password"
                                                                   required>
                                                            <button type="button" 
                                                                    class="password-toggle-btn" 
                                                                    onclick="togglePassword('password', 'toggleIcon')">
                                                                <i class="fas fa-eye" id="toggleIcon"></i>
                                                            </button>
                                                            @error('password')
                                                                <div class="invalid-feedback">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                    </div>

                                                    <!-- Confirm Password Input -->
                                                    <div class="form-group mb-4">
                                                        <label for="password_confirmation" class="form-label">Confirm Password</label>
                                                        <div class="input-wrapper position-relative">
                                                            <span class="input-icon">
                                                                <i class="fas fa-lock"></i>
                                                            </span>
                                                            <input type="password" 
                                                                   class="form-control modern-input @error('password_confirmation') is-invalid @enderror" 
                                                                   name="password_confirmation" 
                                                                   id="password_confirmation" 
                                                                   placeholder="Confirm your password"
                                                                   required>
                                                            <button type="button" 
                                                                    class="password-toggle-btn" 
                                                                    onclick="togglePassword('password_confirmation', 'toggleIconConfirm')">
                                                                <i class="fas fa-eye" id="toggleIconConfirm"></i>
                                                            </button>
                                                        </div>
                                                    </div>

                                                    <!-- Submit Button -->
                                                    <button type="submit" class="btn modern-btn btn-block mb-4">
                                                        <span>Create Account</span>
                                                        <i class="fas fa-user-plus ml-2"></i>
                                                    </button>

                                                    <!-- Login Link -->
                                                    <div class="text-center">
                                                        <p class="register-text">
                                                            Already have an account? 
                                                            <a href="{{ route('login') }}" class="register-link">Sign In</a>
                                                        </p>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <style>
            /* ========================================
               VARIABLES - Consistent Color System
               ======================================== */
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
                --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
                --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
                --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
                --shadow-xl: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
            }

            /* ========================================
               BASE STYLES
               ======================================== */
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

            /* ========================================
               HEADER SECTION - Unified Logo
               ======================================== */
            .company-header {
                background: rgba(255, 255, 255, 0.9);
                backdrop-filter: blur(10px);
                -webkit-backdrop-filter: blur(10px);
                border-radius: 24px;
                padding: 2rem 1.5rem;
                box-shadow: var(--shadow-md);
                border: 1px solid rgba(253, 183, 21, 0.1);
            }

            .logo-wrapper {
                background: linear-gradient(135deg, rgba(253, 183, 21, 0.1), rgba(7, 22, 88, 0.05));
                padding: 1.5rem;
                border-radius: 20px;
                display: inline-block;
            }

            .main-logo {
                height: 80px;
                width: auto;
                filter: drop-shadow(0 4px 6px rgba(0, 0, 0, 0.1));
                -webkit-filter: drop-shadow(0 4px 6px rgba(0, 0, 0, 0.1));
                animation: gentleFloat 4s ease-in-out infinite;
            }

            .company-title {
                font-size: 2rem;
                font-weight: 700;
                color: var(--primary-blue);
                margin: 0;
                letter-spacing: -0.5px;
            }

            .company-info,
            .company-contact {
                font-size: 0.9rem;
                color: var(--gray-600);
                margin: 0.25rem 0;
                line-height: 1.6;
            }

            .company-info i,
            .company-contact i {
                color: var(--accent-yellow);
            }

            /* ========================================
               MAIN CARD - Improved Proportions
               ======================================== */
            .main-card {
                background: white;
                border-radius: 24px;
                overflow: hidden;
                box-shadow: var(--shadow-xl);
                border: 1px solid var(--gray-200);
            }

            /* ========================================
               LEFT PANEL (35%) - Consistent Branding
               ======================================== */
            .welcome-panel {
                background: linear-gradient(135deg, var(--accent-yellow) 0%, var(--accent-yellow-hover) 100%);
                position: relative;
                overflow: hidden;
                min-height: 600px;
            }

            .pattern-overlay {
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background-image: 
                    radial-gradient(circle at 10% 20%, rgba(7, 22, 88, 0.1) 0%, transparent 50%),
                    radial-gradient(circle at 90% 80%, rgba(7, 22, 88, 0.1) 0%, transparent 50%);
                background-size: 100% 100%;
            }

            .welcome-content {
                z-index: 2;
            }

            .welcome-logo-container {
                position: relative;
                display: inline-block;
            }

            .logo-glow {
                position: absolute;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
                -webkit-transform: translate(-50%, -50%);
                width: 180px;
                height: 180px;
                background: radial-gradient(circle, rgba(7, 22, 88, 0.15) 0%, transparent 70%);
                border-radius: 50%;
                animation: pulse 3s ease-in-out infinite;
            }

            .welcome-logo {
                position: relative;
                height: 140px;
                width: auto;
                filter: drop-shadow(0 10px 20px rgba(0, 0, 0, 0.15));
                -webkit-filter: drop-shadow(0 10px 20px rgba(0, 0, 0, 0.15));
                animation: gentleFloat 4s ease-in-out infinite;
            }

            .welcome-title {
                font-size: 2.5rem;
                font-weight: 700;
                color: var(--primary-blue);
                text-shadow: 2px 2px 4px rgba(255, 255, 255, 0.5);
                margin: 0;
            }

            .welcome-subtitle {
                font-size: 1.15rem;
                color: var(--primary-blue);
                opacity: 0.9;
                font-weight: 500;
            }

            .decorative-dots {
                display: flex;
                justify-content: center;
                margin-top: 2rem;
            }

            .decorative-dots span {
                width: 10px;
                height: 10px;
                background: var(--primary-blue);
                border-radius: 50%;
                display: inline-block;
                opacity: 0.4;
                animation: dotPulse 1.5s ease-in-out infinite;
                margin: 0 5px;
            }

            .decorative-dots span:nth-child(2) {
                animation-delay: 0.2s;
            }

            .decorative-dots span:nth-child(3) {
                animation-delay: 0.4s;
            }

            /* ========================================
               RIGHT PANEL (65%) - Form Section
               ======================================== */
            .form-panel {
                padding: 3rem;
                display: flex;
                align-items: center;
            }

            .form-wrapper {
                width: 100%;
                max-width: 480px;
                margin: 0 auto;
            }

            .form-title {
                font-size: 2rem;
                font-weight: 700;
                color: var(--primary-blue);
                margin-bottom: 0.5rem;
            }

            .form-subtitle {
                color: var(--gray-600);
                font-size: 0.95rem;
                margin-bottom: 2rem;
            }

            /* ========================================
               FORM INPUTS - Modern Style
               ======================================== */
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
                -webkit-transform: translateY(-50%);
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

            /* Password Toggle */
            .password-toggle-btn {
                position: absolute;
                right: 18px;
                top: 50%;
                transform: translateY(-50%);
                -webkit-transform: translateY(-50%);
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

            /* ========================================
               SUBMIT BUTTON - Modern Design
               ======================================== */
            .modern-btn {
                padding: 1rem 1.5rem;
                background: linear-gradient(135deg, var(--primary-blue) 0%, var(--primary-blue-hover) 100%);
                border: none;
                border-radius: 12px;
                color: white;
                font-size: 1.05rem;
                font-weight: 600;
                transition: all 0.3s ease;
                position: relative;
                overflow: hidden;
                box-shadow: 0 4px 12px rgba(7, 22, 88, 0.3);
            }

            .modern-btn::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: linear-gradient(135deg, rgba(253, 183, 21, 0.2) 0%, rgba(253, 183, 21, 0.1) 100%);
                transform: translateX(-100%);
                -webkit-transform: translateX(-100%);
                transition: transform 0.5s ease;
            }

            .modern-btn:hover {
                transform: translateY(-2px);
                -webkit-transform: translateY(-2px);
                box-shadow: 0 6px 20px rgba(7, 22, 88, 0.4);
            }

            .modern-btn:hover::before {
                transform: translateX(100%);
                -webkit-transform: translateX(100%);
            }

            .modern-btn:active {
                transform: translateY(0);
                -webkit-transform: translateY(0);
            }

            /* ========================================
               REGISTER LINK
               ======================================== */
            .register-text {
                color: var(--gray-600);
                font-size: 0.95rem;
                margin: 0;
            }

            .register-link {
                color: var(--primary-blue);
                text-decoration: none;
                font-weight: 700;
                transition: color 0.3s ease;
            }

            .register-link:hover {
                color: var(--accent-yellow);
            }

            /* ========================================
               ANIMATIONS
               ======================================== */
            @keyframes gentleFloat {
                0%, 100% {
                    transform: translateY(0);
                }
                50% {
                    transform: translateY(-10px);
                }
            }

            @keyframes pulse {
                0%, 100% {
                    opacity: 0.5;
                    transform: translate(-50%, -50%) scale(1);
                }
                50% {
                    opacity: 0.8;
                    transform: translate(-50%, -50%) scale(1.1);
                }
            }

            @keyframes dotPulse {
                0%, 100% {
                    opacity: 0.3;
                    transform: scale(1);
                }
                50% {
                    opacity: 1;
                    transform: scale(1.3);
                }
            }

            /* ========================================
               RESPONSIVE DESIGN
               ======================================== */
            @media (max-width: 991.98px) {
                .company-header {
                    padding: 1.5rem 1rem;
                    margin-bottom: 1.5rem;
                }

                .main-logo {
                    height: 60px;
                }

                .company-title {
                    font-size: 1.5rem;
                }

                .company-info,
                .company-contact {
                    font-size: 0.8rem;
                }

                .welcome-panel {
                    min-height: auto;
                    padding: 3rem 2rem !important;
                }

                .welcome-logo {
                    height: 100px;
                }

                .welcome-title {
                    font-size: 2rem;
                }

                .welcome-subtitle {
                    font-size: 1rem;
                }

                .form-panel {
                    padding: 2rem !important;
                }

                .form-title {
                    font-size: 1.75rem;
                }
            }

            @media (max-width: 575.98px) {
                .company-header {
                    padding: 1rem;
                }

                .main-logo {
                    height: 50px;
                }

                .company-title {
                    font-size: 1.25rem;
                }

                .welcome-panel {
                    padding: 2rem 1.5rem !important;
                }

                .welcome-logo {
                    height: 80px;
                }

                .welcome-title {
                    font-size: 1.75rem;
                }

                .form-panel {
                    padding: 1.5rem !important;
                }

                .modern-input {
                    padding: 0.75rem 1rem 0.75rem 3rem;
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
@endauth