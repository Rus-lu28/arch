<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Archtech Admin</title>
    <style>
        :root {
            --archtech-primary: #084433;
            --archtech-secondary: #5DB996;
            --archtech-light: #118B50;
            --archtech-dark: #063325;
            --success: #198754;
            --danger: #dc3545;
            --warning: #ffc107;
            --info: #0dcaf0;
        }

        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
        }

        .admin-container {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR - SAME AS CREATE.BLADE.PHP */
        .admin-sidebar {
            background: linear-gradient(180deg, var(--archtech-primary) 0%, var(--archtech-dark) 100%);
            color: white;
            width: 250px;
            position: fixed;
            height: 100vh;
            z-index: 1000;
            box-shadow: 3px 0 10px rgba(0, 0, 0, 0.1);
            display: flex;
            flex-direction: column;
        }

        .admin-main {
            flex: 1;
            margin-left: 250px;
            padding: 20px;
            min-height: 100vh;
        }

        /* Header */
        .admin-header {
            background: white;
            padding: 20px 25px;
            border-radius: 10px;
            margin-bottom: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            border-left: 4px solid var(--archtech-primary);
        }

        /* Cards */
        .admin-card {
            background: white;
            border-radius: 10px;
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            border: 1px solid rgba(8, 68, 51, 0.1);
            transition: all 0.3s ease;
        }

        .admin-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }

        .admin-card-header {
            border-bottom: 2px solid rgba(8, 68, 51, 0.1);
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        .admin-card-title {
            color: var(--archtech-primary);
            font-weight: 700;
            font-size: 1.3rem;
            margin: 0;
        }

        /* Sidebar Styles - SAME AS CREATE.BLADE.PHP */
        .admin-logo {
            padding: 25px 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            flex-shrink: 0;
        }

        .admin-logo img {
            height: 60px;
        }

        .sidebar-nav {
            padding: 20px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .sidebar-nav-inner {
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .nav-main {
            flex: 1;
        }

        .nav-link-admin {
            color: rgba(255, 255, 255, 0.8);
            padding: 15px 20px;
            margin: 5px 0;
            border-radius: 5px;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            position: relative;
        }

        .nav-link-admin:hover {
            color: white;
            background: rgba(255, 255, 255, 0.1);
            text-decoration: none;
        }

        .nav-link-admin.active {
            color: white;
            background: rgba(255, 255, 255, 0.15);
            border-left: 4px solid var(--archtech-secondary);
        }

        .admin-user-info {
            padding: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            text-align: center;
            flex-shrink: 0;
            background: rgba(0, 0, 0, 0.1);
        }

        .user-avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--archtech-secondary) 0%, var(--archtech-light) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            color: white;
            font-size: 1.5rem;
            font-weight: 600;
        }

        .user-name {
            color: white;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .logout-form {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding-top: 20px;
        }

        .logout-btn {
            background: none;
            border: none;
            color: rgba(255, 255, 255, 0.8);
            padding: 15px 20px;
            margin: 5px 0;
            border-radius: 5px;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            width: 100%;
            text-align: left;
            font-family: inherit;
            font-size: inherit;
            cursor: pointer;
        }

        .logout-btn:hover {
            color: white;
            background: rgba(255, 255, 255, 0.1);
        }

        /* Buttons */
        .btn-archtech {
            background: linear-gradient(135deg, var(--archtech-primary) 0%, var(--archtech-dark) 100%);
            color: white;
            border: none;
            padding: 10px 25px;
            border-radius: 5px;
            font-weight: 600;
            transition: all 0.3s ease;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }

        .btn-archtech:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(8, 68, 51, 0.3);
            color: white;
        }

        .btn-archtech-outline {
            background: transparent;
            color: var(--archtech-primary);
            border: 2px solid var(--archtech-primary);
            padding: 10px 25px;
            border-radius: 5px;
            font-weight: 600;
            transition: all 0.3s ease;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }

        .btn-archtech-outline:hover {
            background: var(--archtech-primary);
            color: white;
            transform: translateY(-2px);
        }

        /* Stat Cards */
        .stat-card-sm {
            background: white;
            border-radius: 8px;
            padding: 15px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
            border-left: 3px solid var(--archtech-primary);
            transition: all 0.3s ease;
            height: 100%;
        }

        .stat-card-sm:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        .stat-icon-sm {
            width: 45px;
            height: 45px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.2rem;
            flex-shrink: 0;
        }

        .stat-icon-sm.bg-primary {
            background: linear-gradient(135deg, var(--archtech-primary) 0%, var(--archtech-dark) 100%);
        }

        .stat-icon-sm.bg-success {
            background: linear-gradient(135deg, #198754 0%, #136a43 100%);
        }

        .stat-icon-sm.bg-warning {
            background: linear-gradient(135deg, #ffc107 0%, #e0a800 100%);
        }

        .stat-icon-sm.bg-info {
            background: linear-gradient(135deg, #0dcaf0 0%, #0baccc 100%);
        }

        .stat-number-sm {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--archtech-primary);
            line-height: 1;
        }

        .stat-label-sm {
            color: #666;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-top: 3px;
        }

        /* Alerts */
        .alert {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
        }

        .alert-success {
            background-color: #d4edda;
            border-left: 4px solid var(--success);
            color: #155724;
        }

        .alert-danger {
            background-color: #f8d7da;
            border-left: 4px solid var(--danger);
            color: #721c24;
        }

        /* Tables */
        .table-archtech {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .table-archtech thead {
            background: linear-gradient(135deg, var(--archtech-primary) 0%, var(--archtech-dark) 100%);
            color: white;
        }

        .table-archtech th {
            padding: 15px;
            text-align: left;
            font-weight: 600;
            border: none;
        }

        .table-archtech td {
            padding: 15px;
            border-top: 1px solid rgba(8, 68, 51, 0.1);
        }

        .table-archtech tbody tr:hover {
            background-color: rgba(8, 68, 51, 0.03);
        }

        /* Badges */
        .badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            display: inline-block;
        }

        .badge-success {
            background: var(--success);
            color: white;
        }

        .badge-warning {
            background: var(--warning);
            color: #212529;
        }

        .badge-secondary {
            background: #6c757d;
            color: white;
        }

        .badge-archtech {
            background: linear-gradient(135deg, var(--archtech-secondary) 0%, var(--archtech-light) 100%);
            color: white;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        /* List Groups */
        .list-group {
            border-radius: 8px;
            overflow: hidden;
        }

        .list-group-item {
            padding: 12px 15px;
            border: none;
            border-bottom: 1px solid rgba(8, 68, 51, 0.1);
            background: white;
        }

        .list-group-item:last-child {
            border-bottom: none;
        }

        /* Grid System */
        .row {
            display: flex;
            flex-wrap: wrap;
            margin: -15px;
        }

        .col {
            padding: 15px;
            box-sizing: border-box;
        }

        .col-xl-3 {
            flex: 0 0 25%;
            max-width: 25%;
        }

        .col-md-6 {
            flex: 0 0 50%;
            max-width: 50%;
        }

        .col-lg-8 {
            flex: 0 0 66.6667%;
            max-width: 66.6667%;
        }

        .col-lg-4 {
            flex: 0 0 33.3333%;
            max-width: 33.3333%;
        }

        /* Spacing Utilities */
        .mb-0 { margin-bottom: 0; }
        .mb-2 { margin-bottom: 10px; }
        .mb-3 { margin-bottom: 15px; }
        .mb-4 { margin-bottom: 20px; }
        .mb-5 { margin-bottom: 25px; }

        .me-1 { margin-right: 5px; }
        .me-2 { margin-right: 10px; }
        .me-3 { margin-right: 15px; }

        .ms-1 { margin-left: 5px; }
        .ms-2 { margin-left: 10px; }
        .ms-3 { margin-left: 15px; }

        .py-1 { padding-top: 5px; padding-bottom: 5px; }
        .py-2 { padding-top: 10px; padding-bottom: 10px; }
        .py-3 { padding-top: 15px; padding-bottom: 15px; }
        .py-4 { padding-top: 20px; padding-bottom: 20px; }
        .py-5 { padding-top: 50px; padding-bottom: 50px; }

        /* Text Utilities */
        .text-center { text-align: center; }
        .text-muted { color: #6c757d; }
        .text-small { font-size: 0.875rem; }

        /* Flex Utilities */
        .d-flex { display: flex; }
        .d-block { display: block; }
        .d-inline { display: inline; }
        .d-inline-block { display: inline-block; }

        .flex-column { flex-direction: column; }
        .flex-shrink-0 { flex-shrink: 0; }
        .flex-grow-1 { flex-grow: 1; }
        .flex-wrap { flex-wrap: wrap; }

        .align-items-center { align-items: center; }
        .align-items-start { align-items: flex-start; }
        .align-items-end { align-items: flex-end; }

        .justify-content-between { justify-content: space-between; }
        .justify-content-center { justify-content: center; }
        .justify-content-end { justify-content: flex-end; }

        /* Width Utilities */
        .w-100 { width: 100%; }

        /* Table Responsive */
        .table-responsive {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        /* Button Groups */
        .btn-group {
            display: flex;
            gap: 5px;
        }

        .btn-sm {
            padding: 5px 10px;
            font-size: 0.875rem;
        }

        .btn-icon {
            width: 32px;
            height: 32px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 4px;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .btn-icon-primary {
            border: 1px solid #0d6efd;
            color: #0d6efd;
            background: none;
        }

        .btn-icon-primary:hover {
            background: #0d6efd;
            color: white;
        }

        .btn-icon-success {
            border: 1px solid var(--success);
            color: var(--success);
            background: none;
        }

        .btn-icon-success:hover {
            background: var(--success);
            color: white;
        }

        .btn-icon-danger {
            border: 1px solid var(--danger);
            color: var(--danger);
            background: none;
        }

        .btn-icon-danger:hover {
            background: var(--danger);
            color: white;
        }

        /* Responsive Design */
        @media (max-width: 992px) {
            .col-lg-8, .col-lg-4 {
                flex: 0 0 100%;
                max-width: 100%;
            }

            .admin-sidebar {
                width: 70px;
            }

            .admin-main {
                margin-left: 70px;
            }

            .nav-link-admin span,
            .logout-btn span {
                display: none;
            }

            .admin-logo img {
                height: 40px;
            }

            .nav-link-admin {
                justify-content: center;
                padding: 15px 10px;
            }

            .nav-link-admin i {
                font-size: 1.2rem;
            }

            .admin-user-info .user-name,
            .admin-user-info small {
                display: none;
            }

            .user-avatar {
                width: 40px;
                height: 40px;
                font-size: 1rem;
                margin-bottom: 0;
            }
        }

        @media (max-width: 768px) {
            .col-md-6 {
                flex: 0 0 100%;
                max-width: 100%;
            }

            .btn-group {
                flex-direction: column;
                gap: 5px;
            }

            .btn-group .btn-icon {
                width: 100%;
            }

            .admin-header {
                flex-direction: column;
                gap: 15px;
            }
        }

        @media (max-width: 576px) {
            .admin-main {
                padding: 15px;
            }

            .admin-card {
                padding: 15px;
            }

            .table-archtech th,
            .table-archtech td {
                padding: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <!-- Sidebar - SAME DESIGN AS create.blade.php -->
        <div class="admin-sidebar">
            <div class="admin-logo">
                <a href="{{ route('admin.dashboard') }}" class="d-block">
                    <img src="{{ asset('homepage/file/assets/img/navbar-logo.png') }}" alt="Archtech Admin">
                </a>
            </div>

            <nav class="sidebar-nav">
                <div class="sidebar-nav-inner">
                    <div class="nav-main">
                        <a class="nav-link-admin {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                            <i class="fas fa-tachometer-alt"></i>
                            <span>Dashboard</span>
                        </a>

                        <a class="nav-link-admin {{ request()->routeIs('admin.posts.*') ? 'active' : '' }}" href="{{ route('admin.posts.index') }}">
                            <i class="fas fa-newspaper"></i>
                            <span>Blog Posts</span>
                        </a>

                        <a class="nav-link-admin {{ request()->routeIs('admin.services.*') ? 'active' : '' }}" href="{{ route('admin.services.index') }}">
                            <i class="fas fa-cogs"></i>
                            <span>Services</span>
                        </a>

                        <a class="nav-link-admin {{ request()->routeIs('admin.products.*') ? 'active' : '' }}" href="{{ route('admin.products.index') }}">
                            <i class="fas fa-boxes"></i>
                            <span>Products</span>
                        </a>

                        <a class="nav-link-admin {{ request()->routeIs('admin.team.*') ? 'active' : '' }}" href="{{ route('admin.team.index') }}">
                            <i class="fas fa-users"></i>
                            <span>Team Members</span>
                        </a>

                        <a class="nav-link-admin {{ request()->routeIs('admin.settings') ? 'active' : '' }}" href="{{ route('admin.settings') }}">
                            <i class="fas fa-cog"></i>
                            <span>Settings</span>
                        </a>
                    </div>

                    <div class="logout-form">
                        <a class="nav-link-admin" href="{{ route('home') }}" target="_blank">
                            <i class="fas fa-external-link-alt"></i>
                            <span>View Website</span>
                        </a>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="logout-btn">
                                <i class="fas fa-sign-out-alt"></i>
                                <span>Logout</span>
                            </button>
                        </form>
                    </div>
                </div>
            </nav>

            <div class="admin-user-info">
                <div class="user-avatar">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
                <div class="user-name">
                    {{ Auth::user()->name }}
                </div>
                <small style="color: rgba(255, 255, 255, 0.7);">{{ Auth::user()->email }}</small>
            </div>
        </div>

        <!-- Main Content -->
        <div class="admin-main">
            <!-- Header -->
            <div class="admin-header d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="mb-2" style="color: #084433;">Dashboard</h1>
                    <p class="text-muted mb-0">Welcome to Archtech Admin Panel</p>
                </div>
                <div class="d-flex align-items-center">
                    <i class="fas fa-calendar-alt me-2 text-muted"></i>
                    <span class="text-muted">{{ now()->format('F j, Y') }}</span>
                </div>
            </div>

            <!-- Flash Messages -->
            @if(session('success'))
                <div class="alert alert-success">
                    <i class="fas fa-check-circle me-2"></i>
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    {{ session('error') }}
                </div>
            @endif

            <!-- Compact Statistics Section -->
            <div class="row">
                <div class="col col-xl-3 col-md-6 mb-3">
                    <div class="stat-card-sm">
                        <div class="d-flex align-items-center">
                            <div class="stat-icon-sm bg-primary">
                                <i class="fas fa-newspaper"></i>
                            </div>
                            <div class="ms-3">
                                <div class="stat-number-sm">{{ $totalPosts ?? 0 }}</div>
                                <div class="stat-label-sm">Total Posts</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col col-xl-3 col-md-6 mb-3">
                    <div class="stat-card-sm">
                        <div class="d-flex align-items-center">
                            <div class="stat-icon-sm bg-success">
                                <i class="fas fa-eye"></i>
                            </div>
                            <div class="ms-3">
                                <div class="stat-number-sm">{{ $publishedPosts ?? 0 }}</div>
                                <div class="stat-label-sm">Published</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col col-xl-3 col-md-6 mb-3">
                    <div class="stat-card-sm">
                        <div class="d-flex align-items-center">
                            <div class="stat-icon-sm bg-warning">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div class="ms-3">
                                <div class="stat-number-sm">{{ $draftPosts ?? 0 }}</div>
                                <div class="stat-label-sm">Drafts</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col col-xl-3 col-md-6 mb-3">
                    <div class="stat-card-sm">
                        <div class="d-flex align-items-center">
                            <div class="stat-icon-sm bg-info">
                                <i class="fas fa-users"></i>
                            </div>
                            <div class="ms-3">
                                <div class="stat-number-sm">{{ $totalUsers ?? 0 }}</div>
                                <div class="stat-label-sm">Total Users</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Content Area -->
            <div class="row">
                <!-- Left Column - Quick Actions & Recent Posts -->
                <div class="col col-lg-8 mb-4">
                    <!-- Quick Actions -->
                    <div class="admin-card mb-4">
                        <div class="admin-card-header">
                            <h3 class="admin-card-title mb-0">
                                <i class="fas fa-rocket me-2"></i>Quick Actions
                            </h3>
                        </div>
                        <div class="row">
                            <div class="col col-md-6 mb-3">
                                <a href="{{ route('admin.posts.create') }}" class="btn-archtech w-80 py-3 d-flex align-items-center justify-content-center">
                                    <i class="fas fa-plus-circle me-2"></i>
                                    Create New Post
                                </a>
                            </div>
                            <div class="col col-md-6 mb-3">
                                <a href="{{ route('admin.posts.index') }}" class="btn-archtech-outline w-80 py-3 d-flex align-items-center justify-content-center">
                                    <i class="fas fa-list me-2"></i>
                                    Manage All Posts
                                </a>
                            </div>
                            <div class="col col-md-6 mb-3">
                                <a href="{{ route('admin.services.index') }}" class="btn-archtech-outline w-80 py-3 d-flex align-items-center justify-content-center">
                                    <i class="fas fa-cogs me-2"></i>
                                    Manage Services
                                </a>
                            </div>
                            <div class="col col-md-6 mb-3">
                                <a href="{{ route('admin.products.index') }}" class="btn-archtech-outline w-80 py-3 d-flex align-items-center justify-content-center">
                                    <i class="fas fa-boxes me-2"></i>
                                    Manage Products
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Posts -->
                    <div class="admin-card">
                        <div class="admin-card-header d-flex justify-content-between align-items-center">
                            <h3 class="admin-card-title mb-0">
                                <i class="fas fa-history me-2"></i>Recent Posts
                            </h3>
                            <a href="{{ route('admin.posts.index') }}" class="btn-archtech-outline btn-sm">
                                View All
                            </a>
                        </div>

                        @if(isset($recentPosts) && $recentPosts->count() > 0)
                            <div class="table-responsive">
                                <table class="table-archtech">
                                    <thead>
                                        <tr>
                                            <th>Title</th>
                                            <th>Status</th>
                                            <th>Date</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($recentPosts as $post)
                                        <tr>
                                            <td>
                                                <div class="d-flex flex-column">
                                                    <strong class="mb-1">{{ Str::limit($post->title, 40) }}</strong>
                                                    <small class="text-muted">By {{ $post->user->name ?? 'Unknown' }}</small>
                                                </div>
                                            </td>
                                            <td>
                                                @if($post->is_published && $post->published_at <= now())
                                                    <span class="badge badge-success">Published</span>
                                                @elseif($post->is_published && $post->published_at > now())
                                                    <span class="badge badge-warning">Scheduled</span>
                                                @else
                                                    <span class="badge badge-secondary">Draft</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($post->published_at)
                                                    <span class="text-small">{{ $post->published_at->format('M d, Y') }}</span>
                                                @else
                                                    <span class="text-muted text-small">No date set</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="btn-group">
                                                    <a href="{{ route('posts.show', $post) }}" target="_blank" class="btn-icon btn-icon-primary" title="View">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="{{ route('admin.posts.edit', $post) }}" class="btn-icon btn-icon-success" title="Edit">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <form action="{{ route('admin.posts.destroy', $post) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn-icon btn-icon-danger" title="Delete" onclick="return confirm('Are you sure you want to delete this post?')">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center py-5">
                                <i class="fas fa-newspaper fa-3x text-muted mb-3"></i>
                                <p class="text-muted mb-3">No posts found. Create your first post!</p>
                                <a href="{{ route('admin.posts.create') }}" class="btn-archtech">
                                    <i class="fas fa-plus me-2"></i>Create First Post
                                </a>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Right Column - System Info -->
                <div class="col col-lg-4 mb-4">
                    <!-- System Status -->
                    <div class="admin-card mb-4">
                        <div class="admin-card-header">
                            <h3 class="admin-card-title mb-0">
                                <i class="fas fa-server me-2"></i>System Status
                            </h3>
                        </div>
                        <div class="list-group">
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <span>Laravel Version</span>
                                <span class="badge-archtech">{{ app()->version() }}</span>
                            </div>
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <span>PHP Version</span>
                                <span class="badge-archtech">{{ PHP_VERSION }}</span>
                            </div>
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <span>Environment</span>
                                <span class="badge {{ app()->environment('production') ? 'badge-success' : 'badge-warning' }}">
                                    {{ app()->environment() }}
                                </span>
                            </div>
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <span>Debug Mode</span>
                                <span class="badge {{ config('app.debug') ? 'badge-warning' : 'badge-success' }}">
                                    {{ config('app.debug') ? 'ON' : 'OFF' }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Stats -->
                    <div class="admin-card mb-4">
                        <div class="admin-card-header">
                            <h3 class="admin-card-title mb-0">
                                <i class="fas fa-chart-bar me-2"></i>Quick Stats
                            </h3>
                        </div>
                        <div class="list-group">
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <span>Posts this month</span>
                                <strong>{{ $postsThisMonth ?? 0 }}</strong>
                            </div>
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <span>Published this week</span>
                                <strong>{{ $postsThisWeek ?? 0 }}</strong>
                            </div>
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <span>Posts per user</span>
                                <strong>{{ $postsPerUser ?? 0 }}</strong>
                            </div>
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <span>Avg. posts/month</span>
                                <strong>{{ $avgPostsPerMonth ?? 0 }}</strong>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Activity -->
                    <div class="admin-card">
                        <div class="admin-card-header">
                            <h3 class="admin-card-title mb-0">
                                <i class="fas fa-bell me-2"></i>Recent Activity
                            </h3>
                        </div>
                        <div class="list-group">
                            @if(isset($recentActivities) && count($recentActivities) > 0)
                                @foreach($recentActivities as $activity)
                                <div class="list-group-item">
                                    <div class="d-flex align-items-start">
                                        <div class="flex-shrink-0 me-3">
                                            <i class="fas fa-{{ $activity['icon'] ?? 'circle' }} fa-sm" style="color: {{
                                                $activity['color'] == 'success' ? '#198754' :
                                                ($activity['color'] == 'primary' ? '#0d6efd' :
                                                ($activity['color'] == 'info' ? '#0dcaf0' :
                                                ($activity['color'] == 'warning' ? '#ffc107' : '#6c757d')))
                                            }};"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <div class="d-flex justify-content-between mb-1">
                                                <small class="text-muted">{{ $activity['time'] ?? 'Just now' }}</small>
                                            </div>
                                            <p class="mb-0 text-small">{{ $activity['message'] ?? 'No activity' }}</p>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            @else
                                <div class="text-center py-4">
                                    <i class="fas fa-bell-slash fa-2x text-muted mb-3"></i>
                                    <p class="text-muted mb-0">No recent activity</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Active link highlighting
            const currentPath = window.location.pathname;
            document.querySelectorAll('.nav-link-admin').forEach(link => {
                if (link.getAttribute('href') === currentPath ||
                    link.href.includes(currentPath) && currentPath !== '/') {
                    link.classList.add('active');
                }
            });

            // Auto-dismiss alerts after 5 seconds
            setTimeout(() => {
                document.querySelectorAll('.alert').forEach(alert => {
                    alert.style.transition = 'opacity 0.5s ease';
                    alert.style.opacity = '0';
                    setTimeout(() => alert.remove(), 500);
                });
            }, 5000);
        });
    </script>
</body>
</html>
