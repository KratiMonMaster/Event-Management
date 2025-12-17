{{-- @extends('layouts.app')

@section('title', 'Home - Event Decor by [STH]')

@section('content')

<section class="hero-section vh-100 d-flex align-items-center text-center text-white">
    <div class="container">
        <h1 class="display-2 fw-bold">Design for Unforgettable Moments</h1>
        <p class="lead my-4">Bespoke event decoration for weddings, corporate galas, and private parties.</p>
        <a href="{{ route('portfolio') }}" class="btn btn-primary btn-lg mx-2">View Our Work</a>
        <a href="{{ route('contact') }}" class="btn btn-outline-light btn-lg mx-2">Get in Touch</a>
    </div>
</section>

<section class="social-proof-section bg-light-subtle py-5">
    <div class="container">
        <h6 class="text-center text-muted text-uppercase mb-4">As Seen In</h6>
        <div class="row justify-content-center align-items-center text-center">
            <div class="col-6 col-md-3 col-lg-2">
                <span class="fs-5 text-muted">VOGUE</span>
            </div>
            <div class="col-6 col-md-3 col-lg-2">
                <span class="fs-5 text-muted">THE KNOT</span>
            </div>
            <div class="col-6 col-md-3 col-lg-2">
                <span class="fs-5 text-muted">STYLE ME PRETTY</span>
            </div>
            <div class="col-6 col-md-3 col-lg-2">
                <span class="fs-5 text-muted">MARTHA STEWART</span>
            </div>
        </div>
    </div>
</section>

<section class="services-overview-section container py-5 my-5">
    <div class="row g-4">
        <div class="col-md-4">
            <a href="{{ route('services') }}#weddings" class="service-card text-decoration-none">
                <div class="card text-white border-0 shadow-sm">
                    <img src="public\images\IMG-20251122-WA0003.jpg" class="card-img" alt="Wedding decor">
                    <div class="card-img-overlay d-flex flex-column justify-content-end p-4">
                        <h3 class="card-title">Weddings</h3>
                        <p class="card-text">Learn More &rarr;</p>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="{{ route('services') }}#corporate" class="service-card text-decoration-none">
                <div class="card text-white border-0 shadow-sm">
                    <img src="public\images\IMG-20251122-WA0004.jpg" class="card-img" alt="Corporate event">
                    <div class="card-img-overlay d-flex flex-column justify-content-end p-4">
                        <h3 class="card-title">Corporate Events</h3>
                        <p class="card-text">Learn More &rarr;</Fp>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="{{ route('services') }}#parties" class="service-card text-decoration-none">
                <div class="card text-white border-0 shadow-sm">
                    <img src="https://images.unsplash.com/photo-1517457373958-b704d897f626?fit=crop&w=600&h=700&q=80" class="card-img" alt="Private party">
                    <div class="card-img-overlay d-flex flex-column justify-content-end p-4">
                        <h3 class="card-title">Private Parties</h3>
                        <p class="card-text">Learn More &rarr;</p>
                    </div>
                </div>
            </a>
        </div>
    </div>
</section>

<section class="portfolio-spotlight-section bg-light py-5 my-5">
    <div class="container">
        <h2 class="text-center mb-5">Our Recent Work</h2>
        <div class="row g-4">
            <div class="col-md-6">
                <img src="https://images.unsplash.com/photo-1519225421980-715cb0295b73?fit=crop&w=800&h=600&q=80" class="img-fluid rounded shadow" alt="Gallery preview 1">
            </div>
            <div class="col-md-6">
                <img src="https://images.unsplash.com/photo-1522019489670-94f7106e2363?fit=crop&w=800&h=600&q=80" class="img-fluid rounded shadow" alt="Gallery preview 2">
            </div>
            <div class="col-md-6">
                <img src="https://images.unsplash.com/photo-1558211634-9d8e3d8c364c?fit=crop&w=800&h=600&q=80" class="img-fluid rounded shadow" alt="Gallery preview 3">
            </div>
            <div class="col-md-6">
                <img src="https://images.unsplash.com/photo-1515934322840-b93d3fcf3aed?fit=crop&w=800&h=600&q=80" class="img-fluid rounded shadow" alt="Gallery preview 4">
            </div>
        </div>
        <div class="text-center mt-5">
            <a href="{{ route('portfolio') }}" class="btn btn-dark btn-lg">Explore The Full Gallery</a>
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

<section class="cta-section py-5 text-white text-center">
    <div class="container py-5">
        <h2 class="display-4 fw-bold">Ready to plan your perfect event?</h2>
        <p class="lead my-4">Let's start the conversation and bring your vision to life.</p>
        <a href="{{ route('contact') }}" class="btn btn-primary btn-lg">Book a Free Consultation</a>
    </div>
</section>

@endsection --}}
@extends('layouts.app')

@section('title', 'STH Shivem Tent House | Wedding & Event Decor Services')

@section('content')

{{-- HERO SECTION --}}
<section class="hero-section vh-100 d-flex align-items-center text-center text-white"
 style="background-image: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)),
         url('{{ request()->getSchemeAndHttpHost() }}/images/Z.jpg');
         background-size: cover; background-position: center center; background-attachment: scroll; min-height: 75vh;"
         >
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <h1 class="display-2 fw-bold mb-3 animate__animated animate__fadeInDown">Design for Unforgettable Moments</h1>
                <p class="lead fs-4 mb-5 opacity-75 animate__animated animate__fadeInUp animate__delay-1s" >Bespoke event decoration for weddings, corporate galas, and private parties.</p>
                <div class="d-flex gap-3 justify-content-center flex-wrap animate__animated animate__fadeInUp animate__delay-1s">
                    <a href="{{ route('portfolio') }}" class="btn btn-primary btn-lg px-5 rounded-pill shadow">View Our Work</a>
                    <a href="{{ route('contact') }}" class="btn btn-outline-light btn-lg px-5 rounded-pill">Get in Touch</a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- SOCIAL PROOF --}}

<section class="social-proof-section bg-light py-5 border-bottom">
    <div class="container text-center">
        <p class="text-muted small text-uppercase letter-spacing-2 mb-4">
            Our Experience in Numbers
        </p>

        <div class="row g-4">

            <div class="col-6 col-md-3">
                <h3 class="fw-bold text-primary">500+</h3>
                <p>Events Completed</p>
            </div>

            <div class="col-6 col-md-3">
                <h3 class="fw-bold text-primary">200+</h3>
                <p>Weddings Decorated</p>
            </div>

            <div class="col-6 col-md-3">
                <h3 class="fw-bold text-primary">100+</h3>
                <p>Catering Services Provided</p>
            </div>

            <div class="col-6 col-md-3">
                <h3 class="fw-bold text-primary">15+</h3>
                <p>Years of Experience</p>
            </div>

        </div>
    </div>
</section>


{{-- SERVICES --}}
<section class="services-overview-section container py-5 my-5">
    <div class="text-center mb-5">
        <span class="text-primary text-uppercase fw-bold tracking-wider" style="letter-spacing:2px;">
            Our Services
        </span>
        <h2 class="display-5 fw-bold mt-2">Creating Beautiful Event Experiences</h2>
    </div>
    
    <div class="row g-4">

        {{-- Wedding Decoration --}}
        <div class="col-md-4">
            <a href="{{ route('services') }}#weddings" class="service-card text-decoration-none">
                <div class="card text-white border-0 shadow-sm">
                    <img src="{{ asset('images/WT.jpeg') }}" 
                         class="card-img" 
                         alt="Wedding Decoration" 
                         onerror="this.src='https://images.unsplash.com/photo-1519225421980-715cb0295b73?w=600'">

                    <div class="card-img-overlay d-flex flex-column justify-content-end p-4">
                        <h3 class="card-title font-serif">Wedding Decoration</h3>
                        <p class="small opacity-75">Stage • Mandap • Floral • Lighting</p>
                    </div>
                </div>
            </a>
        </div>

        {{-- Corporate Event Setup --}}
        <div class="col-md-4">
            <a href="{{ route('services') }}#corporate" class="service-card text-decoration-none">
                <div class="card text-white border-0 shadow-sm">
                    <img src="{{ asset('images/C.jpeg') }}" 
                         class="card-img" 
                         alt="Corporate Events" 
                         onerror="this.src='https://images.unsplash.com/photo-1511578314322-379afb476865?w=600'">

                    <div class="card-img-overlay d-flex flex-column justify-content-end p-4">
                        <h3 class="card-title font-serif">Corporate Event Setup</h3>
                        <p class="small opacity-75">Stalls • Backdrops • Conferences • Launches</p>
                    </div>
                </div>
            </a>
        </div>

        {{-- Party & Function Decor --}}
        <div class="col-md-4">
            <a href="{{ route('services') }}#parties" class="service-card text-decoration-none">
                <div class="card text-white border-0 shadow-sm">
                    <img src="{{ asset('images/P.jpeg') }}"
                         class="card-img" 
                         alt="Party Decoration">

                    <div class="card-img-overlay d-flex flex-column justify-content-end p-4">
                        <h3 class="card-title font-serif">Party & Function Decor</h3>
                        <p class="small opacity-75">Birthdays • Anniversaries • Baby Showers</p>
                    </div>
                </div>
            </a>
        </div>

    </div>
    <div class="text-center pt-4">
    <a href="{{ route('services') }}" 
       class="btn btn-outline-dark rounded-pill px-5 py-2"
       style="font-size: 1rem;">
        View All Services
    </a>
</div>

    
</section>


{{-- PORTFOLIO GRID --}}
{{-- PORTFOLIO GRID --}}
<section class="portfolio-spotlight-section bg-light py-5 my-5">
    <div class="container">

        <div class="text-center mb-5">
            <span class="text-primary text-uppercase fw-bold tracking-wider" style="letter-spacing:2px;">
                Our Portfolio
            </span>

            <h2 class="display-5 fw-bold mt-2">
                Stunning Events We Have Created
            </h2>

            <p class="text-muted mt-3" style="max-width:700px; margin:auto;">
                From grand wedding setups to premium corporate events and vibrant party décor —
                here are highlights of the beautiful experiences crafted by Shivam Tent House.
            </p>
        </div>

        <div class="row g-4">

            <div class="col-md-6 col-lg-6">
                <img src="{{ asset('images/vsd.jpeg') }}"
                    class="portfolio-img shadow-sm"
                    alt="Wedding Stage Decor">
            </div>

            <div class="col-md-6 col-lg-6">
                <img src="{{ asset('images/portfolio2.jpg') }}"
                    class="portfolio-img shadow-sm"
                    alt="Corporate Event Setup">
            </div>

            <div class="col-md-6 col-lg-6">
                <img src="{{ asset('images/p3.jpeg') }}"
                    class="portfolio-img shadow-sm"
                    alt="Birthday Decoration">
            </div>

            <div class="col-md-6 col-lg-6">
                <img src="{{ asset('images/p4.jpeg') }}"
                    class="portfolio-img shadow-sm"
                    alt="Outdoor Tent Setup">
            </div>

        </div>

        <div class="text-center mt-4">
            <a href="{{ route('portfolio') }}"
               class="btn btn-outline-dark rounded-pill px-5 py-2"
               style="font-size: 1rem;">
                View Full Gallery
            </a>
        </div>

    </div>
</section>



{{-- TESTIMONIALS --}}
<section class="container py-5 my-5">
    <div class="row justify-content-center">
        <div class="col-md-8 mx-auto text-center">
            <i class="bi bi-quote display-1 text-primary opacity-25"></i>
            <h2 class="mb-5">What Our Clients Say</h2>
            
            <div id="testimonialCarousel" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <figure>
                            <blockquote class="blockquote">
                                 <p class="fs-4 fst-italic mb-4">
                                    “Our wedding decor was beyond anything we imagined. The mandap, floral work, and lighting felt straight out of a movie. STH made our day truly magical.”
                                </p>
                            </blockquote>
                            <figcaption class="blockquote-footer fs-6">
                                Priya & Kunal <cite>(Wedding Decoration)</cite>
                            </figcaption>
                        </figure>
                    </div>
                    <div class="carousel-item">
                        <figure>
                            <blockquote class="blockquote">
                                <p class="fs-4 fst-italic mb-4">
                                    “Highly professional team! They handled all the arrangements for our corporate meet flawlessly. The stage setup and branding looked premium.”
                                </p>
                            </blockquote>
                            <figcaption class="blockquote-footer fs-6">
                                TechRise Pvt. Ltd. <cite>(Corporate Event)</cite>
                            </figcaption>
                        </figure>
                    </div>
                    <div class="carousel-item">
                        <figure>
                            <blockquote class="blockquote">
                                <p class="fs-4 fst-italic mb-4">
                                    “I booked them for my daughter’s birthday and the theme decoration was perfect! All guests loved the setup — very creative and colourful.”
                                </p>
                            </blockquote>
                            <figcaption class="blockquote-footer fs-6">
                                Neha Sharma <cite>(Birthday Party)</cite>
                            </figcaption>
                        </figure>
                    </div>
                    <div class="carousel-item">
                        <figure>
                            <blockquote class="blockquote">
                                <p class="fs-4 fst-italic mb-4">
                                    “STH Tent House set up everything for our engagement beautifully — stage, entrance, lights. They were punctual and very polite.”
                                </p>
                            </blockquote>
                            <figcaption class="blockquote-footer fs-6">
                                Aditi & Raj <cite>(Engagement Event)</cite>
                            </figcaption>
                        </figure>
                    </div>
                </div>
                <div class="mt-4">
                    <button class="btn btn-light rounded-circle mx-1" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="prev"><i class="bi bi-arrow-left"></i></button>
                    <button class="btn btn-light rounded-circle mx-1" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="next"><i class="bi bi-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>
</section>



{{-- CTA SECTION --}}
<section class="cta-section py-5 text-white text-center">
    <div class="container py-5">
        <h2 class="display-4 fw-bold mb-4">Ready to plan your perfect event?</h2>
        <p class="lead mb-5 opacity-90">Let's start the conversation and bring your vision to life.</p>
        <a href="{{ route('contact') }}" class="btn btn-primary btn-lg rounded-pill px-5 shadow-lg">Book a Free Consultation</a>
    </div>
</section>

@endsection