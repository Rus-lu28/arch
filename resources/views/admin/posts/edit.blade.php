<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Post - Archtech Admin</title>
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

        .btn-archtech {
            background: linear-gradient(135deg, var(--archtech-primary) 0%, var(--archtech-dark) 100%);
            color: white;
            border: none;
            padding: 10px 25px;
            border-radius: 5px;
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
            padding: 10px 25px;
            border-radius: 5px;
            font-weight: 600;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .btn-archtech-outline:hover {
            background: var(--archtech-primary);
            color: white;
            transform: translateY(-2px);
        }

        .form-control {
            border: 1px solid #dee2e6;
            border-radius: 5px;
            padding: 10px 15px;
            width: 100%;
            transition: border-color 0.3s ease;
        }

        .form-control:focus {
            border-color: var(--archtech-primary);
            box-shadow: 0 0 0 0.2rem rgba(8, 68, 51, 0.25);
            outline: none;
        }

        .form-select {
            border: 1px solid #dee2e6;
            border-radius: 5px;
            padding: 10px 15px;
            width: 100%;
            background-color: white;
            transition: border-color 0.3s ease;
        }

        .form-select:focus {
            border-color: var(--archtech-primary);
            box-shadow: 0 0 0 0.2rem rgba(8, 68, 51, 0.25);
            outline: none;
        }

        .form-control.is-invalid,
        .form-select.is-invalid {
            border-color: #dc3545;
        }

        .invalid-feedback {
            color: #dc3545;
            font-size: 0.875rem;
            margin-top: 5px;
        }

        .form-label {
            font-weight: 600;
            color: var(--archtech-primary);
            margin-bottom: 8px;
            display: block;
        }

        .form-check {
            margin-bottom: 10px;
            padding-left: 0;
            display: flex;
            align-items: center;
        }

        .form-check-input {
            margin-right: 10px;
            margin-top: 0;
        }

        .form-check-label {
            display: flex;
            align-items: center;
            cursor: pointer;
        }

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

        .text-danger {
            color: #dc3545;
        }

        .text-muted {
            color: #6c757d;
            font-size: 0.875rem;
        }

        .d-grid {
            display: grid;
        }

        .gap-2 {
            gap: 10px;
        }

        .mb-3 {
            margin-bottom: 15px;
        }

        .mb-4 {
            margin-bottom: 20px;
        }

        .me-2 {
            margin-right: 10px;
        }

        .row {
            display: flex;
            flex-wrap: wrap;
            margin-right: -15px;
            margin-left: -15px;
        }

        .col-lg-8, .col-lg-4 {
            padding-right: 15px;
            padding-left: 15px;
            box-sizing: border-box;
        }

        .col-lg-8 {
            flex: 0 0 66.666667%;
            max-width: 66.666667%;
        }

        .col-lg-4 {
            flex: 0 0 33.333333%;
            max-width: 33.333333%;
        }

        /* Sidebar Styles */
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

        /* Category-Brand relationship styling */
        .category-brand-relationship {
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 20px;
            background: #f8f9fa;
            margin-bottom: 20px;
        }

        .brand-section {
            display: none;
            margin-top: 15px;
            padding: 15px;
            background: white;
            border-radius: 5px;
            border-left: 3px solid var(--archtech-primary);
        }

        .brand-section.active {
            display: block;
        }

        .brand-options {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            gap: 10px;
            margin-top: 10px;
        }

        .brand-option {
            padding: 10px;
            border: 1px solid #dee2e6;
            border-radius: 5px;
            cursor: pointer;
            transition: all 0.2s ease;
            text-align: center;
        }

        .brand-option:hover {
            background: #e9ecef;
            border-color: var(--archtech-primary);
        }

        .brand-option.selected {
            background: var(--archtech-primary);
            color: white;
            border-color: var(--archtech-primary);
        }

        /* Category options styling */
        .category-options {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .category-item {
            display: flex;
            align-items: center;
            padding: 12px 15px;
            background: white;
            border: 1px solid #dee2e6;
            border-radius: 5px;
            transition: all 0.2s ease;
        }

        .category-item:hover {
            border-color: var(--archtech-primary);
            background: rgba(8, 68, 51, 0.02);
        }

        .category-item input[type="radio"] {
            margin-right: 12px;
            width: 18px;
            height: 18px;
        }

        .category-name {
            font-weight: 500;
            color: var(--archtech-primary);
        }

        /* Status options styling */
        .status-options {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .status-item {
            display: flex;
            align-items: center;
            padding: 12px 15px;
            background: white;
            border: 1px solid #dee2e6;
            border-radius: 5px;
            transition: all 0.2s ease;
        }

        .status-item:hover {
            border-color: var(--archtech-primary);
            background: rgba(8, 68, 51, 0.02);
        }

        .status-item input[type="radio"] {
            margin-right: 12px;
            width: 18px;
            height: 18px;
        }

        .status-name {
            font-weight: 500;
            color: var(--archtech-dark);
            display: flex;
            align-items: center;
            gap: 8px;
        }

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

            .brand-options {
                grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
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

        <!-- Main content -->
        <div class="admin-main">
            <!-- Header -->
            <div class="admin-header">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <h1 style="color: #084433; margin: 0 0 5px 0;">Edit Post: {{ $post->title }}</h1>
                        <p class="text-muted" style="margin: 0;">Update your blog content</p>
                    </div>
                    <div style="text-align: right;">
                        <span class="text-muted">
                            <i class="fas fa-calendar-alt me-1"></i>
                            {{ now()->format('F j, Y') }}
                        </span>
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

            @if($errors->any())
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    <ul style="margin: 0; padding-left: 20px;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Form -->
            <div class="admin-card">
                <div class="admin-card-header mb-4">
                    <h3 class="admin-card-title">
                        <i class="fas fa-edit me-2"></i>Edit Post: {{ $post->title }}
                    </h3>
                </div>

                <form action="{{ route('admin.posts.update', $post) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-lg-8">
                            <!-- Post Title -->
                            <div class="mb-4">
                                <label for="title" class="form-label">
                                    Post Title <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control @error('title') is-invalid @enderror"
                                       id="title" name="title" value="{{ old('title', $post->title) }}"
                                       placeholder="Enter post title" required>
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Category & Brand Selection -->
                            <div class="category-brand-relationship mb-4">
                                <h4 class="form-label mb-3">Category & Brand</h4>

                                <!-- Category Selection - FIXED LAYOUT -->
                                <div class="mb-3">
                                    <label class="form-label">Select Category <span class="text-danger">*</span></label>
                                    <div class="category-options">
                                        @php
                                            $currentCategory = old('category', $post->category ? $post->category->name : '');
                                        @endphp
                                        @foreach(['Fire Protection', 'Mechanical', 'Electrical', 'Auxilliary', 'Material Handling & Special Product'] as $category)
                                        <div class="category-item">
                                            <input class="form-check-input category-radio" type="radio"
                                                   name="category" value="{{ $category }}"
                                                   id="cat{{ $loop->index }}"
                                                   data-category="{{ strtolower(str_replace(' ', '_', $category)) }}"
                                                   {{ $currentCategory == $category ? 'checked' : '' }}>
                                            <label class="category-name" for="cat{{ $loop->index }}">
                                                {{ $category }}
                                            </label>
                                        </div>
                                        @endforeach
                                    </div>
                                    @error('category')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Brand Selection (Hidden by default) -->
                                @php
                                    $currentBrand = old('brand', $post->brand ? $post->brand->name : '');
                                @endphp

                                <div id="fireProtectionBrands" class="brand-section">
                                    <label class="form-label">Fire Protection Brands <span class="text-danger">*</span></label>
                                    <div class="brand-options">
                                        @foreach(['HD Fire', 'Kidde', 'Buckeye', 'Lehavot', 'Nittan', 'Honeywell', 'Protectowire', 'Bristol', 'Eaton', 'Pentair', 'Ansul', 'Amerex', 'Tyco', 'Rotarex'] as $brand)
                                        <div class="brand-option" data-value="{{ $brand }}">
                                            {{ $brand }}
                                        </div>
                                        @endforeach
                                    </div>
                                    <input type="hidden" id="fireProtectionBrand" name="brand" value="{{ $currentCategory == 'Fire Protection' ? $currentBrand : '' }}">
                                </div>

                                <div id="mechanicalBrands" class="brand-section">
                                    <label class="form-label">Mechanical Brands <span class="text-danger">*</span></label>
                                    <div class="brand-options">
                                        @foreach(['Carrier', 'Trane', 'Daikin', 'Mitsubishi', 'Johnson Controls'] as $brand)
                                        <div class="brand-option" data-value="{{ $brand }}">
                                            {{ $brand }}
                                        </div>
                                        @endforeach
                                    </div>
                                    <input type="hidden" id="mechanicalBrand" name="brand" value="{{ $currentCategory == 'Mechanical' ? $currentBrand : '' }}">
                                </div>

                                <div id="electricalBrands" class="brand-section">
                                    <label class="form-label">Electrical Brands <span class="text-danger">*</span></label>
                                    <div class="brand-options">
                                        @foreach(['Schneider Electric', 'ABB', 'Siemens', 'Eaton', 'Legrand'] as $brand)
                                        <div class="brand-option" data-value="{{ $brand }}">
                                            {{ $brand }}
                                        </div>
                                        @endforeach
                                    </div>
                                    <input type="hidden" id="electricalBrand" name="brand" value="{{ $currentCategory == 'Electrical' ? $currentBrand : '' }}">
                                </div>
                                @error('brand')
                                    <div class="text-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Content -->
                            <div class="mb-4">
                                <label for="content" class="form-label">
                                    Content <span class="text-danger">*</span>
                                </label>
                                <textarea class="form-control @error('content') is-invalid @enderror"
                                          id="content" name="content" rows="10"
                                          placeholder="Write your post content here..." required>{{ old('content', $post->content) }}</textarea>
                                @error('content')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Product Name -->
                            <div class="mb-4">
                                <label for="product_name" class="form-label">
                                    Product Name <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control @error('product_name') is-invalid @enderror"
                                       id="product_name" name="product_name"
                                       value="{{ old('product_name', $post->product_name) }}"
                                       placeholder="Enter product name" required>
                                @error('product_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Name of the product featured in this post.</small>
                            </div>
                        </div>

                        <div class="col-lg-4">
                            <!-- Publish Status -->
                            <div class="admin-card mb-4">
                                <div class="admin-card-header">
                                    <h4 class="admin-card-title mb-0">
                                        <i class="fas fa-paper-plane me-2"></i>Publish
                                    </h4>
                                </div>
                                <div class="p-3">
                                    <div class="mb-3">
                                        <label class="form-label">Status</label>
                                        <div class="status-options">
                                            <div class="status-item">
                                                <input class="form-check-input" type="radio" name="is_published"
                                                       id="statusDraft" value="0"
                                                       {{ old('is_published', $post->is_published) == 0 ? 'checked' : '' }}>
                                                <label class="status-name" for="statusDraft">
                                                    <i class="fas fa-save"></i>
                                                    Save as Draft
                                                </label>
                                            </div>
                                            <div class="status-item">
                                                <input class="form-check-input" type="radio" name="is_published"
                                                       id="statusPublished" value="1"
                                                       {{ old('is_published', $post->is_published) == 1 ? 'checked' : '' }}>
                                                <label class="status-name" for="statusPublished">
                                                    <i class="fas fa-check-circle"></i>
                                                    Publish
                                                </label>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Publish Date -->
                                    <div class="mb-3">
                                        <label for="published_at" class="form-label">Publish Date</label>
                                        <input type="datetime-local" class="form-control @error('published_at') is-invalid @enderror"
                                               id="published_at" name="published_at"
                                               value="{{ old('published_at', $post->published_at ? $post->published_at->format('Y-m-d\TH:i') : '') }}">
                                        @error('published_at')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <small class="text-muted">Leave blank to publish immediately or schedule for future.</small>
                                    </div>

                                    <div class="d-grid gap-2">
                                        <button type="submit" class="btn-archtech">
                                            <i class="fas fa-paper-plane me-2"></i>Update Post
                                        </button>
                                        <button type="submit" name="draft" value="1" class="btn-archtech-outline">
                                            <i class="fas fa-save me-2"></i>Save Draft
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Featured Image -->
                            <div class="admin-card mb-4">
                                <div class="admin-card-header">
                                    <h4 class="admin-card-title mb-0">
                                        <i class="fas fa-image me-2"></i>Featured Image
                                    </h4>
                                </div>
                                <div class="p-3">
                                    <!-- Current Image -->
                                    @if($post->featured_image)
                                        <div class="mb-3 text-center">
                                            <img src="{{ asset('storage/' . $post->featured_image) }}"
                                                 alt="Current Featured Image"
                                                 class="img-fluid rounded mb-2" style="max-height: 150px;">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox"
                                                       name="remove_featured_image" id="removeFeaturedImage" value="1">
                                                <label class="form-check-label text-danger" for="removeFeaturedImage">
                                                    Remove current image
                                                </label>
                                            </div>
                                        </div>
                                    @endif

                                    <!-- New Image Upload -->
                                    <div class="mb-3">
                                        <label for="featured_image" class="form-label">
                                            {{ $post->featured_image ? 'Upload New Image' : 'Upload Image' }}
                                        </label>
                                        <input type="file" class="form-control @error('featured_image') is-invalid @enderror"
                                               id="featured_image" name="featured_image"
                                               accept="image/*">
                                        @error('featured_image')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div id="imagePreview" class="text-center mt-3" style="display: none;">
                                        <img id="previewImage" src="" alt="Preview" class="img-fluid rounded" style="max-height: 200px;">
                                    </div>
                                    <small class="text-muted">Recommended size: 1200x630px. Max file size: 2MB.</small>
                                </div>
                            </div>

                            <!-- Tags -->
                            <div class="admin-card">
                                <div class="admin-card-header">
                                    <h4 class="admin-card-title mb-0">
                                        <i class="fas fa-tags me-2"></i>Tags
                                    </h4>
                                </div>
                                <div class="p-3">
                                    <div class="mb-3">
                                        <label class="form-label">Update Tags <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('tags') is-invalid @enderror"
                                               name="tags" placeholder="Enter tags separated by commas"
                                               value="{{ old('tags', $post->tags) }}" required>
                                        @error('tags')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <small class="text-muted">Example: fire-safety, electrical, installation</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const categoryRadios = document.querySelectorAll('.category-radio');
            const brandOptions = document.querySelectorAll('.brand-option');
            const brandSections = document.querySelectorAll('.brand-section');

            // Handle category selection
            categoryRadios.forEach(radio => {
                radio.addEventListener('change', function() {
                    // Hide all brand sections first
                    brandSections.forEach(section => {
                        section.classList.remove('active');
                    });

                    // Show the corresponding brand section
                    const category = this.dataset.category;
                    if (category === 'fire_protection') {
                        document.getElementById('fireProtectionBrands').classList.add('active');
                        restoreBrandSelection('fireProtectionBrand');
                    } else if (category === 'mechanical') {
                        document.getElementById('mechanicalBrands').classList.add('active');
                        restoreBrandSelection('mechanicalBrand');
                    } else if (category === 'electrical') {
                        document.getElementById('electricalBrands').classList.add('active');
                        restoreBrandSelection('electricalBrand');
                    } else {
                        // For Auxilliary and Material Handling, hide brand selection
                        document.querySelectorAll('input[name="brand"]').forEach(input => {
                            input.value = '';
                        });
                    }
                });

                // If category is already selected from old input
                if (radio.checked) {
                    radio.dispatchEvent(new Event('change'));
                }
            });

            // Handle brand selection
            brandOptions.forEach(option => {
                option.addEventListener('click', function() {
                    const brandValue = this.dataset.value;
                    const parentSection = this.closest('.brand-section');

                    // Remove selected class from all options in this section
                    parentSection.querySelectorAll('.brand-option').forEach(opt => {
                        opt.classList.remove('selected');
                    });

                    // Add selected class to clicked option
                    this.classList.add('selected');

                    // Update hidden input - ALL brand inputs have same name
                    document.querySelectorAll('input[name="brand"]').forEach(input => {
                        input.value = brandValue;
                    });
                });
            });

            // Restore brand selection from old input
            function restoreBrandSelection(sectionId) {
                const section = document.getElementById(sectionId + 's');
                const oldBrand = '{{ old("brand", $post->brand ? $post->brand->name : "") }}';
                if (oldBrand) {
                    section.querySelectorAll('.brand-option').forEach(option => {
                        if (option.dataset.value === oldBrand) {
                            option.classList.add('selected');
                            document.querySelectorAll('input[name="brand"]').forEach(input => {
                                input.value = oldBrand;
                            });
                        }
                    });
                }
            }

            // Form validation before submit
            document.querySelector('form').addEventListener('submit', function(e) {
                const selectedCategory = document.querySelector('input[name="category"]:checked');
                const brandInputs = document.querySelectorAll('input[name="brand"]');
                let hasBrand = false;

                brandInputs.forEach(input => {
                    if (input.value.trim() !== '') {
                        hasBrand = true;
                    }
                });

                if (!selectedCategory) {
                    e.preventDefault();
                    alert('Please select a category');
                    return;
                }

                // Check if brand is required for the selected category
                const category = selectedCategory.dataset.category;
                if (['fire_protection', 'mechanical', 'electrical'].includes(category) && !hasBrand) {
                    e.preventDefault();
                    alert('Please select a brand');
                    return;
                }
            });

            // Set default publish date to now if publishing
            const publishedAtInput = document.getElementById('published_at');
            const statusPublishedRadio = document.getElementById('statusPublished');

            if (statusPublishedRadio) {
                statusPublishedRadio.addEventListener('change', function() {
                    if (this.checked && !publishedAtInput.value) {
                        const now = new Date();
                        const localDateTime = now.toISOString().slice(0, 16);
                        publishedAtInput.value = localDateTime;
                    }
                });
            }

            // Featured image preview
            const featuredImageInput = document.getElementById('featured_image');
            const imagePreview = document.getElementById('imagePreview');
            const previewImage = document.getElementById('previewImage');

            if (featuredImageInput) {
                featuredImageInput.addEventListener('change', function() {
                    if (this.files && this.files[0]) {
                        const reader = new FileReader();

                        reader.onload = function(e) {
                            previewImage.src = e.target.result;
                            imagePreview.style.display = 'block';
                        }

                        reader.readAsDataURL(this.files[0]);
                    } else {
                        imagePreview.style.display = 'none';
                    }
                });
            }

            // Initialize selections on page load
            setTimeout(() => {
                const selectedCategory = document.querySelector('.category-radio:checked');
                if (selectedCategory) {
                    selectedCategory.dispatchEvent(new Event('change'));
                }
            }, 100);
        });
    </script>
</body>
</html>
