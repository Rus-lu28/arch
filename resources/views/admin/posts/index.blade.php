<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog Posts - Archtech Admin</title>
    <style>
        :root {
            --archtech-primary: #084433;
            --archtech-secondary: #5DB996;
            --archtech-light: #118B50;
            --archtech-dark: #063325;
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

        .admin-header {
            background: white;
            padding: 20px 25px;
            border-radius: 10px;
            margin-bottom: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            border-left: 4px solid var(--archtech-primary);
        }

        .btn-archtech {
            background: linear-gradient(135deg, var(--archtech-primary) 0%, var(--archtech-dark) 100%);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
            display: inline-block;
            font-weight: 600;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .btn-archtech:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(8, 68, 51, 0.3);
        }

        .btn-archtech-outline {
            background: transparent;
            color: var(--archtech-primary);
            border: 2px solid var(--archtech-primary);
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
            display: inline-block;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-archtech-outline:hover {
            background: var(--archtech-primary);
            color: white;
            transform: translateY(-2px);
        }

        /* POSTS TABLE STYLES */
        .posts-table {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin-bottom: 25px;
        }

        .posts-table table {
            width: 100%;
            border-collapse: collapse;
        }

        .posts-table th {
            background: linear-gradient(135deg, var(--archtech-primary) 0%, var(--archtech-dark) 100%);
            color: white;
            padding: 15px;
            text-align: left;
            font-weight: 600;
        }

        .posts-table td {
            padding: 15px;
            border-top: 1px solid rgba(8, 68, 51, 0.1);
        }

        .posts-table tbody tr:hover {
            background-color: rgba(8, 68, 51, 0.03);
        }

        /* BADGES */
        .badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            display: inline-block;
        }

        .badge-published {
            background: #198754;
            color: white;
        }

        .badge-draft {
            background: #6c757d;
            color: white;
        }

        .badge-pending {
            background: #ffc107;
            color: #212529;
        }

        /* BUTTON GROUPS */
        .btn-group {
            display: flex;
            gap: 5px;
        }

        .btn-group a, .btn-group button {
            padding: 5px 10px;
            border-radius: 3px;
            text-decoration: none;
            border: 1px solid;
            background: none;
            cursor: pointer;
            font-size: 0.9rem;
        }

        .btn-outline-primary {
            border-color: #0d6efd;
            color: #0d6efd;
        }

        .btn-outline-primary:hover {
            background: #0d6efd;
            color: white;
        }

        .btn-outline-success {
            border-color: #198754;
            color: #198754;
        }

        .btn-outline-success:hover {
            background: #198754;
            color: white;
        }

        .btn-outline-danger {
            border-color: #dc3545;
            color: #dc3545;
        }

        .btn-outline-danger:hover {
            background: #dc3545;
            color: white;
        }

        /* UTILITIES */
        .text-center {
            text-align: center;
        }

        .py-5 {
            padding: 50px 0;
        }

        .text-muted {
            color: #6c757d;
        }

        .no-posts {
            padding: 50px;
        }

        /* ALERTS */
        .alert {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            border-left: 4px solid;
        }

        .alert-success {
            background-color: #d4edda;
            border-color: #28a745;
            color: #155724;
        }

        .alert-danger {
            background-color: #f8d7da;
            border-color: #dc3545;
            color: #721c24;
        }

        /* FILTERS */
        .filters {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .filter-group {
            display: flex;
            gap: 15px;
            margin-bottom: 15px;
            flex-wrap: wrap;
        }

        .filter-select {
            padding: 10px 15px;
            border: 1px solid #dee2e6;
            border-radius: 5px;
            min-width: 200px;
            background-color: white;
        }

        .search-input {
            flex: 1;
            padding: 10px 15px;
            border: 1px solid #dee2e6;
            border-radius: 5px;
        }

        .search-btn {
            padding: 10px 20px;
            background: var(--archtech-primary);
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .search-btn:hover {
            background: var(--archtech-dark);
            transform: translateY(-2px);
        }

        /* SIDEBAR STYLES */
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

        /* RESPONSIVE DESIGN */
        @media (max-width: 992px) {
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

            .filter-group {
                flex-direction: column;
            }

            .filter-select, .search-input {
                width: 100%;
                min-width: auto;
            }

            .posts-table {
                overflow-x: auto;
            }

            .posts-table table {
                min-width: 800px;
            }
        }

        @media (max-width: 768px) {
            .btn-group {
                flex-direction: column;
                gap: 5px;
            }

            .btn-group a, .btn-group button {
                width: 100%;
                text-align: center;
            }

            .admin-header {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }

            .admin-header div:last-child {
                margin-top: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <!-- Sidebar -->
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
            <div class="admin-header">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <h1 style="color: #084433; margin: 0 0 5px 0;">Blog Posts</h1>
                        <p class="text-muted" style="margin: 0;">Manage your blog content</p>
                    </div>
                    <div style="text-align: right;">
                        <span class="text-muted" style="margin-right: 15px;">
                            <i class="fas fa-calendar-alt me-1"></i>
                            {{ now()->format('F j, Y') }}
                        </span>
                        <a href="{{ route('admin.posts.create') }}" class="btn-archtech">
                            <i class="fas fa-plus me-1"></i> Create New Post
                        </a>
                    </div>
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

            <!-- Filters -->
            <div class="filters">
                <div class="filter-group">
                    <select class="filter-select" id="statusFilter">
                        <option value="">All Status</option>
                        <option value="published">Published</option>
                        <option value="draft">Draft</option>
                        <option value="scheduled">Scheduled</option>
                    </select>

                    <select class="filter-select" id="authorFilter">
                        <option value="">All Authors</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}">{{ $user->name }}</option>
                        @endforeach
                    </select>

                    <input type="text" class="search-input" id="searchInput" placeholder="Search posts...">
                    <button class="search-btn" id="searchBtn">
                        <i class="fas fa-search"></i> Search
                    </button>
                </div>
            </div>

            <!-- Posts Table -->
            <div class="posts-table">
                @if($posts->count() > 0)
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Title</th>
                                <th>Author</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($posts as $post)
                            <tr>
                                <td>{{ $post->id }}</td>
                                <td>
                                    <strong>{{ Str::limit($post->title, 50) }}</strong>
                                    @if($post->excerpt)
                                        <br>
                                        <small class="text-muted">{{ Str::limit($post->excerpt, 60) }}</small>
                                    @endif
                                </td>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 10px;">
                                        <div style="width: 32px; height: 32px; border-radius: 50%; background: linear-gradient(135deg, var(--archtech-secondary) 0%, var(--archtech-light) 100%); color: white; display: flex; align-items: center; justify-content: center; font-weight: 600; font-size: 0.9rem;">
                                            {{ strtoupper(substr($post->user->name, 0, 1)) }}
                                        </div>
                                        <div>
                                            <div>{{ $post->user->name }}</div>
                                            <small class="text-muted">{{ $post->user->email }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @if($post->is_published && $post->published_at <= now())
                                        <span class="badge badge-published">
                                            <i class="fas fa-check-circle me-1"></i> Published
                                        </span>
                                    @elseif($post->is_published && $post->published_at > now())
                                        <span class="badge badge-pending">
                                            <i class="fas fa-clock me-1"></i> Scheduled
                                        </span>
                                        <br>
                                        <small>{{ $post->published_at->format('M d, Y') }}</small>
                                    @else
                                        <span class="badge badge-draft">
                                            <i class="fas fa-save me-1"></i> Draft
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <div>
                                        <strong>Created:</strong>
                                        {{ $post->created_at->format('M d, Y') }}
                                    </div>
                                    @if($post->published_at)
                                        <div>
                                            <strong>Published:</strong>
                                            {{ $post->published_at->format('M d, Y') }}
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group">
                                        <a href="{{ route('posts.show', $post) }}" target="_blank" class="btn-outline-primary" title="View">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.posts.edit', $post) }}" class="btn-outline-success" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('admin.posts.destroy', $post) }}" method="POST" style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-outline-danger" title="Delete" onclick="return confirm('Are you sure you want to delete this post?')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <div class="no-posts text-center">
                        <i class="fas fa-newspaper fa-4x text-muted mb-4"></i>
                        <h3 style="color: #084433;">No posts found</h3>
                        <p class="text-muted mb-4">Start by creating your first blog post.</p>
                        <a href="{{ route('admin.posts.create') }}" class="btn-archtech">
                            <i class="fas fa-plus me-2"></i>Create Your First Post
                        </a>
                    </div>
                @endif
            </div>

            <!-- Pagination -->
            @if($posts->hasPages())
            <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 20px;">
                <div class="text-muted">
                    Showing {{ $posts->firstItem() }} to {{ $posts->lastItem() }} of {{ $posts->total() }} posts
                </div>
                <div style="display: flex; gap: 5px;">
                    @if($posts->onFirstPage())
                        <span class="btn-archtech-outline" style="opacity: 0.5; cursor: not-allowed;">
                            <i class="fas fa-arrow-left"></i> Previous
                        </span>
                    @else
                        <a href="{{ $posts->previousPageUrl() }}" class="btn-archtech-outline">
                            <i class="fas fa-arrow-left"></i> Previous
                        </a>
                    @endif

                    @if($posts->hasMorePages())
                        <a href="{{ $posts->nextPageUrl() }}" class="btn-archtech-outline">
                            Next <i class="fas fa-arrow-right"></i>
                        </a>
                    @else
                        <span class="btn-archtech-outline" style="opacity: 0.5; cursor: not-allowed;">
                            Next <i class="fas fa-arrow-right"></i>
                        </span>
                    @endif
                </div>
            </div>
            @endif
        </div>
    </div>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Filter functionality
            const statusFilter = document.getElementById('statusFilter');
            const authorFilter = document.getElementById('authorFilter');
            const searchInput = document.getElementById('searchInput');
            const searchBtn = document.getElementById('searchBtn');

            function applyFilters() {
                const status = statusFilter.value;
                const author = authorFilter.value;
                const search = searchInput.value;

                let url = new URL(window.location.href);
                let params = new URLSearchParams(url.search);

                if (status) params.set('status', status);
                else params.delete('status');

                if (author) params.set('author', author);
                else params.delete('author');

                if (search) params.set('search', search);
                else params.delete('search');

                params.delete('page'); // Reset to page 1 when filtering

                window.location.href = url.pathname + '?' + params.toString();
            }

            statusFilter.addEventListener('change', applyFilters);
            authorFilter.addEventListener('change', applyFilters);
            searchBtn.addEventListener('click', applyFilters);
            searchInput.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') applyFilters();
            });

            // Set current filter values from URL
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.get('status')) {
                statusFilter.value = urlParams.get('status');
            }
            if (urlParams.get('author')) {
                authorFilter.value = urlParams.get('author');
            }
            if (urlParams.get('search')) {
                searchInput.value = urlParams.get('search');
            }

            // Active link highlighting
            const currentPath = window.location.pathname;
            document.querySelectorAll('.nav-link-admin').forEach(link => {
                if (link.getAttribute('href') === currentPath) {
                    link.classList.add('active');
                }
            });
        });
    </script>
</body>
</html>
