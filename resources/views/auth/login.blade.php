<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Academic Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <style>
        :root {
            --primary-start: #667eea;
            --primary-end: #764ba2;
            --soft-bg: #f4f7fb;
            --text-main: #1f2937;
            --text-muted: #6b7280;
            --border-soft: #e5e7eb;
            --shadow-soft: 0 14px 40px rgba(0, 0, 0, 0.12);
        }

        body {
            min-height: 100vh;
            margin: 0;
            background:
                radial-gradient(circle at top left, rgba(255,255,255,0.18), transparent 32%),
                linear-gradient(135deg, var(--primary-start) 0%, var(--primary-end) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            font-family: Arial, Helvetica, sans-serif;
        }

        .auth-shell {
            width: 100%;
            max-width: 980px;
            display: grid;
            grid-template-columns: 1.05fr 0.95fr;
            background: #fff;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: var(--shadow-soft);
        }

        .auth-hero {
            background: linear-gradient(180deg, rgba(102, 126, 234, 0.97) 0%, rgba(118, 75, 162, 0.97) 100%);
            color: #fff;
            padding: 48px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .auth-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255,255,255,0.12);
            border: 1px solid rgba(255,255,255,0.12);
            border-radius: 999px;
            padding: 8px 14px;
            margin-bottom: 22px;
            font-size: 0.9rem;
            width: fit-content;
        }

        .auth-hero h1 {
            font-size: 2.4rem;
            font-weight: 700;
            line-height: 1.2;
            margin-bottom: 14px;
        }

        .auth-hero p {
            color: rgba(255,255,255,0.85);
            font-size: 1rem;
            margin-bottom: 28px;
        }

        .auth-feature-list {
            display: grid;
            gap: 14px;
            padding: 0;
            margin: 0;
            list-style: none;
        }

        .auth-feature-list li {
            display: flex;
            gap: 12px;
            align-items: flex-start;
            background: rgba(255,255,255,0.08);
            border-radius: 14px;
            padding: 14px 16px;
        }

        .auth-feature-list i {
            font-size: 1.1rem;
            margin-top: 2px;
        }

        .auth-form-wrap {
            padding: 42px 36px;
            background: #fff;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .auth-form-wrap h2 {
            margin-bottom: 8px;
            font-weight: 700;
            color: var(--text-main);
        }

        .auth-subtitle {
            color: var(--text-muted);
            margin-bottom: 28px;
        }

        .form-label {
            font-weight: 600;
            color: var(--text-main);
            margin-bottom: 8px;
        }

        .form-control {
            min-height: 48px;
            border-radius: 12px;
            border: 1px solid var(--border-soft);
            padding: 12px 14px;
            box-shadow: none;
        }

        .form-control:focus {
            border-color: var(--primary-start);
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.14);
        }

        .input-group-text {
            border-radius: 12px 0 0 12px;
            background: #f9fafb;
            border-color: var(--border-soft);
        }

        .password-toggle {
            border-radius: 0 12px 12px 0;
            border-color: var(--border-soft);
            background: #fff;
        }

        .btn-login {
            border: none;
            border-radius: 12px;
            padding: 13px 16px;
            font-weight: 600;
            background: linear-gradient(135deg, var(--primary-start) 0%, var(--primary-end) 100%);
            color: #fff;
            box-shadow: 0 10px 22px rgba(102, 126, 234, 0.25);
        }

        .btn-login:hover {
            color: #fff;
            opacity: 0.96;
        }

        .helper-box {
            background: #f8fafc;
            border: 1px solid var(--border-soft);
            border-radius: 14px;
            padding: 14px 16px;
            font-size: 0.92rem;
            color: #475569;
        }

        .helper-box strong {
            color: #111827;
        }

        .link-row {
            text-align: center;
            margin-top: 20px;
            color: var(--text-muted);
        }

        .link-row a {
            color: var(--primary-start);
            font-weight: 600;
            text-decoration: none;
        }

        .back-home {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 20px;
            color: var(--text-muted);
            text-decoration: none;
            font-weight: 600;
        }

        .alert {
            border-radius: 14px;
            border: none;
        }

        @media (max-width: 991.98px) {
            .auth-shell {
                grid-template-columns: 1fr;
            }

            .auth-hero {
                padding: 32px 24px;
            }

            .auth-form-wrap {
                padding: 32px 24px;
            }

            .auth-hero h1 {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
    <div class="auth-shell">
        <div class="auth-hero">
            <div class="auth-badge">
                <i class="bi bi-mortarboard-fill"></i>
                <span>Academic Management System</span>
            </div>

            <h1>Welcome back to your academic portal</h1>
            <p>Access student records, courses, marks, and analytics from one centralized system.</p>

            <ul class="auth-feature-list">
                <li>
                    <i class="bi bi-people-fill"></i>
                    <div>
                        <strong>Student Management</strong><br>
                        Organize student profiles, departments, and enrollments.
                    </div>
                </li>
                <li>
                    <i class="bi bi-journal-bookmark-fill"></i>
                    <div>
                        <strong>Course Tracking</strong><br>
                        Manage academic courses and assigned teaching data.
                    </div>
                </li>
                <li>
                    <i class="bi bi-bar-chart-line-fill"></i>
                    <div>
                        <strong>Performance Analytics</strong><br>
                        Monitor results and identify academic trends quickly.
                    </div>
                </li>
            </ul>
        </div>

        <div class="auth-form-wrap">
            <a href="{{ url('/') }}" class="back-home">
                <i class="bi bi-arrow-left"></i>
                <span>Back to Home</span>
            </a>

            <h2>Login</h2>
            <p class="auth-subtitle">Enter your credentials to continue to the dashboard.</p>

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                    <strong>Login failed.</strong>
                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label">Email Address</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-envelope"></i>
                        </span>
                        <input
                            type="email"
                            class="form-control @error('email') is-invalid @enderror"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            placeholder="Enter your email"
                        >
                    </div>
                    @error('email')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-lock"></i>
                        </span>
                        <input
                            type="password"
                            class="form-control @error('password') is-invalid @enderror"
                            id="password"
                            name="password"
                            required
                            placeholder="Enter your password"
                        >
                        <button class="btn password-toggle" type="button" id="togglePassword">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                    @error('password')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-login w-100">
                    <i class="bi bi-box-arrow-in-right me-1"></i>
                    Login
                </button>
            </form>

            <div class="link-row">
                Don’t have an account? <a href="{{ route('register') }}">Register here</a>
            </div>

            <div class="helper-box mt-4">
                <strong>Demo Credentials</strong><br>
                Admin: admin@example.com | Password: password<br>
                Teacher: teacher@example.com | Password: password<br>
                Student: student1@example.com | Password: password
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');

        if (togglePassword && passwordInput) {
            togglePassword.addEventListener('click', function () {
                const isPassword = passwordInput.getAttribute('type') === 'password';
                passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
                this.innerHTML = isPassword
                    ? '<i class="bi bi-eye-slash"></i>'
                    : '<i class="bi bi-eye"></i>';
            });
        }
    </script>
</body>
</html>
