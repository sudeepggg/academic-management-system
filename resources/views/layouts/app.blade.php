<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Academic Management System')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.js"></script>

    <style>
        :root {
            --sidebar-width: 260px;
            --sidebar-collapsed-width: 88px;
            --primary-start: #667eea;
            --primary-end: #764ba2;
            --app-bg: #eef2f7;
            --card-bg: #ffffff;
            --border-soft: #e5e7eb;
            --text-main: #1f2937;
            --text-muted: #6b7280;
            --shadow-soft: 0 10px 28px rgba(15, 23, 42, 0.08);
            --radius-lg: 18px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--app-bg);
            color: var(--text-main);
            font-family: Arial, Helvetica, sans-serif;
        }

        .app-shell {
            min-height: 100vh;
        }

        .sidebar {
            width: var(--sidebar-width);
            min-height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1040;
            background: linear-gradient(180deg, var(--primary-start) 0%, var(--primary-end) 100%);
            color: #fff;
            padding: 18px 14px;
            box-shadow: var(--shadow-soft);
            transition: width 0.28s ease, transform 0.28s ease;
            display: flex;
            flex-direction: column;
        }

        .sidebar.collapsed {
            width: var(--sidebar-collapsed-width);
        }

        .brand-wrap {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 8px 10px 18px 10px;
            margin-bottom: 14px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.12);
        }

        .brand-icon {
            width: 42px;
            height: 42px;
            min-width: 42px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255,255,255,0.14);
            font-size: 1.1rem;
        }

        .brand-text h5 {
            margin: 0;
            font-size: 1rem;
            font-weight: 700;
            white-space: nowrap;
        }

        .brand-text small {
            color: rgba(255,255,255,0.78);
            white-space: nowrap;
        }

        .sidebar.collapsed .brand-text,
        .sidebar.collapsed .nav-text,
        .sidebar.collapsed .logout-text {
            display: none;
        }

        .sidebar .nav {
            gap: 6px;
        }

        .sidebar .nav-link {
            color: rgba(255,255,255,0.82) !important;
            border-radius: 12px;
            padding: 12px 14px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 500;
            transition: 0.25s ease;
            white-space: nowrap;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            color: #fff !important;
            background: rgba(255,255,255,0.14);
        }

        .sidebar.collapsed .nav-link {
            justify-content: center;
            padding: 12px 10px;
        }

        .sidebar-divider {
            border-color: rgba(255,255,255,0.14);
            margin: 18px 0;
        }

        .logout-wrap {
            margin-top: auto;
        }

        .logout-btn {
            width: 100%;
            border: none;
            color: #fff;
            background: rgba(255,255,255,0.1);
            border-radius: 12px;
            padding: 12px 14px;
            display: flex;
            align-items: center;
            gap: 12px;
            transition: 0.25s ease;
        }

        .logout-btn:hover {
            background: rgba(255,255,255,0.16);
        }

        .sidebar.collapsed .logout-btn {
            justify-content: center;
            padding: 12px 10px;
        }

        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            padding: 22px 24px 28px;
            transition: margin-left 0.28s ease, width 0.28s ease;
            width: calc(100% - var(--sidebar-width));
        }

        .main-content.expanded {
            margin-left: var(--sidebar-collapsed-width);
            width: calc(100% - var(--sidebar-collapsed-width));
        }

        .main-content.guest-layout {
            margin-left: 0;
            width: 100%;
            max-width: 1500px;
            margin-right: auto;
            margin-left: auto;
            padding: 22px 24px 28px;
        }

        .page-head {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 16px;
            margin-bottom: 18px;
            padding: 2px 2px 10px;
        }

        .page-head-left {
            display: flex;
            align-items: flex-start;
            gap: 14px;
        }

        .toggle-btn {
            width: 44px;
            height: 44px;
            border: none;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--primary-start) 0%, var(--primary-end) 100%);
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            box-shadow: var(--shadow-soft);
            flex-shrink: 0;
        }

        .page-head-title h2 {
            margin: 0;
            font-size: 1.9rem;
            font-weight: 800;
            line-height: 1.15;
        }

        .page-head-title p {
            margin: 6px 0 0;
            color: var(--text-muted);
            font-size: 0.98rem;
        }

        .user-chip {
            background: #ffffff;
            border: 1px solid var(--border-soft);
            border-radius: 999px;
            padding: 10px 16px;
            font-weight: 600;
            color: #374151;
            white-space: nowrap;
            box-shadow: var(--shadow-soft);
        }

        .card {
            border: none;
            border-radius: var(--radius-lg);
            background: var(--card-bg);
            box-shadow: var(--shadow-soft);
        }

        .card-header {
            background: #fff !important;
            border-bottom: 1px solid var(--border-soft) !important;
            border-top-left-radius: var(--radius-lg) !important;
            border-top-right-radius: var(--radius-lg) !important;
            padding: 16px 18px;
        }

        .btn-primary {
            border: none;
            background: linear-gradient(135deg, var(--primary-start) 0%, var(--primary-end) 100%);
        }

        .btn-primary:hover,
        .btn-primary:focus {
            background: linear-gradient(135deg, var(--primary-end) 0%, var(--primary-start) 100%);
        }

        .alert {
            border: none;
            border-radius: 14px;
            box-shadow: var(--shadow-soft);
        }

        @media (max-width: 991.98px) {
            .sidebar {
                transform: translateX(-100%);
                width: var(--sidebar-width) !important;
            }

            .sidebar.mobile-open {
                transform: translateX(0);
            }

            .sidebar.collapsed {
                width: var(--sidebar-width) !important;
            }

            .sidebar.collapsed .brand-text,
            .sidebar.collapsed .nav-text,
            .sidebar.collapsed .logout-text {
                display: inline;
            }

            .main-content,
            .main-content.expanded,
            .main-content.guest-layout {
                margin-left: 0;
                width: 100%;
                max-width: 100%;
                padding: 16px;
            }

            .page-head {
                flex-direction: column;
                align-items: stretch;
            }

            .page-head-left {
                align-items: center;
            }

            .page-head-title h2 {
                font-size: 1.45rem;
            }
        }
    </style>
</head>
<body>
    <div class="app-shell">
        @auth
            <aside class="sidebar" id="appSidebar">
                <div class="brand-wrap">
                    <div class="brand-icon">
                        <i class="bi bi-mortarboard-fill"></i>
                    </div>
                    <div class="brand-text">
                        <h5>AMS Portal</h5>
                        <small>Academic Management</small>
                    </div>
                </div>

                <nav class="nav flex-column">
                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                        <i class="bi bi-speedometer2"></i>
                        <span class="nav-text">Dashboard</span>
                    </a>

                    @if(auth()->user()->isAdmin())
                        <a class="nav-link {{ request()->routeIs('students.*') ? 'active' : '' }}" href="{{ route('students.index') }}">
                            <i class="bi bi-people-fill"></i>
                            <span class="nav-text">Students</span>
                        </a>

                        @if(Route::has('teachers.index'))
                            <a class="nav-link {{ request()->routeIs('teachers.*') ? 'active' : '' }}" href="{{ route('teachers.index') }}">
                                <i class="bi bi-person-workspace"></i>
                                <span class="nav-text">Teachers</span>
                            </a>
                        @endif

                        <a class="nav-link {{ request()->routeIs('courses.*') ? 'active' : '' }}" href="{{ route('courses.index') }}">
                            <i class="bi bi-journal-bookmark-fill"></i>
                            <span class="nav-text">Courses</span>
                        </a>

                        <a class="nav-link {{ request()->routeIs('marks.*') ? 'active' : '' }}" href="{{ route('marks.index') }}">
                            <i class="bi bi-clipboard-data-fill"></i>
                            <span class="nav-text">Marks</span>
                        </a>
                    @elseif(auth()->user()->isTeacher())
                        <a class="nav-link {{ request()->routeIs('marks.*') ? 'active' : '' }}" href="{{ route('marks.index') }}">
                            <i class="bi bi-clipboard-data-fill"></i>
                            <span class="nav-text">Marks</span>
                        </a>

                        <a class="nav-link {{ request()->routeIs('courses.*') ? 'active' : '' }}" href="{{ route('courses.index') }}">
                            <i class="bi bi-journal-bookmark-fill"></i>
                            <span class="nav-text">My Courses</span>
                        </a>
                    @else
                        <a class="nav-link {{ request()->routeIs('marks.*') ? 'active' : '' }}" href="{{ route('marks.index') }}">
                            <i class="bi bi-clipboard-data-fill"></i>
                            <span class="nav-text">My Marks</span>
                        </a>
                    @endif
                    @if(auth()->user()->isAdmin() || auth()->user()->isTeacher())
    <a class="nav-link" href="{{ route('enrollment.create') }}">
        <i class="bi bi-person-plus-fill"></i>
        <span class="nav-text">Enroll Student</span>
    </a>
@endif

                    <a class="nav-link {{ request()->routeIs('analytics') ? 'active' : '' }}" href="{{ route('analytics') }}">
                        <i class="bi bi-bar-chart-line-fill"></i>
                        <span class="nav-text">Analytics</span>
                    </a>
                </nav>

                <div class="logout-wrap">
                    <hr class="sidebar-divider">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="logout-btn">
                            <i class="bi bi-box-arrow-right"></i>
                            <span class="logout-text">Logout</span>
                        </button>
                    </form>
                </div>
            </aside>
        @endauth

        <main class="main-content {{ auth()->check() ? '' : 'guest-layout' }}" id="mainContent">
            <div class="page-head">
                <div class="page-head-left">
                    @auth
                        <button class="toggle-btn" type="button" id="sidebarToggle" aria-label="Toggle sidebar">
                            <i class="bi bi-list fs-4"></i>
                        </button>
                    @endauth

                    <div class="page-head-title">
                        <h2>@yield('title', 'Academic Management System')</h2>
                        <p>Manage records, performance, and academic operations in one place.</p>
                    </div>
                </div>

                @auth
                    <div class="user-chip">
                        <i class="bi bi-person-circle me-1"></i>
                        {{ auth()->user()->name }}
                    </div>
                @endauth
            </div>

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                    <strong>Please fix the following issues:</strong>
                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const sidebar = document.getElementById('appSidebar');
        const mainContent = document.getElementById('mainContent');
        const toggleBtn = document.getElementById('sidebarToggle');

        if (toggleBtn && sidebar && mainContent) {
            toggleBtn.addEventListener('click', function () {
                if (window.innerWidth <= 991.98) {
                    sidebar.classList.toggle('mobile-open');
                } else {
                    sidebar.classList.toggle('collapsed');
                    mainContent.classList.toggle('expanded');
                }
            });

            document.addEventListener('click', function (e) {
                if (window.innerWidth <= 991.98) {
                    const clickedInsideSidebar = sidebar.contains(e.target);
                    const clickedToggle = toggleBtn.contains(e.target);

                    if (!clickedInsideSidebar && !clickedToggle) {
                        sidebar.classList.remove('mobile-open');
                    }
                }
            });
        }
    </script>
    @yield('scripts')
</body>
</html>
