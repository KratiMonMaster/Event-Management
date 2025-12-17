@extends('layouts.app')

@section('title', 'Our Services - Shivam Tent House')

@section('content')

<style>
    .page-header {
background-image: linear-gradient(rgba(0, 0, 0, 0.55), rgba(0, 0, 0, 0.55)),
url('https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?auto=format&fit=crop&w=2000&q=80');


background-size: cover;
background-position: center;
background-repeat: no-repeat;
        background-attachment: fixed; 
        padding: 180px 0 100px; 
        margin-top: -100px; 
        position: relative;
        z-index: 1;
        color: white;
        text-align: center;
    }
    .service-section-wrapper {
        background: linear-gradient(to bottom, #ffffff, #f9f7f4);
        padding-top: 0px;
        position: relative;
        z-index: 2;
    }
    .service-modern {
        padding: 3rem 2rem;
        border-radius: 18px;
        background: #fff;
        box-shadow: 0 10px 40px rgba(0,0,0,0.08);
        margin-bottom: 4rem;
        transition: transform 0.3s ease;
    }
    
    .service-modern:hover {
        transform: translateY(-5px);
    }
    .service-modern img {
        border-radius: 14px;
        width: 100%;
        height: 330px;
        object-fit: cover;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    .service-modern h2 {
        font-family: "Playfair Display", serif;
        font-size: 2rem;
        color: #222;
        font-weight: 700;
    }

    .service-modern p.lead {
        color: #555;
        margin-top: .8rem;
        font-size: 1.15rem;
    }
    .service-modern ul li {
        margin-bottom: .8rem;
        font-size: 1.05rem;
        color: #444;
    }

    .service-modern ul li i {
        color: #b99a6c; 
    }
    @media (max-width: 768px) {
        .page-header {
            padding: 140px 0 80px;
        }
        .service-modern {
            padding: 1.5rem;
        }
        .service-modern img {
            height: 240px;
            margin-bottom: 20px;
        }
        .ps-md-5, .pe-md-5 {
            padding-left: 0 !important;
            padding-right: 0 !important;
        }
    }
</style>

{{-- TOP SECTION (PAGE HEADER) --}}
<section class="page-header">
    <div class="container animate__animated animate__fadeInDown">
        <span class="text-uppercase fw-bold " style="letter-spacing:3px; color:#b99a6c">
                What We Offer
            </span>

            <h2 class="display-5 fw-bold mt-3 text-white">
                Complete Event Solutions
            </h2>

            <p class="text-light mt-3 fs-5" style="max-width:750px; margin:auto; opacity: 0.9;">
                From grand wedding decoration to professional corporate setups, tent services, catering 
                and full event management — we provide everything needed to make your celebration memorable.
            </p>
    </div>
</section>

{{-- SERVICES WRAPPER --}}
<section class="service-section-wrapper py-5">
    <div class="container">
        {{-- 1. Wedding Decoration --}}
        <div id="weddings" class="row service-modern align-items-center">
            <div class="col-md-6">
                {{-- Added onerror fallback to Unsplash --}}
                <img src="{{ asset('images/Wedding.jpeg') }}" onerror="this.src='https://images.unsplash.com/photo-1519225421980-715cb0295b73?fit=crop&w=800&q=80'" alt="Wedding Decoration">
            </div>
            <div class="col-md-6 ps-md-5">
                <h2>Wedding Decoration</h2>
                <p class="lead">Royal themes, beautiful floral work, and premium stage designs for every ceremony.</p>
                <ul class="list-unstyled mt-4">
                    <li><i class="bi bi-check-circle-fill me-2"></i>Wedding Stage & Mandap Setup</li>
                    <li><i class="bi bi-check-circle-fill me-2"></i>Haldi / Mehendi Theme Decoration</li>
                    <li><i class="bi bi-check-circle-fill me-2"></i>Floral, Lighting & Draping</li>
                    <li><i class="bi bi-check-circle-fill me-2"></i>Entrance Gate & Pathway Decor</li>
                </ul>
            </div>
        </div>

        {{-- 2. Corporate Event Setup --}}
        <div id="corporate" class="row service-modern align-items-center flex-md-row-reverse">
            <div class="col-md-6">
                <img src="{{ asset('images/Cor.jpeg') }}" onerror="this.src='https://images.unsplash.com/photo-1511578314322-379afb476865?fit=crop&w=800&q=80'" alt="Corporate Event">
            </div>
            <div class="col-md-6 pe-md-5">
                <h2>Corporate Event Setup</h2>
                <p class="lead">Professional and elegant setups for brand events, conferences & business shows.</p>
                <ul class="list-unstyled mt-4">
                    <li><i class="bi bi-check-circle-fill me-2"></i>LED Stage, Backdrops & Branding</li>
                    <li><i class="bi bi-check-circle-fill me-2"></i>Conference & Seminar Setup</li>
                    <li><i class="bi bi-check-circle-fill me-2"></i>Exhibition / Stall Decoration</li>
                    <li><i class="bi bi-check-circle-fill me-2"></i>Sound, Lighting & AV Support</li>
                </ul>
            </div>
        </div>

        {{-- 3. Party Decor --}}
        <div id="parties" class="row service-modern align-items-center">
            <div class="col-md-6">
                <img src="{{ asset('images/B.jpeg') }}" onerror="this.src='https://images.unsplash.com/photo-1530103862676-de3c9da59af7?fit=crop&w=800&q=80'" alt="Party Decor">
            </div>
            <div class="col-md-6 ps-md-5">
                <h2>Party & Function Decor</h2>
                <p class="lead">Creative decoration for birthdays, anniversaries, and special occasions.</p>
                <ul class="list-unstyled mt-4">
                    <li><i class="bi bi-check-circle-fill me-2"></i>Birthday Theme Setups</li>
                    <li><i class="bi bi-check-circle-fill me-2"></i>Baby Shower & Naming Ceremony Decor</li>
                    <li><i class="bi bi-check-circle-fill me-2"></i>Custom Backdrops & Balloon Design</li>
                </ul>
            </div>
        </div>

        {{-- 4. Catering --}}
        <div class="row service-modern align-items-center flex-md-row-reverse">
            <div class="col-md-6">
                <img src="{{ asset('images/cat.jpeg') }}" onerror="this.src='https://images.unsplash.com/photo-1555244162-803834f70033?fit=crop&w=800&q=80'" alt="Catering">
            </div>
            <div class="col-md-6 pe-md-5">
                <h2>Catering Services</h2>
                <p class="lead">Premium veg & non-veg catering with hygienic preparation and stylish buffet setups.</p>
                <ul class="list-unstyled mt-4">
                    <li><i class="bi bi-check-circle-fill me-2"></i>Veg / Non-Veg Catering</li>
                    <li><i class="bi bi-check-circle-fill me-2"></i>Live Food Counters</li>
                    <li><i class="bi bi-check-circle-fill me-2"></i>Buffet Setup & Food Presentation</li>
                    <li><i class="bi bi-check-circle-fill me-2"></i>Professional Serving Staff</li>
                </ul>
            </div>
        </div>

        {{-- 5. Tent House --}}
        <div class="row service-modern align-items-center">
            <div class="col-md-6">
                <img src="{{ asset('images/tent.jpeg') }}" onerror="this.src='https://images.unsplash.com/photo-1563297129-e0db2c9a296b?fit=crop&w=800&q=80'" alt="Tent House">
            </div>
            <div class="col-md-6 ps-md-5">
                <h2>Tent & Marquee Setup</h2>
                <p class="lead">Durable & elegant tent setups for weddings, parties, and outdoor events.</p>
                <ul class="list-unstyled mt-4">
                    <li><i class="bi bi-check-circle-fill me-2"></i>Waterproof Shamiyana & Marquee Tents</li>
                    <li><i class="bi bi-check-circle-fill me-2"></i>Outdoor / Garden Tents</li>
                    <li><i class="bi bi-check-circle-fill me-2"></i>Seating, Drapes & Flooring</li>
                </ul>
            </div>
        </div>

        {{-- View More Button --}}
        <div class="text-center mt-4 pb-4">
            <button id="showMoreBtn" class="btn btn-outline-dark btn-lg rounded-pill px-5 shadow-sm">
                View More Services <i class="bi bi-chevron-down ms-2"></i>
            </button>
        </div>

        {{-- HIDDEN EXTRA SERVICES --}}
        <div id="extraServices" style="display: none; margin-top:40px;">
            
            {{-- Flower Decor --}}
            <div class="row service-modern align-items-center flex-md-row-reverse">
                <div class="col-md-6">
                    <img src="{{ asset('images/flower.jpeg') }}" onerror="this.src='https://images.unsplash.com/photo-1507206130118-b5907f817163?fit=crop&w=800&q=80'">
                </div>
                <div class="col-md-6 pe-md-5">
                    <h2>Flower Decoration</h2>
                    <p class="lead">Fresh, premium floral arrangements for weddings, parties and corporate functions.</p>
                    <ul class="list-unstyled mt-4">
                        <li><i class="bi bi-check-circle-fill me-2"></i>Stage & Mandap Floral Work</li>
                        <li><i class="bi bi-check-circle-fill me-2"></i>Entrance & Walkway Flowers</li>
                        <li><i class="bi bi-check-circle-fill me-2"></i>Table Centerpieces</li>
                        <li><i class="bi bi-check-circle-fill me-2"></i>Hanging Floral Décor</li>
                    </ul>
                </div>
            </div>

            {{-- Haldi & Mehendi --}}
            <div class="row service-modern align-items-center">
                <div class="col-md-6">
                    <img src="{{ asset('images/haldi.jpeg') }}" onerror="this.src='https://images.unsplash.com/photo-1601120682662-38c202517812?fit=crop&w=800&q=80'">
                </div>
                <div class="col-md-6 ps-md-5">
                    <h2>Haldi & Mehendi Decoration</h2>
                    <p class="lead">Vibrant, colourful and traditional themes for pre-wedding ceremonies.</p>
                    <ul class="list-unstyled mt-4">
                        <li><i class="bi bi-check-circle-fill me-2"></i>Floral Haldi Backdrop</li>
                        <li><i class="bi bi-check-circle-fill me-2"></i>Mehendi Seating Setup</li>
                        <li><i class="bi bi-check-circle-fill me-2"></i>Marigold & Umbrella Decor</li>
                        <li><i class="bi bi-check-circle-fill me-2"></i>Theme Props & Cushions</li>
                    </ul>
                </div>
            </div>

            {{-- Lighting --}}
            <div class="row service-modern align-items-center flex-md-row-reverse">
                <div class="col-md-6">
                    <img src="{{ asset('images/light.jpeg') }}" onerror="this.src='https://images.unsplash.com/photo-1492684223066-81342ee5ff30?fit=crop&w=800&q=80'">
                </div>
                <div class="col-md-6 pe-md-5">
                    <h2>Lighting & Sound</h2>
                    <p class="lead">Professional lighting and sound solutions for weddings, concerts & corporate events.</p>
                    <ul class="list-unstyled mt-4">
                        <li><i class="bi bi-check-circle-fill me-2"></i>Stage Lighting & Spotlights</li>
                        <li><i class="bi bi-check-circle-fill me-2"></i>Fairy Lights & Decoration Lighting</li>
                        <li><i class="bi bi-check-circle-fill me-2"></i>DJ Console & Sound System</li>
                        <li><i class="bi bi-check-circle-fill me-2"></i>LED Walls & Moving Heads</li>
                    </ul>
                </div>
            </div>

            {{-- Furniture --}}
            <div class="row service-modern align-items-center">
                <div class="col-md-6">
                    <img src="{{ asset('images/furniture.jpeg') }}" onerror="this.src='https://images.unsplash.com/photo-1544254848-18e385196f7e?fit=crop&w=800&q=80'">
                </div>
                <div class="col-md-6 ps-md-5">
                    <h2>Furniture & Props Setup</h2>
                    <p class="lead">Premium furniture and decorative props to match your event theme.</p>
                    <ul class="list-unstyled mt-4">
                        <li><i class="bi bi-check-circle-fill me-2"></i>Dining Tables & Banquet Chairs</li>
                        <li><i class="bi bi-check-circle-fill me-2"></i>Sofa Sets & Lounges</li>
                        <li><i class="bi bi-check-circle-fill me-2"></i>Wedding Thrones</li>
                        <li><i class="bi bi-check-circle-fill me-2"></i>Theme-Based Props & Stands</li>
                    </ul>
                </div>
            </div>

            {{-- Event Planning --}}
            <div class="row service-modern align-items-center flex-md-row-reverse">
                <div class="col-md-6">
                    <img src="{{ asset('images/event.jpeg') }}" onerror="this.src='https://images.unsplash.com/photo-1511578314322-379afb476865?fit=crop&w=800&q=80'">
                </div>
                <div class="col-md-6 pe-md-5">
                    <h2>Event Planning & Management</h2>
                    <p class="lead">Complete event coordination from start to finish for a smooth & stress-free experience.</p>
                    <ul class="list-unstyled mt-4">
                        <li><i class="bi bi-check-circle-fill me-2"></i>Vendor & Staff Management</li>
                        <li><i class="bi bi-check-circle-fill me-2"></i>Guest Coordination</li>
                        <li><i class="bi bi-check-circle-fill me-2"></i>Timeline Planning</li>
                        <li><i class="bi bi-check-circle-fill me-2"></i>On-Site Supervision</li>
                    </ul>
                </div>
            </div>

        </div> 
    </div>
</section>
@endsection