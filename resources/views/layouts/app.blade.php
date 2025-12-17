<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    {{-- Dynamic Title --}}
    <title>@yield('title', 'Shivam Tent House - Luxury Events')</title>

    {{-- Preconnect to Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    
    {{-- Fonts: Montserrat (Body) & Playfair Display (Headings/Logo) --}}
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;700&family=Playfair+Display:wght@400;700&display=swap" rel="stylesheet">

    {{-- Compile Assets --}}
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body>

    {{-- Navigation Bar --}}
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top navbar-transparent">
        <div class="container">
            <a class="navbar-brand py-0" href="/">
                
                {{-- NEW LOGO START --}}
                <svg width="285" height="55" viewBox="0 0 280 55" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Shivam Tent House Logo">
                    <title>Shivam Tent House</title>
                    <style>
                        .logo-gold { fill: #b99a6c; }
                        .logo-white { fill: #ffffff; }
                        .font-serif { font-family: 'Playfair Display', serif; font-weight: 700; }
                        .font-sans { font-family: 'Montserrat', sans-serif; font-weight: 500; }
                    </style>

                    <!-- Icon: STH Badge -->
                    <g transform="translate(28, 28)">
                        <!-- Outer Ring -->
                        <circle r="24" fill="none" stroke="#b99a6c" stroke-width="1.5" />
                        <!-- Inner Ring -->
                        <circle r="20" fill="none" stroke="#b99a6c" stroke-width="0.8" />
                        <!-- STH Monogram -->
                        <text x="0" y="8" text-anchor="middle" class="font-serif logo-gold" font-size="16">STH</text>
                    </g>

                    <!-- Text: Brand Name -->
                    <g transform="translate(65, 0)">
                        <!-- Main Title -->
                        <text x="0" y="28" class="font-serif logo-white" font-size="20" letter-spacing="0.5">SHIVAM TENT HOUSE</text>
                        <!-- Subtitle -->
                        <text x="0" y="44" class="font-sans logo-gold" font-size="9" letter-spacing="2">EVENTS & CATERERS</text>
                    </g>
                </svg>
                {{-- NEW LOGO END --}}

            </a>
            
            <button class="navbar-toggler shadow-none border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav align-items-center">
                    <li class="nav-item">
                        <a class="nav-link px-3 active" href="/">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3" href="/portfolio">Portfolio</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3" href="/services">Services</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3" href="/about">About</a>
                    </li>
                    <li class="nav-item ms-lg-3 mt-3 mt-lg-0">
                        <a class="nav-link btn btn-primary text-white btn-sm px-4 rounded-pill shadow-sm" href="/contact">Contact Us</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    {{-- Footer Section --}}
    <footer class="footer-section bg-dark text-white-50 py-4 mt-auto">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4">
                    <h5 class="text-white mb-3 font-serif">About</h5>
                    <p class="small">
                        Shivem Tent House specialises in premium event decoration, wedding setups, catering services 
                        and tent arrangements. With years of experience and a passion for creativity, we transform every 
                        occasion into a beautifully memorable experience — crafted with elegance, precision and care.
                    </p>

                </div>
                <div class="col-lg-2 offset-lg-1 col-6">
                    <h5 class="text-white mb-3 font-serif">Explore</h5>
                    <ul class="list-unstyled small">
                        <li class="mb-2"><a href="/" class="text-white-50 text-decoration-none hover-gold">Home</a></li>
                        <li class="mb-2"><a href="/portfolio" class="text-white-50 text-decoration-none hover-gold">Portfolio</a></li>
                        <li class="mb-2"><a href="/services" class="text-white-50 text-decoration-none hover-gold">Services</a></li>
                        <li class="mb-2"><a href="/contact" class="text-white-50 text-decoration-none hover-gold">Contact</a></li>
                    </ul>
                </div>
                <div class="col-lg-2 col-6">
                    <h5 class="text-white mb-3 font-serif">Connect</h5>
<ul class="list-unstyled d-flex gap-3">
    <li>
        <a href="https://www.instagram.com/shivam_tent_events99?igsh=Y3Y4MmRzMWg0ZG90"
           target="_blank"
           class="text-white-50 hover-gold fs-4">
            <i class="bi bi-instagram"></i>
        </a>
    </li>

    <li>
        <a href="https://wa.me/918107759259"
           target="_blank"
           class="text-white-50 hover-gold fs-4">
            <i class="bi bi-whatsapp"></i>
        </a>
    </li>
</ul>

                </div>
                <div class="col-lg-3">
                    <h5 class="text-white mb-3 font-serif">Get in Touch</h5>
                    <a href="/contact" class="btn btn-outline-light btn-sm rounded-pill px-4 hover-gold-btn">Book Consultation</a>
                </div>
            </div>
            <hr class="my-4 border-secondary opacity-25">
            <div class="text-center small">
                <p class="mb-0">&copy; {{ date('Y') }} Shivam Tent House. All Rights Reserved.</p>
            </div>
        </div>
    </footer>

</body>
</html>