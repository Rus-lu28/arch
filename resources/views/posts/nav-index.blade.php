<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Archtech Industries</title>

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{asset('homepage/file/assets/faviconlogo.png')}}" />

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&family=Montserrat:wght@400;500;600&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <!-- Add Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">


    <style>
        :root {
            --primary-color: rgb(1, 101, 99);
            --white: #ffffff;
            --shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

                /* Adjust navbar collapse for mobile */
        @media (max-width: 992px) {
            .navbar-collapse {
                background-color: var(--primary-color);
                padding: 1rem !important;
                margin-top: 0.5rem !important;
                border-radius: 0 0 8px 8px !important;
            }

            .navbar-nav {
                text-align: center;
            }

            .nav-link {
                padding: 0.5rem 0 !important;
            }

            .dropdown-menu {
                text-align: center;
                background-color: rgba(0, 0, 0, 0.2) !important;
                border: none !important;
            }
        }

        /* Services Section */
        .page-section {
            padding: 80px 0;
        }

        .service-card {
            height: 100%;
            border: 1px solid #eaeaea;
            border-radius: 8px;
            transition: all 0.3s ease;
            overflow: hidden;
        }

        .service-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow);
        }

        .service-icon {
            padding: 40px 30px;
            text-align: center;
        }

        .service-icon i {
            font-size: 3rem;
            margin-bottom: 20px;
        }

        .service-content {
            padding: 30px;
        }

        /* About Section */
        .core-value-card {
            height: 100%;
            border: 1px solid #eaeaea;
            border-radius: 8px;
            padding: 30px;
            transition: all 0.3s ease;
        }

        .core-value-card:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow);
        }

        .stat-card {
            text-align: center;
            padding: 20px;
            background: white;
            border-radius: 8px;
            border: 1px solid #eaeaea;
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: bold;
            color: var(--primary-color);
        }

        /* Contact Section */
        #contact {
            background-color: #f8f9fa;
            padding: 80px 0;
        }

        /* Footer */
        .footer {
            background-color: #212529;
            color: white;
            padding: 40px 0;
        }

        /* Modal Styles */
        .portfolio-modal .modal-header {
            background-color: var(--primary-color);
            color: white;
        }

        .product-modal-card {
            height: 100%;
            border: 1px solid #eaeaea;
            border-radius: 8px;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .product-modal-card:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow);
        }

        .product-image-container {
            height: 200px;
            overflow: hidden;
        }

        .product-image-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .product-info {
            padding: 20px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .masthead {
                padding: 120px 0 180px;
            }

            .page-section {
                padding: 60px 0;
            }

            .service-icon {
                padding: 30px 20px;
            }

            .service-content {
                padding: 20px;
            }
        }

            /* Masthead Animations */
        .title-animate {
            opacity: 0;
            transform: translateY(30px);
            animation: fadeInUp 1s ease forwards 0.3s;
        }

        .subtitle-animate {
            opacity: 0;
            transform: translateY(30px);
            animation: fadeInUp 1s ease forwards 0.6s;
        }

        .btn-cta {
            opacity: 0;
            transform: translateY(30px);
            animation: fadeInUp 1s ease forwards 0.9s;
            transition: all 0.3s ease;
        }

    /* Animation Keyframes */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

        /* Hover Effects */
        .title-animate:hover {
            transform: scale(1.02);
            text-shadow: 0 5px 15px rgba(0,0,0,0.3);
            transition: all 0.3s ease;
        }

        .subtitle-animate:hover {
            transform: scale(1.05);
            color: #f0f0f0 !important;
            transition: all 0.3s ease;
        }

        .btn-cta:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
            background-color: #fff;
            color: var(--primary-color);
            transition: all 0.3s ease;
        }

        /*Carousel Effect MASTHEAD */
        .masthead {
            position: relative;
            min-height: 100vh;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #1a1a2e;
        }

            /* Sidebar Navigation */
            .masthead-nav {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            z-index: 3;
            background: rgba(0, 0, 0, 0.7);
            backdrop-filter: blur(5px);
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        .nav-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 0;
        }

        .nav-services {
            display: flex;
            flex-wrap: wrap;
            gap: 30px;
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .nav-services li {
            position: relative;
        }

        .nav-services a {
            color: white;
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
            transition: all 0.3s ease;
            padding: 5px 0;
            display: block;
        }

        .nav-services a:hover {
            color: var(--primary-color, #007bff);
            transform: translateY(-2px);
        }

        .nav-services a::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--primary-color, #007bff);
            transition: width 0.3s ease;
        }

        .nav-services a:hover::after {
            width: 100%;
        }

        .nav-contact-btn {
            align-items: end;
            background: #06a17d;
            color: white;
            border: none;
            padding: 10px 25px;
            border-radius: 4px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .nav-contact-btn:hover {
            background: #293949;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 123, 255, 0.3);
            color: white;
            text-decoration: none;
        }

        /* Responsive for sidebar nav */
        @media (max-width: 992px) {
            .nav-services {
                gap: 20px;
            }

            .nav-services a {
                font-size: 0.85rem;
            }
        }

        @media (max-width: 768px) {
            .masthead-nav {
                padding: 10px 0;
            }

            .nav-container {
                flex-direction: column;
                gap: 15px;
            }

            .nav-services {
                justify-content: center;
                gap: 15px;
            }

            .nav-services a {
                font-size: 0.8rem;
            }
        }

        @media (max-width: 576px) {
            .nav-services {
                gap: 10px;
            }

            .nav-services a {
                font-size: 0.75rem;
            }

            .nav-contact-btn {
                padding: 8px 20px;
                font-size: 0.9rem;
            }
        }

        /* BACKGROUND CAROUSEL */
        .bg-carousel {
            position: absolute;
            inset: 0;
            width: 500%;
            height: 100%;
            display: flex;
            animation: bgSlide 25s infinite linear;
            z-index: 1;
        }

        /* EACH SLIDE */
        .bg-slide {
            width: 20%;
            height: 100%;
            background-size: cover;
            background-position: center;
            position: relative;
        }

        /* DARK OVERLAY */
        .bg-slide::before {
            content: '';
            position: absolute;
            inset: 0;
            background: rgba(0,0,0,0.45);
        }

        /* BACKGROUND IMAGES */
        .bg-slide:nth-child(1) {
            background-image: url('homepage/file/assets/img/fire.jpg');
        }
        .bg-slide:nth-child(2) {
            background-image: url('homepage/file/assets/img/civil.jpg');
        }
        .bg-slide:nth-child(3) {
            background-image: url('homepage/file/assets/img/tempbg.jpg');
        }
        .bg-slide:nth-child(4) {
            background-image: url('homepage/file/assets/img/tempbg.jpg');
        }
        .bg-slide:nth-child(5) {
            background-image: url('homepage/file/assets/img/tempbg.jpg');
        }

        /* CONTENT ABOVE BACKGROUND */
        .masthead .container {
            position: relative;
            z-index: 2;
        }

        /* ANIMATIONS */
        @keyframes bgSlide {
            0%, 15%   { transform: translateX(0); }
            20%, 35%  { transform: translateX(-20%); }
            40%, 55%  { transform: translateX(-40%); }
            60%, 75%  { transform: translateX(-60%); }
            80%, 95%  { transform: translateX(-80%); }
            100%      { transform: translateX(0); }
        }

        /* OPTIONAL TEXT ANIMATIONS */
        .title-animate {
            animation: fadeUp 1.2s ease forwards;
        }

        .subtitle-animate {
            animation: fadeUp 1.5s ease forwards;
        }
        .btn-animate {
            animation: fadeUp 1.8s ease forwards;
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(25px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .masthead {
                min-height: 80vh;
            }
        }

        /*client carousel*/
        .carousel-inner {
            display: flex;
        }

        .carousel-item {

            transition: transform 10s ease-in-out;

        }



    </style>

</head>

<body id="page-top">
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top" style="background-color: var(--primary-color); min-height: 60px;">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="#page-top" style="height: 60px; padding: 0;">
                <img src="{{ asset('homepage/file/assets/navlogo.png') }}" alt="Archtech Industries Logo" style="max-height: 70px; margin-top: 5px; width: auto;">
            </a>

            <button class="navbar-toggler p-1 px-2 border-1 border-white" type="button" data-bs-toggle="collapse" data-bs-target="#navbarResponsive"
                    aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarResponsive">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link px-3" href="#services">Services</a></li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle px-3" href="#" role="button"
                           data-bs-toggle="dropdown" aria-expanded="false">
                            Products
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('fire-pro.index') }}">Fire Protection</a></li>
                            <li><a class="dropdown-item" href="#">Mechanical</a></li>
                            <li><a class="dropdown-item" href="{{ Route('electrical.index') }}">Electrical</a></li>
                            <li><a class="dropdown-item" href="#">Auxiliary</a></li>
                            <li><a class="dropdown-item" href="#">Material Handling</a></li>
                            <li><a class="dropdown-item" href="{{ Route('material.index') }}">Tools & lifting equipment</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="#">All Products</a></li>
                        </ul>
                    </li>

                    <li class="nav-item"><a class="nav-link px-3" href="#about">About</a></li>
                    <li class="nav-item"><a class="nav-link px-3" href="#projects">Projects</a></li>

                    <a href="#contact" class="nav-contact-btn">Contact us</a>
                </ul>
            </div>
        </div>
    </nav>

      <!-- Page Content -->
      <main class="main-content">
        @yield('content')
    </main>

    <footer class="bg-dark text-light pt-5 pb-3 mt-5">
        <div class="container">
            <div class="row text-center text-md-start">

                <!-- Company Info -->
                <div class="col-md-4 mb-4">
                    <h5 class="fw-bold">Archtech Industries</h5>
                    <p class="small text-muted">
                        Providing reliable engineered systems and innovative solutions for modern industries.
                    </p>
                </div>

                <!-- Quick Links -->
                <div class="col-md-2 mb-4">
                    <h6 class="fw-semibold">Quick Links</h6>
                    <ul class="list-unstyled">
                        <li><a href="#" class="text-decoration-none text-muted">Home</a></li>
                        <li><a href="#" class="text-decoration-none text-muted">Products</a></li>
                        <li><a href="#" class="text-decoration-none text-muted">Services</a></li>
                        <li><a href="#" class="text-decoration-none text-muted">Contact</a></li>
                    </ul>
                </div>

                <!-- Support -->
                <div class="col-md-3 mb-4">
                    <h6 class="fw-semibold">Support</h6>
                    <ul class="list-unstyled">
                        <li><a href="#" class="text-decoration-none text-muted">Help Center</a></li>
                        <li><a href="#" class="text-decoration-none text-muted">FAQs</a></li>
                        <li><a href="#" class="text-decoration-none text-muted">Privacy Policy</a></li>
                        <li><a href="#" class="text-decoration-none text-muted">Terms of Service</a></li>
                    </ul>
                </div>
                <!-- Support -->
                <div class="col-md-3 mb-4">
                    <h6 class="fw-semibold">Brands</h6>
                    <ul class="list-unstyled">
                        <li><a href="#" class="text-decoration-none text-muted">Help Center</a></li>
                        <li><a href="#" class="text-decoration-none text-muted">FAQs</a></li>
                        <li><a href="#" class="text-decoration-none text-muted">Privacy Policy</a></li>
                        <li><a href="#" class="text-decoration-none text-muted">Terms of Service</a></li>
                    </ul>
                </div>

                <!-- Contact -->
                <div class="col-md-6 mb-4">
                    <h6 class="fw-semibold">Contact Us</h6>
                    <p class="small text-muted mb-1"><i class="fa-solid fa-location-dot"></i> Yellow Bell Lower Cayam St. RLJB Purok 18, Colon,
                        City of Naga, Cebu Philippines</p>
                    <p class="small text-muted mb-1"><i class="fa-solid fa-phone"></i> +63 969 193 8522</p>
                    <p class="small text-muted mb-1"><i class="fa-solid fa-at"></i> jophetbaruel.archtechphil@gmail.com</p>
                    <p class="small text-muted"><i class="fa-brands fa-facebook"></i> Archtech Industries</p>
                </div>

            </div>

            <!-- Divider -->
            <hr class="border-secondary">

            <!-- Bottom Row -->
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center">
                <p class="small text-muted mb-2 mb-md-0">
                    © 2026 Archtech Industries. All rights reserved.
                </p>

                <!-- Social Icons (Bootstrap Icons) -->
                <div class="d-flex gap-3">
                    <a href="https://www.facebook.com/profile.php?id=100078186617093" class="text-muted fs-5"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="text-muted fs-5"><i class="bi bi-twitter-x"></i></a>
                    <a href="#" class="text-muted fs-5"><i class="bi bi-linkedin"></i></a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Simple form submission
        document.getElementById('contactForm').addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Thank you for your message! We will contact you soon.');
            this.reset();
        });

        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

    </script>
</body>
</html>

