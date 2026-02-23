@extends('posts.nav-index')

@section('content')
<style>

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
<style>
/* Masthead position */
#masthead {
    position: relative;
    min-height: 100vh;
}

/* Card container position - absolute within masthead */
.cards-wrapper {
    position: absolute;
    bottom: 40px;
    right: 40px;
    display: flex;
    gap: 16px;
    z-index: 10;
}

/* Card */
.destination-card {
    width: 140px;
    height: 190px;
    border-radius: 16px;
    overflow: hidden;
    cursor: pointer;
    position: relative;
    transition: transform .4s ease, opacity .4s ease;
    box-shadow: 0 10px 30px rgba(0,0,0,.35);
}

/* Image */
.destination-card img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

/* Text overlay */
.destination-card .card-title {
    position: absolute;
    bottom: 12px;
    left: 12px;
    right: 12px;
    color: #fff;
    font-weight: 700;
    font-size: 14px;
    line-height: 1.2;
    text-shadow: 0 2px 4px rgba(0,0,0,0.5);
}

/* Active/front card */
.destination-card.active {
    transform: translateY(-18px) scale(1.05);
    z-index: 3;
}

/* Back cards */
.destination-card:not(.active) {
    opacity: 0.85;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .cards-wrapper {
        bottom: 20px;
        right: 20px;
        gap: 12px;
    }

    .destination-card {
        width: 120px;
        height: 160px;
    }

    .destination-card .card-title {
        font-size: 13px;
        bottom: 8px;
        left: 8px;
        right: 8px;
    }
}

@media (max-width: 576px) {
    .cards-wrapper {
        bottom: 15px;
        right: 15px;
        gap: 8px;
    }

    .destination-card {
        width: 100px;
        height: 140px;
    }

    .destination-card .card-title {
        font-size: 12px;
    }
}
</style>

<masthead
    id="masthead"
    class="min-vh-100 d-flex align-items-center text-dark position-relative"
    style="
        background-image: url('{{ asset('homepage/file/assets/img/background.jpg') }}');
        background-size: cover;
        background-position: center;
    "
>

        <!-- Cards positioned absolutely within masthead -->
        <div class="cards-wrapper">
            <div class="destination-card active"
                data-title="Chocolate Hills"
                data-desc="The Chocolate Hills are iconic karst hills found in Bohol, Philippines."
                data-bg="{{ asset('homepage/file/assets/img/background.jpg') }}">
                <img src="{{ asset('homepage/file/assets/img/background.jpg') }}" alt="Chocolate Hills">
                <div class="card-title">Chocolate<br>Hills</div>
            </div>

            <div class="destination-card"
                data-title="El Nido Island"
                data-desc="El Nido is famous for limestone cliffs, lagoons, and clear waters."
                data-bg="{{ asset('homepage/file/assets/img/project-bg.jpg') }}">
                <img src="{{ asset('homepage/file/assets/img/project-bg.jpg') }}" alt="El Nido Island">
                <div class="card-title">El Nido<br>Island</div>
            </div>


            <div class="destination-card"
                data-title="Mayon Volcano"
                data-desc="Mayon Volcano is known for its perfect cone shape."
                data-bg="{{ asset('homepage/file/assets/img/tempbg.jpg') }}">
                <img src="{{ asset('homepage/file/assets/img/tempbg.jpg') }}" alt="Mayon Volcano">
                <div class="card-title">Mayon<br>Volcano</div>
            </div>

            <div class="destination-card"
                data-title="Mayon Volcano"
                data-desc="Mayon Volcano is known for its perfect cone shape."
                data-bg="{{ asset('homepage/file/assets/img/tempbg.jpg') }}">
                <img src="{{ asset('homepage/file/assets/img/tempbg.jpg') }}" alt="Mayon Volcano">
                <div class="card-title">Mayon<br>Volcano</div>
            </div>

            <div class="destination-card"
                data-title="Mayon Volcano"
                data-desc="Mayon Volcano is known for its perfect cone shape."
                data-bg="{{ asset('homepage/file/assets/img/tempbg.jpg') }}">
                <img src="{{ asset('homepage/file/assets/img/tempbg.jpg') }}" alt="Mayon Volcano">
                <div class="card-title">Mayon<br>Volcano</div>
            </div>
        </div>

    <div class="container position-relative">
        <div class="row align-items-center">
            <!-- LEFT CONTENT -->
            <div class="col-lg-8 col-md-10">
                <h1 id="placeTitle" class="display-4 fw-bold mb-3">
                    Chocolate Hills
                </h1>
                <p id="placeDesc" class="lead mb-4">
                    The Chocolate Hills are iconic karst hills found in Bohol, Philippines.
                </p>
            </div>
        </div>
    </div>
</masthead>

<section class="py-5 bg-white" style="height: 100vh" >
    <div class="container text-center" style="margin-top: 30px; ">
        <h2 class="fw-bold mb-4">
            Design Fast With 500+ Templates
        </h2>

        <!-- CAROUSEL -->
        <div class="continuous-carousel">
            <div class="carousel-track" id="carouselTrack">
                <div class="carousel-card">
                    <img src="https://images.unsplash.com/photo-1505693416388-ac5ce068fe85">
                    <span class="badge-label">Dining Room</span>
                </div>

                <div class="carousel-card">
                    <img src="https://images.unsplash.com/photo-1584622650111-993a426fbf0a">
                    <span class="badge-label">Bathroom</span>
                </div>

                <div class="carousel-card">
                    <img src="https://images.unsplash.com/photo-1505691938895-1758d7feb511">
                    <span class="badge-label">Bedroom</span>
                </div>

                <div class="carousel-card">
                    <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c">
                    <span class="badge-label">Living Room</span>
                </div>

                <!-- DUPLICATES -->
                <div class="carousel-card">
                    <img src="https://images.unsplash.com/photo-1505693416388-ac5ce068fe85">
                    <span class="badge-label">Dining Room</span>
                </div>

                <div class="carousel-card">
                    <img src="https://images.unsplash.com/photo-1584622650111-993a426fbf0a">
                    <span class="badge-label">Bathroom</span>
                </div>

            </div>

        </div>

    </div>
</section>

<script>
    const wrapper = document.querySelector('.cards-wrapper');
    const masthead = document.getElementById('masthead');
    const title = document.getElementById('placeTitle');
    const desc = document.getElementById('placeDesc');

    function activateCard(card) {
        const cards = document.querySelectorAll('.destination-card');

        cards.forEach(c => c.classList.remove('active'));
        card.classList.add('active');

        // Update hero content
        masthead.style.backgroundImage = `url('${card.dataset.bg}')`;
        title.textContent = card.dataset.title;
        desc.textContent = card.dataset.desc;

        // Move clicked card to back of the line
        wrapper.appendChild(card);
    }

    document.querySelectorAll('.destination-card').forEach(card => {
        card.addEventListener('click', () => activateCard(card));
    });
</script>

@endsection
