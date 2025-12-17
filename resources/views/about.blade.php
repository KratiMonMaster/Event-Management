{{-- @extends('layouts.app')

@section('title', 'About Us')

@section('content')

<section class="page-header text-white text-center">
    <div class="container">
        <h1 class="display-3 fw-bold">About Us</h1>
        <p class="lead">We are a passionate team of designers dedicated to creating timeless, beautiful events.</p>
    </div>
</section>

<section class="container py-5 my-5">
    <div class="row align-items-center">
        <div class="col-lg-7">
            <h2 class="fw-bold">Our Philosophy</h2>
            <p class="lead">We believe that every event is a unique story waiting to be told. Our design philosophy is centered around you—your style, your personality, your vision. We don't just decorate a space; we create an atmosphere, an experience that feels personal, authentic, and unforgettable.</p>
            <p>Founded by [Your Name] in [Year], our studio has grown into a premier design house known for our attention to detail, creative flair, and commitment to our clients. We take on a limited number of events per year to ensure each one receives the focus it deserves.</p>
        </div>
        <div class="col-lg-5 mt-4 mt-lg-0">
            <img src="https://images.unsplash.com/photo-1542372147-9d1152d11624?fit=crop&w=600&h=700&q=80" class="img-fluid rounded shadow-lg" alt="Event designer at work">
        </div>
    </div>
</section>

<section class="bg-light py-5 my-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-4 text-center">
                <img src="https://images.unsplash.com/photo-1580489944761-15a19d654956?fit=crop&w=600&h=600&q=80" class="img-fluid rounded-circle shadow" alt="Founder Portrait" style="width: 250px; height: 250px; object-fit: cover;">
            </div>
            <div class="col-md-8 mt-4 mt-md-0">
                <h2 class="fw-bold">Meet [Your Name]</h2>
                <h5 class="text-primary">Founder & Lead Designer</h5>
                <p>With over a decade of experience in floral and event design, [Your Name] started this company with a simple goal: to create beauty and joy. Her work is known for its romantic, organic, and sophisticated style. She loves getting to know her clients and translating their personalities into a one-of-a-kind event.</p>
            </div>
        </div>
    </div>
</section>

<section class="container py-5 my-5">
    <div class="row">
        <div class="col-md-8 mx-auto text-center">
            <h2 class="mb-5">What Our Clients Say</h2>
            
            <div id="testimonialCarousel" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <p class="fs-4 fst-italic">"They transformed our venue into a dream. It was more beautiful than we ever could have imagined. Truly magical."</p>
                        <h5 class="mt-4 fw-bold">- Sarah & Tom</h5>
                    </div>
                    <div class="carousel-item">
                        <p class="fs-4 fst-italic">"The professionalism and creativity for our annual gala were outstanding. They captured our brand perfectly."</p>
                        <h5 class="mt-4 fw-bold">- Innovate Corp.</h5>
                    </div>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
        </div>
    </div>
</section>

@endsection --}}
@extends('layouts.app')

@section('title', 'About Us - Shivam Tent House')

@section('content')

<style>
    .page-header {
        background-image: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)),
        url('https://images.unsplash.com/photo-1511578314322-379afb476865?auto=format&fit=crop&w=2000&q=80');
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
        padding: 180px 0 100px;
        margin-top: -100px;
        color: white;
        text-align: center;
    }

    .about-card {
        background: #fff;
        border-radius: 18px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.08);
        padding: 3rem;
    }

    .about-card img {
        border-radius: 16px;
        height: 420px;
        object-fit: cover;
        width: 100%;
    }

    .highlight-box {
        background: #f9f7f4;
        border-radius: 16px;
        padding: 2rem;
        height: 100%;
    }

    @media(max-width:768px){
        .about-card {
            padding: 1.5rem;
        }
        .about-card img {
            height: 260px;
            margin-bottom: 20px;
        }
    }
</style>

{{-- PAGE HEADER --}}
<section class="page-header">
    <div class="container animate__animated animate__fadeInDown">
        <span class="text-uppercase fw-bold" style="letter-spacing:3px; color:#b99a6c">
            Who We Are
        </span>
        <h1 class="display-5 fw-bold mt-3">About Shivam Tent House</h1>
        <p class="fs-5 mt-3 text-light" style="max-width:750px; margin:auto; opacity:0.9;">
            Creating memorable events with perfect planning, elegant decoration, and reliable execution.
        </p>
    </div>
</section>

{{-- ABOUT CONTENT --}}
<section class="container py-5 my-5">
    <div class="row align-items-center g-5 about-wrapper">

        <!-- IMAGE -->
        <div class="col-lg-6">
            <div class="about-image position-relative">
                <img src="https://images.unsplash.com/photo-1511795409834-ef04bbd61622?fit=crop&w=900&q=80"
                     class="img-fluid rounded-4 shadow"
                     alt="Event Decoration">
{{-- 
                <div class="experience-badge">
                    <span>10+</span>
                    <small>Years Experience</small>
                </div> --}}
            </div>
        </div>

        <!-- CONTENT -->
        <div class="col-lg-6 ps-lg-5">
            <span class="text-uppercase text-theme fw-semibold mb-2 d-block">
                About Us
            </span>

            <h2 class="fw-bold mb-3 display-6">
                Crafting Memorable Events with Elegance
            </h2>

            <p class="lead text-muted">
                Shivam Tent House is a trusted name in event management, decoration, and tent services.
                We specialize in creating unforgettable weddings, corporate events, and grand celebrations.
            </p>

            <p class="text-muted">
                From traditional weddings to modern corporate setups, we offer complete end-to-end solutions
                including decoration, catering, lighting, sound, furniture, and seamless event coordination.
                Our promise is simple — quality service, timely execution, and complete client satisfaction.
            </p>

            <!-- FEATURES -->
            <div class="row mt-4">
                <div class="col-sm-6 mb-3">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-check-circle-fill text-theme fs-5 me-2"></i>
                        <span>Wedding & Reception Setup</span>
                    </div>
                </div>

                <div class="col-sm-6 mb-3">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-check-circle-fill text-theme fs-5 me-2"></i>
                        <span>Corporate & Social Events</span>
                    </div>
                </div>

                <div class="col-sm-6 mb-3">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-check-circle-fill text-theme fs-5 me-2"></i>
                        <span>Luxury Tent & Décor</span>
                    </div>
                </div>

                <div class="col-sm-6 mb-3">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-check-circle-fill text-theme fs-5 me-2"></i>
                        <span>Complete Event Management</span>
                    </div>
                </div>
            </div>

            <!-- CTA -->
            {{-- <a href="/contact" class="btn btn-theme mt-4 px-4 py-2">
                Plan Your Event
            </a> --}}
        </div>

    </div>
</section>


{{-- PHILOSOPHY / MISSION --}}
<section class="bg-light py-5 my-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-6">
                <div class="highlight-box">
                    <h3 class="fw-bold mb-3">Our Mission</h3>
                    <p>
                        To deliver high-quality event services with creativity, professionalism, and reliability.
                        We aim to make every event stress-free and memorable for our clients.
                    </p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="highlight-box">
                    <h3 class="fw-bold mb-3">Why Choose Us</h3>
                    <ul class="list-unstyled mt-3">
                        <li class="mb-2">✔ Complete Event Management Under One Roof</li>
                        <li class="mb-2">✔ Experienced & Professional Team</li>
                        <li class="mb-2">✔ Premium Decoration & Quality Materials</li>
                        <li class="mb-2">✔ On-Time Setup & Smooth Execution</li>
                        <li class="mb-2">✔ Transparent Pricing & Customer Support</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- EXPERIENCE COUNTER --}}
<section class="container py-5 my-5">
    <div class="row text-center">
        <div class="col-md-3 mb-4">
            <h2 class="fw-bold text-primary">500+</h2>
            <p class="text-muted">Successful Events</p>
        </div>
        <div class="col-md-3 mb-4">
            <h2 class="fw-bold text-primary">10+ Years</h2>
            <p class="text-muted">Industry Experience</p>
        </div>
        <div class="col-md-3 mb-4">
            <h2 class="fw-bold text-primary">100%</h2>
            <p class="text-muted">Client Satisfaction</p>
        </div>
        <div class="col-md-3 mb-4">
            <h2 class="fw-bold text-primary">24/7</h2>
            <p class="text-muted">Event Support</p>
        </div>
    </div>
</section>

{{-- CTA --}}
<section class="text-center py-5 mb-5">
    <h2 class="fw-bold mb-3">Let’s Plan Your Event</h2>
    <p class="mb-4 text-muted">
        Contact us today and let Shivam Tent House turn your celebration into a grand success.
    </p>
    <a href="{{ url('/contact') }}" class="btn btn-dark btn-lg rounded-pill px-5">
        Get In Touch
    </a>
</section>

@endsection
