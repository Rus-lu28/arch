@extends('posts.nav-index')

@section('content')
    <masthead class="masthead">
        <div class="bg-carousel">
            <div class="bg-slide"></div>
            <div class="bg-slide"></div>
            <div class="bg-slide"></div>
            <div class="bg-slide"></div>
            <div class="bg-slide"></div>
        </div>

        <div class="container">
            <h1 class="display-4 fw-bold mb-4 text-white title-animate">
                Archtech Industries
            </h1>
            <p class="lead mb-5 text-white subtitle-animate">
                Your Partner in Innovation, Safety, and Design Excellence.<br>
 From Fire Protection Systems to Interior & Exterior Design, and <br> MEP-Auxiliary Works,
we build solutions that protect,perform, and inspire.
            </p>

            <a href="#contact" class="nav-contact-btn btn-animate ">Get Started</a>
        </div>


    </masthead>

    <!-- Services Section -->
    <section class="page-section" id="services">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold mb-4">Our Services & Product Line</h2>
                <p class="text-muted mb-5">We deliver integrated protection systems and construction services with precision engineering and uncompromising quality.</p>
            </div>

            <div class="row g-4">

                <!-- Fire Protection -->
                <div class="row align-items-center g-3">
                    <!-- Project Image -->
                    <div class="col-lg-6 text-center">
                        <img src="{{ asset('homepage/file/assets/img/services/fire.jpg') }}"
                            alt="Completed Project"
                            class="img-fluid rounded-1 shadow-sm"
                            style="width:600px; height:400px; object-fit:cover;">
                    </div>
                    <!-- Content -->
                    <div class="col-lg-6">

                        <h2 class="fw-bold mb-2">
                            Fire Protection Systems
                        </h2>
                        <div class="">
                            <ul class="list-unstyled">
                                <h6 class="mb-2">Design-Supply-Installation & Preventive Maintenance</h6>
                                <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Fire Detectors & Alarm Systems</li>
                                <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Fluoro-K Fire Suppression System</li>
                                <li class="mb-2"><i class="fas fa-check text-success me-2"></i>FM-200 Fire Suppression System</li>
                                <li class="mb-2"><i class="fas fa-check text-success me-2"></i>C02 Fire Suppression System</li>
                                <li class="mb-2"><i class="fas fa-check text-success me-2"></i>VESDA/ASD Early Detection Device</li>
                                <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Kitchen Hood Fire Suppression Systems</li>
                                <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Sprinkler System</li>
                                <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Pre-action Fire Suppression System</li>
                                <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Fire Pump and Jockey Pump</li>
                            </ul>
                        </div>
                    </div>
                </div>
                    <!-- Electrical Works -->
                <div class="row align-items-center g-5">

                    <!-- Content (LEFT) -->
                    <div class="col-lg-6 order-1 order-lg-1">

                        <h2 class="fw-bold mb-2">
                            Civil & Construction Works
                        </h2>
                        <div class="">
                            <ul class="list-unstyled">
                                <h6 class="mb-2">Design and Build</h6>
                                <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Exterior and Interior Residential and Commercial Spaces</li>
                               <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Structural for Commericial and Residential Buildings</li>
                            </ul>
                        </div>
                    </div>
                    <!-- Project Image (RIGHT) -->
                    <div class="col-lg-6 text-center order-2 order-lg-2">
                        <img src="{{ asset('homepage/file/assets/img/services/civil.jpg') }}"
                            alt="Completed Project"
                            class="img-fluid rounded-1 shadow-sm"
                            style="width:600px; height:400px; object-fit:cover;">
                    </div>

                </div>


                <!-- Mechanical Works -->
            <div class="row align-items-center g-3">
                <!-- Project Image -->
                <div class="col-lg-6 text-center">
                    <img src="{{ asset('homepage/file/assets/img/services/auxiliary.jpg') }}"
                         alt="Completed Project"
                         class="img-fluid rounded-1 shadow-sm"
                         style="width:600px; height:400px; object-fit:cover;">
                </div>
                <!-- Content -->
                <div class="col-lg-6">

                    <h2 class="fw-bold mb-2">
                        Mechanical Works
                    </h2>
                    <div class="">
                        <ul class="list-unstyled">
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>PACU</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Smoke Control</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Smoke Extraction</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Plumbing Works</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Air Conditioning installation</li>
                           <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Preventive Maintenance</li>
                        </ul>
                    </div>
                </div>
            </div>




                <!-- Electrical Works -->
                <div class="row align-items-center g-5">

                    <!-- Content (LEFT) -->
                    <div class="col-lg-6 order-1 order-lg-1">

                        <h2 class="fw-bold mb-2">
                            Electrical Works
                        </h2>
                        <div class="">
                            <ul class="list-unstyled">
                                <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Electrical Installations</li>
                                <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Harmonic Filter</li>
                                <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Power Quality Analysis</li>
                                <li class="mb-2"><i class="fas fa-check text-success me-2"></i>SVGm Static var generator for power factor correction</li>
                                <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Electrical Preventive Maintenance</li>
                            </ul>
                        </div>

                    </div>

                    <!-- Project Image (RIGHT) -->
                    <div class="col-lg-6 text-center order-2 order-lg-2">
                        <img src="{{ asset('homepage/file/assets/img/services/electrical.png') }}"
                            alt="Completed Project"
                            class="img-fluid rounded-1 shadow-sm"
                            style="width:600px; height:400px; object-fit:cover;">
                    </div>

                </div>


                <!-- Auxiliary Works -->
                <div class="row align-items-center g-3">
                    <!-- Project Image -->
                    <div class="col-lg-6 text-center">
                        <img src="{{ asset('homepage/file/assets/img/services/auxiliary.jpg') }}"
                             alt="Completed Project"
                             class="img-fluid rounded-1 shadow-sm"
                             style="width:600px; height:400px; object-fit:cover;">
                    </div>
                    <!-- Content -->
                    <div class="col-lg-6">

                        <h2 class="fw-bold mb-2">
                            Auxilliary Workss
                        </h2>
                        <div class="">
                            <ul class="list-unstyled">
                                <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Structured cabling (CAT6, fiber optics, patch panels, racks)</li>
                                <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Telephone and intercom wiring</li>
                                <li class="mb-2"><i class="fas fa-check text-success me-2"></i>CCTV and security system cabling</li>
                                <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Public Address (PA) / Background Music (BGM) systems</li>
                                <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Fire alarm and detection cabling</li>
                                <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Building Management System (BMS) connections</li>
                            </ul>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- About Section -->
    <section class="page-section bg-light" id="about">
        <div class="container">
            <div class="text-center mb-2">
                {{-- <span class="badge bg-primary mb-3 px-3 py-2"></span> --}}
                <h2 class="fw-bold mb-4">ABOUT US</h2>
            </div>

            <!-- Company Intro -->
            <div class="bg-white rounded-4 p-4 mb-2">
                <div class="row align-items-center">
                    <div class="">
                        <p class="lead">
                        <strong class="text-bold">ARCHTECH INDUSTRIES</strong> is a proud Filipino-owned engineering firm delivering comprehensive infrastructure solutions with headquarters in Davao City.We specialize in comprehensive Fire Protection Systems, while also providing expertise in architectural, civil, mechanical, electrical, and plumbing services.
                        The company was founded by three dedicated engineers with extensive experience in the construction and building management industry, driven by a shared vision to deliver reliable, innovative, and high-quality solutions to clients across various sectors.
                        </p>
                    </div>
                </div>
            </div>

                {{-- <!-- Company Stats -->
                <div class="row g-4 mb-5">
                    <div class="col-md-3 col-6">
                        <div class="stat-card">
                            <div class="stat-number">15+</div>
                            <div class="text-muted">Years Experience</div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="stat-card">
                            <div class="stat-number">200+</div>
                            <div class="text-muted">Projects Completed</div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="stat-card">
                            <div class="stat-number">3</div>
                            <div class="text-muted">Engineering Disciplines</div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="stat-card">
                            <div class="stat-number">100%</div>
                            <div class="text-muted">Filipino Owned</div>
                        </div>
                    </div>
                </div> --}}

            <!-- Mission, Vision, Values -->
            <div class="row g-4">
                <!-- Mission -->
                <div class="col-lg-4">
                    <div class="core-value-card">
                        <i class="fas fa-bullseye fa-2x text-danger mb-3"></i>
                        <h4 class="fw-bold mb-3">Our Mission</h4>
                        <p class="text-muted mb-3">
                            Our main mission is to provide clients high quality
                            products and services that is reliable, safe, affordable
                            backed with after care services.</p>
                    </div>
                </div>

                <!-- Vision -->
                <div class="col-lg-4">
                    <div class="core-value-card">
                        <i class="fas fa-eye fa-2x text-info mb-3"></i>
                        <h4 class="fw-bold mb-3">Our Vision</h4>
                        <p class="text-muted mb-3">
                            We thrive to become the industry leader of engineering
                            solutions, construction services who provides sustainability
                            and cost-effective solutions. </p>

                    </div>
                </div>

                <!-- Core Values -->
                <div class="col-lg-4">
                    <div class="core-value-card">
                        <i class="fas fa-star fa-2x text-success mb-3"></i>
                        <h4 class="fw-bold mb-3">Core Values</h4>
                        <p class="text-muted mb-3">
                            Excellence is our virtue by positioning first the needs
                            of our clients through technology, infrastructure and
                            People.
                        </p>

                    </div>
                </div>
            </div>

                <!-- CTA Section -->
            <div class="text-center p-5 mt-5 text-white rounded-1"style="background: linear-gradient(135deg, #5DB996 0%, #118B50 100%);">
                <h3 class="fw-bold mb-4">Valued Clients</h3>
                <!-- Carousel -->
                <div id="clientsCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="50" data-bs-touch="true" data-bs-pause="hover">
                    <div class="carousel-inner">

                        <!-- Slide 1 -->
                        <div class="carousel-item active">
                            <div class="d-flex justify-content-start g-0">
                                <!-- Card 1 -->
                                <div class="col-12 col-md-6 col-lg-4 d-flex justify-content-center">
                                    <article class="bg-dark rounded-3 shadow-sm p-2 w-100" style="max-width: 300px;">
                                        <section class="d-flex align-items-center justify-content-center"
                                                    style="height: 300px;">
                                            <img src="{{ asset('homepage/file/assets/nav-logo.png') }}"
                                                    style="max-width:200px; max-height:200px; object-fit:contain;">
                                        </section>
                                        <footer class="p-2">
                                            <p class="fw-bold mb-0 text-end">Archtech Industries</p>
                                        </footer>
                                    </article>
                                </div>
                                 <!-- Card 1 -->
                                 <div class="col-12 col-md-6 col-lg-4 d-flex justify-content-center">
                                    <article class="bg-dark rounded-3 shadow-sm p-2 w-100" style="max-width: 300px;">
                                        <section class="d-flex align-items-center justify-content-center"
                                                    style="height: 300px;">
                                            <img src="{{ asset('homepage/file/assets/nav-logo.png') }}"
                                                    style="max-width:200px; max-height:200px; object-fit:contain;">
                                        </section>
                                        <footer class="p-2">
                                            <p class="fw-bold mb-0 text-end">Archtech Industries</p>
                                        </footer>
                                    </article>
                                </div>
                                 <!-- Card 1 -->
                                 <div class="col-12 col-md-6 col-lg-4 d-flex justify-content-center">
                                    <article class="bg-dark rounded-3 shadow-sm p-2 w-100" style="max-width: 300px;">
                                        <section class="d-flex align-items-center justify-content-center"
                                                    style="height: 300px;">
                                            <img src="{{ asset('homepage/file/assets/nav-logo.png') }}"
                                                    style="max-width:200px; max-height:200px; object-fit:contain;">
                                        </section>
                                        <footer class="p-2">
                                            <p class="fw-bold mb-0 text-end">Archtech Industries</p>
                                        </footer>
                                    </article>
                                </div>
                            </div>
                        </div>

                        <!-- Slide 2 (example for more clients) -->
                        <div class="carousel-item">
                            <div class="d-flex justify-content-start g-1">

                                <!-- Card 1 -->
                                <div class="col-12 col-md-6 col-lg-4 d-flex justify-content-center d-none d-lg-flex">
                                    <article class="bg-dark rounded-3 shadow-sm p-2 w-100" style="max-width: 300px;">
                                        <section class="d-flex align-items-center justify-content-center"
                                                    style="height: 300px;">
                                            <img src="{{ asset('homepage/file/assets/nav-logo.png') }}"
                                                    style="max-width:200px; max-height:200px; object-fit:contain;">
                                        </section>
                                        <footer class="p-2">
                                            <p class="fw-bold mb-0 text-end">Client One</p>
                                        </footer>
                                    </article>
                                </div>
                                 <!-- Card 1 -->
                                 <div class="col-12 col-md-6 col-lg-4 d-flex justify-content-center">
                                    <article class="bg-dark rounded-3 shadow-sm p-2 w-100" style="max-width: 300px;">
                                        <section class="d-flex align-items-center justify-content-center"
                                                    style="height: 300px;">
                                            <img src="{{ asset('homepage/file/assets/faviconlogo.png') }}"
                                                    style="max-width:200px; max-height:200px; object-fit:contain;">
                                        </section>
                                        <footer class="p-2">
                                            <p class="fw-bold mb-0 text-end">Archtech Industries</p>
                                        </footer>
                                    </article>
                                </div>
                                 <!-- Card 1 -->
                                 <div class="col-12 col-md-6 col-lg-4 d-flex justify-content-center">
                                    <article class="bg-dark rounded-3 shadow-sm p-2 w-100" style="max-width: 300px;">
                                        <section class="d-flex align-items-center justify-content-center"
                                                    style="height: 300px;">
                                            <img src="{{ asset('homepage/file/assets/nav-logo.png') }}"
                                                    style="max-width:200px; max-height:200px; object-fit:contain;">
                                        </section>
                                        <footer class="p-2">
                                            <p class="fw-bold mb-0 text-end">Archtech Industries</p>
                                        </footer>
                                    </article>
                                </div>

                            </div>
                        </div>

                    </div>

                </div>
            </div>
        </div>
    </section>


    <style>
           /* Smooth dropdown animation */
    .projects-dropdown {
        overflow: hidden;
        transition: all 0.5s ease;
    }

    .dropdown-show {
        display: block !important;
        animation: slideDown 0.5s ease forwards;
    }

    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-20px);
            max-height: 0;
        }
        to {
            opacity: 1;
            transform: translateY(0);
            max-height: 2000px;
        }
    }

    /* Card hover effects */
    .card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
    }
        /* ===== CAROUSEL ===== */
        .continuous-carousel {
            overflow: hidden;
            width: 100%;
        }

        .carousel-track {
            display: flex;
            gap: 24px;
            width: max-content;
            animation: scroll 30s linear infinite;
            scroll-behavior: smooth;
        }

        /* Pause on hover */
        .continuous-carousel:hover .carousel-track {
            animation-play-state: paused;
        }

        /* CARD */
        .carousel-card {
            position: relative;
            min-width: 420px;
            height: 280px;
            border-radius: 22px;
            overflow: hidden;
            flex-shrink: 0;
        }

        .carousel-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .5s ease;
        }

        .carousel-card:hover img {
            transform: scale(1.05);
        }

        /* Badge */
        .badge-label {
            position: absolute;
            bottom: 14px;
            left: 14px;
            background: rgba(0,0,0,.6);
            color: #fff;
            padding: 6px 14px;
            border-radius: 50px;
            font-size: 14px;
        }

        /* Animation */
        @keyframes scroll {
            from { transform: translateX(0); }
            to { transform: translateX(-50%); }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .carousel-card {
                min-width: 280px;
                height: 220px;
            }
        }
        </style>

            <!-- Accomplished Projects Section -->
        <section class="page-section" id="projects">

            <div class="container text-center" style="margin-top: 30px; ">
                    <h2 class="fw-bold mb-4">
                        Over 500+ Accomplished Projects
                    </h2>

                    <!-- CAROUSEL -->
                    <div class="continuous-carousel mb-4">
                        <div class="carousel-track" id="carouselTrack">
                            <div class="carousel-card">
                                <img src="{{ asset('homepage/file/assets/img/project/Office/DSC05532.jpg') }}">
                                <span class="badge-label">Dining Room</span>
                            </div>

                            <div class="carousel-card">
                                <img src="{{ asset('homepage/file/assets/img/project/Office/DSC05532.png') }}">
                                <span class="badge-label">Bathroom</span>
                            </div>

                            <div class="carousel-card">
                                <img src="{{ asset('homepage/file/assets/img/fire.jpg') }}">
                                <span class="badge-label">Fire Protection</span>
                            </div>

                            <div class="carousel-card">
                                <img src="{{ asset('homepage/file/assets/img/project/Office/DSC05532.jpg') }}">
                                <span class="badge-label">Living Room</span>
                            </div>

                            <!-- DUPLICATES -->
                            <div class="carousel-card">
                                <img src="{{ asset('homepage/file/assets/img/project/Office/DSC05532.jpg') }}">
                                <span class="badge-label">Dining Room</span>
                            </div>

                            <div class="carousel-card">
                                <img src="{{ asset('homepage/file/assets/img/project/Office/DSC05532.jpg') }}">
                                <span class="badge-label">Bathroom</span>
                            </div>
                            <div class="carousel-card">
                                <img src="{{ asset('homepage/file/assets/img/project/Office/DSC05532.jpg') }}">
                                <span class="badge-label">Dining Room</span>
                            </div>

                            <div class="carousel-card">
                                <img src="{{ asset('homepage/file/assets/img/project/Office/DSC05532.jpg') }}">
                                <span class="badge-label">Bathroom</span>
                            </div>

                            <div class="carousel-card">
                                <img src="{{ asset('homepage/file/assets/img/project/Office/DSC05532.jpg') }}">
                                <span class="badge-label">Bedroom</span>
                            </div>

                            <div class="carousel-card">
                                <img src="{{ asset('homepage/file/assets/img/project/Office/DSC05532.jpg') }}">
                                <span class="badge-label">Living Room</span>
                            </div>

                            <!-- DUPLICATES -->
                            <div class="carousel-card">
                                <img src="{{ asset('homepage/file/assets/img/project/Office/DSC05532.jpg') }}">
                                <span class="badge-label">Dining Room</span>
                            </div>

                            <div class="carousel-card">
                                <img src="{{ asset('homepage/file/assets/img/project/Office/DSC05532.jpg') }}">
                                <span class="badge-label">Bathroom</span>
                            </div>

                        </div>


                    </div>



                    <div class="row g-4  text-white ">
                        <div class="col-md-4 ">
                            <div class="card h-100 shadow-sm " role="button" data-bs-toggle="modal" data-bs-target="#projectModal1">
                                <img src="{{asset('homepage/file/assets/img/project/fire-pro/fire-pro(1).png')}}" class="card-img-top" alt="Project 1" style="height: 200px; object-fit: cover;">
                                <div class="card-body" style="background-color: #00a28a">
                                    <h5 class="card-title text-start ">SUPPLY & INSTALLATION OF FM-200 FIRE SUPPRESSION SYSTEM</h5>
                                    <p class="card-text text-start">LOCATION: COURT OF Appeals, MCASANDIG, CAGAYAN DE ORO CITY</p>
                                </div>
                            </div>
                        </div>


                        <div class="col-md-4">
                            <div class="card h-100 shadow-sm" role="button" data-bs-toggle="modal" data-bs-target="#projectModal2">
                                <img src="https://images.unsplash.com/photo-1584622650111-993a426fbf0a" class="card-img-top" alt="Project 2" style="height: 200px; object-fit: cover;">
                                <div class="card-body" style="background-color: #00a28a">
                                    <h5 class="card-title text-start">SUPPLY & INSTALLATION OF CONVENTIONAL FDAS FOR 2 STOREY COMMERCIAL BUILDING</h5>
                                    <p class="card-text text-start ">LOCATION: POLOG, CONSOLACION, CEBU</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="card h-100 shadow-sm" role="button" data-bs-toggle="modal" data-bs-target="#projectModal3">
                                <img src="https://images.unsplash.com/photo-1505691938895-1758d7feb511" class="card-img-top" alt="Project 3" style="height: 200px; object-fit: cover;">
                                <div class="card-body" style="background-color: #00a28a">
                                    <h5 class="card-title text-start">ONE (1) YEAR COMPREHENSIVE PREVENTIVE MAINTENANCE OF FM-200 FIRE SUPPRESSION SYSTEM</h5>
                                    <p class="card-text text-start">LOCATION: CYBERZONE TOWER 2, CEBU BUSSINES PARK, CEBU CITY</p>
                                </div>
                            </div>
                        </div>

                        <!-- Add more project cards as needed -->
                        <div class="col-md-4">
                            <div class="card h-100 shadow-sm" role="button" data-bs-toggle="modal" data-bs-target="#projectModal4">
                                <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c" class="card-img-top" alt="Project 4" style="height: 200px; object-fit: cover;">
                                <div class="card-body" style="background-color: #00a28a">
                                    <h5 class="card-title text-start">Living Room Makeover</h5>
                                    <p class="card-text text-start">Contemporary living space with custom entertainment center and lighting.</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="card h-100 shadow-sm" role="button" data-bs-toggle="modal" data-bs-target="#projectModal5">
                                <img src="https://images.unsplash.com/photo-1616594039964-ae9021a400a0" class="card-img-top" alt="Project 5" style="height: 200px; object-fit: cover;">
                                <div class="card-body" style="background-color: #00a28a">
                                    <h5 class="card-title text-start">Home Office Setup</h5>
                                    <p class="card-text text-start">Ergonomic home office design with built-in storage and optimal lighting.</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="card h-100 shadow-sm" role="button" data-bs-toggle="modal" data-bs-target="#projectModal6">
                                <img src="{{asset('homepage/file/assets/img/project/fire-pro/fire-pro(4).png')}}" class="card-img-top" alt="Project 6" style="height: 200px; object-fit: cover;">
                                <div class="card-body" style="background-color: #00a28a">
                                    <h5 class="card-title text-start">SUPPLY & INSTALLATION OF KITECHON SUPPRESSION SYSTEM CAPACITY EXPANSION</h5>
                                    <p class="card-text text-start">LOCATION: MALATE, MANILA</p>
                                </div>
                            </div>
                        </div>
                    </div>

                                 <!-- View More Button -->
                                 <button class="btn btn-primary px-4 py-2 w-25" id="viewMoreBtn" style="margin-top: 30px;">
                                    View More
                                </button>

                                <!-- Hidden Projects Section (Will be shown on click) -->
                                <div class="projects-dropdown mt-4" id="projectsDropdown" style="display: none;">
                                    <div class="row g-4">
                                        <!-- Sample Project Cards - Add your actual project items here -->
                                        <div class="col-md-4">
                                            <div class="card h-100 shadow-sm">
                                                <img src="https://images.unsplash.com/photo-1505693416388-ac5ce068fe85"
                                                    class="card-img-top"
                                                    alt="Project 1"
                                                    style="height: 200px; object-fit: cover;">
                                                <div class="card-body">
                                                    <h5 class="card-title">Modern Kitchen Design</h5>
                                                    <p class="card-text">Complete kitchen renovation with modern appliances and custom cabinetry.</p>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="card h-100 shadow-sm">
                                                <img src="https://images.unsplash.com/photo-1584622650111-993a426fbf0a"
                                                    class="card-img-top"
                                                    alt="Project 2"
                                                    style="height: 200px; object-fit: cover;">
                                                <div class="card-body">
                                                    <h5 class="card-title">Luxury Bathroom</h5>
                                                    <p class="card-text">High-end bathroom renovation with premium fixtures and marble finishes.</p>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="card h-100 shadow-sm">
                                                <img src="https://images.unsplash.com/photo-1505691938895-1758d7feb511"
                                                    class="card-img-top"
                                                    alt="Project 3"
                                                    style="height: 200px; object-fit: cover;">
                                                <div class="card-body">
                                                    <h5 class="card-title">Master Bedroom Suite</h5>
                                                    <p class="card-text">Complete bedroom redesign with custom furniture and smart home integration.</p>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Add more project cards as needed -->
                                        <div class="col-md-4">
                                            <div class="card h-100 shadow-sm">
                                                <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c"
                                                    class="card-img-top"
                                                    alt="Project 4"
                                                    style="height: 200px; object-fit: cover;">
                                                <div class="card-body">
                                                    <h5 class="card-title">Living Room Makeover</h5>
                                                    <p class="card-text">Contemporary living space with custom entertainment center and lighting.</p>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="card h-100 shadow-sm">
                                                <img src="https://images.unsplash.com/photo-1616594039964-ae9021a400a0"
                                                    class="card-img-top"
                                                    alt="Project 5"
                                                    style="height: 200px; object-fit: cover;">
                                                <div class="card-body">
                                                    <h5 class="card-title">Home Office Setup</h5>
                                                    <p class="card-text">Ergonomic home office design with built-in storage and optimal lighting.</p>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="card h-100 shadow-sm">
                                                <img src="https://images.unsplash.com/photo-1556909114-f6e7ad7d3136"
                                                    class="card-img-top"
                                                    alt="Project 6"
                                                    style="height: 200px; object-fit: cover;">
                                                <div class="card-body">
                                                    <h5 class="card-title">Outdoor Patio</h5>
                                                    <p class="card-text">Beautiful outdoor living space with fire pit and custom landscaping.</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Close Button (Optional) -->
                                    <button class="btn btn-outline-primary mt-4" id="viewLessBtn">
                                        View Less
                                    </button>
                                </div>

            </div>

            <!-- Modals for Projects -->
            <div class="modal fade" id="projectModal1" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                    <div class="modal-content">

                        <!-- Modal Body -->
                        <div class="modal-body">
                            <div id="projectCarousel1" class="carousel slide mb-4" data-bs-ride="carousel" data-bs-interval="2000">
                                <!-- Faster auto-slide -->
                                <div class="carousel-inner rounded">

                                    <div class="carousel-item active">
                                        <img src="{{asset('homepage/file/assets/img/project/fire-pro/fire-pro(1).png')}}" class="d-block w-100 zoomable-img" alt="Project Image 1">
                                    </div>

                                    <div class="carousel-item">
                                        <img src="{{asset('homepage/file/assets/img/project/fire-pro/fire-pro(2).png')}}" class="d-block  w-100 zoomable-img" alt="Project Image 2">
                                    </div>

                                    <div class="carousel-item">
                                        <img src="{{asset('homepage/file/assets/img/project/fire-pro/fire-pro(3).png')}}" class="d-block w-100 zoomable-img" alt="Project Image 3">
                                    </div>

                                </div>

                                <button class="carousel-control-prev" type="button" data-bs-target="#projectCarousel1" data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon"></span>
                                </button>

                                <button class="carousel-control-next" type="button" data-bs-target="#projectCarousel1" data-bs-slide="next">
                                    <span class="carousel-control-next-icon"></span>
                                </button>
                            </div>

                            <!-- Description -->
                            <h6>Project Description</h6>
                            <p>
                                Supply and installation of an FM-200 fire suppression system designed
                                to protect critical facilities from fire hazards while minimizing
                                damage to sensitive equipment.
                            </p>

                            <!-- Project Details -->
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item">
                                    <strong>Location:</strong> Court of Appeals, Mcasandig, Cagayan de Oro City
                                </li>
                                <li class="list-group-item">
                                    <strong>System Type:</strong> FM-200 Clean Agent
                                </li>
                                <li class="list-group-item">
                                    <strong>Scope:</strong> Design, supply, installation, testing & commissioning
                                </li>
                            </ul>

                        </div>

                        <!-- Modal Footer -->
                        <div class="d-flex align-items-center justify-content-between p-2">
                            <h5 class="modal-title mb-0">FM-200 Fire Suppression System Project</h5>
                            <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        </div>

                    </div>
                </div>
            </div>

            <div class="modal fade" id="projectModal2" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                    <div class="modal-content">

                        <!-- Modal Body -->
                        <div class="modal-body">
                            <div id="projectCarousel2" class="carousel slide mb-4" data-bs-ride="carousel" data-bs-interval="2000">
                                <!-- Faster auto-slide -->
                                <div class="carousel-inner rounded">

                                    <div class="carousel-item active">
                                        <img src="https://images.unsplash.com/photo-1505693416388-ac5ce068fe85" class="d-block w-100 zoomable-img" alt="Project Image 1">
                                    </div>

                                    <div class="carousel-item">
                                        <img src="https://images.unsplash.com/photo-1581091870627-3c2f4f84e2d9" class="d-block w-100 zoomable-img" alt="Project Image 2">
                                    </div>

                                    <div class="carousel-item">
                                        <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c" class="d-block w-100 zoomable-img" alt="Project Image 3">
                                    </div>

                                </div>

                                <button class="carousel-control-prev" type="button" data-bs-target="#projectCarousel2" data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon"></span>
                                </button>

                                <button class="carousel-control-next" type="button" data-bs-target="#projectCarousel2" data-bs-slide="next">
                                    <span class="carousel-control-next-icon"></span>
                                </button>
                            </div>

                            <!-- Description -->
                            <h6>Project Description</h6>
                            <p>
                                Supply and installation of an FM-200 fire suppression system designed
                                to protect critical facilities from fire hazards while minimizing
                                damage to sensitive equipment.
                            </p>

                            <!-- Project Details -->
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item">
                                    <strong>Location:</strong> Court of Appeals, Mcasandig, Cagayan de Oro City
                                </li>
                                <li class="list-group-item">
                                    <strong>System Type:</strong> FM-200 Clean Agent
                                </li>
                                <li class="list-group-item">
                                    <strong>Scope:</strong> Design, supply, installation, testing & commissioning
                                </li>
                            </ul>

                        </div>

                        <!-- Modal Footer -->
                        <div class="d-flex align-items-center justify-content-between p-2">
                            <h5 class="modal-title mb-0">FM-200 Fire Suppression System Project</h5>
                            <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        </div>

                    </div>
                </div>
            </div>

            <div class="modal fade" id="projectModal3" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                    <div class="modal-content">

                        <!-- Modal Body -->
                        <div class="modal-body">
                            <div id="projectCarousel3" class="carousel slide mb-4" data-bs-ride="carousel" data-bs-interval="2000">
                                <!-- Faster auto-slide -->
                                <div class="carousel-inner rounded">

                                    <div class="carousel-item active">
                                        <img src="https://images.unsplash.com/photo-1505693416388-ac5ce068fe85" class="d-block w-100 zoomable-img" alt="Project Image 1">
                                    </div>

                                    <div class="carousel-item">
                                        <img src="https://images.unsplash.com/photo-1581091870627-3c2f4f84e2d9" class="d-block w-100 zoomable-img" alt="Project Image 2">
                                    </div>

                                    <div class="carousel-item">
                                        <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c" class="d-block w-100 zoomable-img" alt="Project Image 3">
                                    </div>

                                </div>

                                <button class="carousel-control-prev" type="button" data-bs-target="#projectCarousel3" data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon"></span>
                                </button>

                                <button class="carousel-control-next" type="button" data-bs-target="#projectCarousel3" data-bs-slide="next">
                                    <span class="carousel-control-next-icon"></span>
                                </button>
                            </div>

                            <!-- Description -->
                            <h6>Project Description</h6>
                            <p>
                                Supply and installation of an FM-200 fire suppression system designed
                                to protect critical facilities from fire hazards while minimizing
                                damage to sensitive equipment.
                            </p>

                            <!-- Project Details -->
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item">
                                    <strong>Location:</strong> Court of Appeals, Mcasandig, Cagayan de Oro City
                                </li>
                                <li class="list-group-item">
                                    <strong>System Type:</strong> FM-200 Clean Agent
                                </li>
                                <li class="list-group-item">
                                    <strong>Scope:</strong> Design, supply, installation, testing & commissioning
                                </li>
                            </ul>

                        </div>

                        <!-- Modal Footer -->
                        <div class="d-flex align-items-center justify-content-between p-2">
                            <h5 class="modal-title mb-0">FM-200 Fire Suppression System Project</h5>
                            <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        </div>

                    </div>
                </div>
            </div>

            <div class="modal fade" id="projectModal4" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                    <div class="modal-content">

                        <!-- Modal Body -->
                        <div class="modal-body">
                            <div id="projectCarousel4" class="carousel slide mb-4" data-bs-ride="carousel" data-bs-interval="2000">
                                <!-- Faster auto-slide -->
                                <div class="carousel-inner rounded">

                                    <div class="carousel-item active">
                                        <img src="https://images.unsplash.com/photo-1505693416388-ac5ce068fe85" class="d-block w-100 zoomable-img" alt="Project Image 1">
                                    </div>

                                    <div class="carousel-item">
                                        <img src="https://images.unsplash.com/photo-1581091870627-3c2f4f84e2d9" class="d-block w-100 zoomable-img" alt="Project Image 2">
                                    </div>

                                    <div class="carousel-item">
                                        <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c" class="d-block w-100 zoomable-img" alt="Project Image 3">
                                    </div>

                                </div>

                                <button class="carousel-control-prev" type="button" data-bs-target="#projectCarousel4" data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon"></span>
                                </button>

                                <button class="carousel-control-next" type="button" data-bs-target="#projectCarousel4" data-bs-slide="next">
                                    <span class="carousel-control-next-icon"></span>
                                </button>
                            </div>

                            <!-- Description -->
                            <h6>Project Description</h6>
                            <p>
                                Supply and installation of an FM-200 fire suppression system designed
                                to protect critical facilities from fire hazards while minimizing
                                damage to sensitive equipment.
                            </p>

                            <!-- Project Details -->
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item">
                                    <strong>Location:</strong> Court of Appeals, Mcasandig, Cagayan de Oro City
                                </li>
                                <li class="list-group-item">
                                    <strong>System Type:</strong> FM-200 Clean Agent
                                </li>
                                <li class="list-group-item">
                                    <strong>Scope:</strong> Design, supply, installation, testing & commissioning
                                </li>
                            </ul>

                        </div>

                        <!-- Modal Footer -->
                        <div class="d-flex align-items-center justify-content-between p-2">
                            <h5 class="modal-title mb-0">FM-200 Fire Suppression System Project</h5>
                            <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        </div>

                    </div>
                </div>
            </div>

            <div class="modal fade" id="projectModal5" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                    <div class="modal-content">

                        <!-- Modal Body -->
                        <div class="modal-body">
                            <div id="projectCarousel5" class="carousel slide mb-4" data-bs-ride="carousel" data-bs-interval="2000">
                                <!-- Faster auto-slide -->
                                <div class="carousel-inner rounded">

                                    <div class="carousel-item active">
                                        <img src="https://images.unsplash.com/photo-1505693416388-ac5ce068fe85" class="d-block w-100 zoomable-img" alt="Project Image 1">
                                    </div>

                                    <div class="carousel-item">
                                        <img src="https://images.unsplash.com/photo-1581091870627-3c2f4f84e2d9" class="d-block w-100 zoomable-img" alt="Project Image 2">
                                    </div>

                                    <div class="carousel-item">
                                        <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c" class="d-block w-100 zoomable-img" alt="Project Image 3">
                                    </div>

                                </div>

                                <button class="carousel-control-prev" type="button" data-bs-target="#projectCarousel5" data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon"></span>
                                </button>

                                <button class="carousel-control-next" type="button" data-bs-target="#projectCarousel5" data-bs-slide="next">
                                    <span class="carousel-control-next-icon"></span>
                                </button>
                            </div>

                            <!-- Description -->
                            <h6>Project Description</h6>
                            <p>
                                Supply and installation of an FM-200 fire suppression system designed
                                to protect critical facilities from fire hazards while minimizing
                                damage to sensitive equipment.
                            </p>

                            <!-- Project Details -->
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item">
                                    <strong>Location:</strong> Court of Appeals, Mcasandig, Cagayan de Oro City
                                </li>
                                <li class="list-group-item">
                                    <strong>System Type:</strong> FM-200 Clean Agent
                                </li>
                                <li class="list-group-item">
                                    <strong>Scope:</strong> Design, supply, installation, testing & commissioning
                                </li>
                            </ul>

                        </div>

                        <!-- Modal Footer -->
                        <div class="d-flex align-items-center justify-content-between p-2">
                            <h5 class="modal-title mb-0">FM-200 Fire Suppression System Project</h5>
                            <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        </div>

                    </div>
                </div>
            </div>

            <div class="modal fade" id="projectModal6" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                    <div class="modal-content">

                        <!-- Modal Body -->
                        <div class="modal-body">
                            <div id="projectCarousel6" class="carousel slide mb-4" data-bs-ride="carousel" data-bs-interval="2000">
                                <!-- Faster auto-slide -->
                                <div class="carousel-inner rounded">

                                    <div class="carousel-item active">
                                        <img src="{{asset('homepage/file/assets/img/project/fire-pro/fire-pro(4).png')}}" class="d-block w-100 zoomable-img" alt="Project Image 1">
                                    </div>

                                    <div class="carousel-item">
                                        <img src="{{asset('homepage/file/assets/img/project/fire-pro/fire-pro(5).png')}}" class="d-block w-100 zoomable-img" alt="Project Image 2">
                                    </div>

                                    <div class="carousel-item">
                                        <img src="{{asset('homepage/file/assets/img/project/fire-pro/fire-pro(6).png')}}" class="d-block w-100 zoomable-img" alt="Project Image 3">
                                    </div>

                                </div>

                                <button class="carousel-control-prev" type="button" data-bs-target="#projectCarousel6" data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon"></span>
                                </button>

                                <button class="carousel-control-next" type="button" data-bs-target="#projectCarousel6" data-bs-slide="next">
                                    <span class="carousel-control-next-icon"></span>
                                </button>
                            </div>

                            <!-- Description -->
                            <h6>Project Description</h6>
                            <p>
                                Supply and installation of an FM-200 fire suppression system designed
                                to protect critical facilities from fire hazards while minimizing
                                damage to sensitive equipment.
                            </p>

                            <!-- Project Details -->
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item">
                                    <strong>Location:</strong> Court of Appeals, Mcasandig, Cagayan de Oro City
                                </li>
                                <li class="list-group-item">
                                    <strong>System Type:</strong> FM-200 Clean Agent
                                </li>
                                <li class="list-group-item">
                                    <strong>Scope:</strong> Design, supply, installation, testing & commissioning
                                </li>
                            </ul>

                        </div>

                        <!-- Modal Footer -->
                        <div class="d-flex align-items-center justify-content-between p-2">
                            <h5 class="modal-title mb-0">FM-200 Fire Suppression System Project</h5>
                            <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        </div>

                    </div>
                </div>
            </div>

</section>


        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const viewMoreBtn = document.getElementById('viewMoreBtn');
                const viewLessBtn = document.getElementById('viewLessBtn');
                const projectsDropdown = document.getElementById('projectsDropdown');

                // View More button click event
                viewMoreBtn.addEventListener('click', function() {
                    // Show the dropdown
                    projectsDropdown.style.display = 'block';
                    // Add animation class
                    setTimeout(() => {
                        projectsDropdown.classList.add('dropdown-show');
                    }, 10);

                    // Optional: Change button text or hide it
                    viewMoreBtn.style.display = 'none';
                });

                // View Less button click event
                viewLessBtn.addEventListener('click', function() {
                    // Remove animation class
                    projectsDropdown.classList.remove('dropdown-show');

                    // Hide after animation completes
                    setTimeout(() => {
                        projectsDropdown.style.display = 'none';
                        viewMoreBtn.style.display = 'inline-block';
                    }, 500);
                });
            });
        </script>

    <!-- Contact Section -->
    <section class="page-section" id="contact">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold mb-3">Contact Us</h2>
                <p class="text-muted">Get in touch with our team for inquiries and consultations</p>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <form action="{{ route('contact.send') }}" method="POST">
                        @csrf

                        <div class="row mb-4">
                            <div class="col-md-6 mb-3">
                                <input type="text" name="name" class="form-control" placeholder="Your Name" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <input type="email" name="email" class="form-control" placeholder="Your Email" required>
                            </div>

                            <div class="col-12 mb-3">
                                <input type="text" name="subject" class="form-control" placeholder="Subject" required>
                            </div>

                            <div class="col-12 mb-3">
                                <textarea name="message" class="form-control" rows="5" placeholder="Your Message" required></textarea>
                            </div>
                        </div>

                        <div class="text-center">
                            <button type="submit" class="btn btn-primary btn-lg px-5">
                                Send Message
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </section>

@endsection
