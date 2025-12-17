@extends('layouts.app')

@section('title', 'Our Portfolio - Shivam Tent House')

@section('content')

{{-- <style>
    .page-header {
       background-image: linear-gradient(rgba(0,0,0,0.55), rgba(0,0,0,0.55)),
        url('{{ asset("images/K.jpg") }}');
        background-size: cover;
        background-position: center;
        padding: 180px 0 110px;
        margin-top: -100px;
        color: white;
        text-align: center;
    }

    .portfolio-card img {
        height: 380px;
        object-fit: cover;
        border-radius: 15px;
    }

    .portfolio-filter .btn {
        border-radius: 50px;
        padding: 8px 20px;
    }

    .portfolio-filter .btn.active {
        background: #b99a6c;
        color: white;
        border-color: #b99a6c;
    }

    /* fade helper */
    .fade-in {
      animation: fadeIn .35s ease both;
    }
    @keyframes fadeIn { from { opacity: 0; transform: translateY(8px); } to { opacity:1; transform:none } }

    /* ensure card images center their important area */
    .portfolio-card .card-img {
      object-fit: cover;
      object-position: center center;
      height: 320px;
    }

    /* responsive tweak */
    @media (max-width: 768px) {
      .portfolio-card .card-img { height: 220px; }
    }

    /* Lightbox modal visuals */
    #portfolioLightbox .modal-dialog { max-width: 900px; }
    #portfolioLightbox .modal-body {
      padding: 0;
      display:flex;
      justify-content:center;
      align-items:center;
      background:#000;
    }
    #portfolioLightbox img { width:100%; height:auto; max-height:80vh; object-fit:contain; }

</style> --}}

<style>
/* ================= PAGE HEADER ================= */
.page-header {
    background-image: linear-gradient(rgba(0,0,0,0.55), rgba(0,0,0,0.55)),
    url('{{ asset("images/K.jpg") }}');
    background-size: cover;
    background-position: center;
    padding: 180px 0 110px;
    margin-top: -100px;
    color: white;
    text-align: center;
}

/* ================= FILTER BUTTONS ================= */
.portfolio-filter .btn {
    border-radius: 50px;
    padding: 8px 20px;
    transition: all .3s ease;
}

.portfolio-filter .btn.active {
    background: #b99a6c;
    color: #fff;
    border-color: #b99a6c;
}

/* ================= PORTFOLIO CARD ================= */
.portfolio-card .card {
    border-radius: 16px;
    overflow: hidden;
    transition: transform .35s ease, box-shadow .35s ease;
}

.portfolio-card:hover .card {
    transform: translateY(-6px);
    box-shadow: 0 18px 45px rgba(0,0,0,0.2);
}

/* IMAGE */
.portfolio-card .card-img {
    height: 320px;
    object-fit: cover;
    transition: transform .6s ease;
}

.portfolio-card:hover .card-img {
    transform: scale(1.1);
}

/* OVERLAY */
.portfolio-card .card-img-overlay {
    background: linear-gradient(
        to top,
        rgba(0,0,0,0.75),
        rgba(0,0,0,0.35),
        transparent
    );
    transition: background .4s ease;
}

/* TITLE */
.portfolio-card .card-title {
    font-size: 1.15rem;
    font-weight: 600;
    margin-bottom: 4px;
}

/* SUBTITLE (HIDDEN INITIALLY) */
.portfolio-card .card-text {
    font-size: .9rem;
    color: #e0e0e0;
    opacity: 0;
    transform: translateY(8px);
    transition: all .35s ease;
}

/* SHOW SUBTITLE ON HOVER */
.portfolio-card:hover .card-text {
    opacity: 1;
    transform: translateY(0);
}

/* ================= FADE ================= */
.fade-in {
    animation: fadeIn .35s ease both;
}
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(8px); }
    to { opacity: 1; transform: none; }
}

/* ================= RESPONSIVE ================= */
@media (max-width: 768px) {
    .portfolio-card .card-img {
        height: 230px;
    }
}

/* ================= LIGHTBOX ================= */
#portfolioLightbox .modal-dialog {
    max-width: 900px;
}
#portfolioLightbox .modal-body {
    padding: 0;
    display: flex;
    justify-content: center;
    align-items: center;
    background: #000;
}
#portfolioLightbox img {
    width: 100%;
    height: auto;
    max-height: 80vh;
    object-fit: contain;
}
</style>

{{-- PAGE HEADER --}}
<section class="page-header">
    <div class="container animate__animated animate__fadeInDown">

        <span class="text-uppercase fw-bold" style="letter-spacing:3px; color:#b99a6c;">
            Our Portfolio
        </span>

        <h2 class="display-5 fw-bold mt-3 text-white">
            Showcasing Our Finest Event Creations
        </h2>

        <p class="text-light mt-3 fs-5" style="max-width:750px; margin:auto; opacity:0.9;">
            Explore the most beautiful weddings, elegant corporate events, premium tent setups and stunning décor moments crafted by Shivam Tent House.
            Every event is designed with precision, creativity and a touch of luxury.
        </p>

    </div>
</section>

<section class="container py-5 my-5">

    {{-- FILTER BUTTONS --}}
    <div class="row">
        <div class="col-12 text-center mb-5">
            <div class="btn-group portfolio-filter" role="group">
                <button type="button" class="btn btn-outline-dark filter-btn active" data-filter="all">All</button>
                <button type="button" class="btn btn-outline-dark filter-btn" data-filter="weddings">Weddings</button>
                <button type="button" class="btn btn-outline-dark filter-btn" data-filter="haldi">Haldi / Mehendi</button>
                <button type="button" class="btn btn-outline-dark filter-btn" data-filter="corporate">Corporate</button>
                <button type="button" class="btn btn-outline-dark filter-btn" data-filter="parties">Parties</button>
                <button type="button" class="btn btn-outline-dark filter-btn" data-filter="tents">Tent House</button>
                <button type="button" class="btn btn-outline-dark filter-btn" data-filter="catering">Catering</button>
            </div>
        </div>
    </div>

    {{-- PORTFOLIO GRID --}}
    <div class="row g-4 portfolio-grid">

        @php
            // WEDDINGS
            $weddings = [
                ['img' => 'images/wed1.jpg', 'title' => 'Royal Wedding Stage',     'text' => 'Floral & Lighting Decor'],
                ['img' => 'images/Z.jpg', 'title' => 'Grand Mandap Setup',      'text' => 'Traditional Theme Decor'],
                ['img' => 'images/wed3.jpg', 'title' => 'Reception Entry Gate',    'text' => 'Designer Floral Entrance'],
                ['img' => 'images/Wedding.jpeg', 'title' => 'Couple Seating Stage',    'text' => 'Premium Sofa & Backdrop'],
            ];

            // HALDI / MEHENDI
            $haldi = [
                ['img' => 'images/download.jpeg', 'title' => 'Haldi Backdrop Decor',    'text' => 'Marigold & Yellow Drapes'],
                ['img' => 'images/p4.jpeg', 'title' => 'Mehendi Sitting Area',    'text' => 'Colorful Cushions & Rugs'],
                ['img' => 'images/w8.jpeg', 'title' => 'Floral Umbrella Setup',   'text' => 'Photo-Friendly Corner'],
                ['img' => 'images/flower.jpeg', 'title' => 'Outdoor Haldi Stage',     'text' => 'Minimal & Elegant Decor'],
            ];

            // CORPORATE
            $corporate = [
                ['img' => 'images/C.jpeg', 'title' => 'Corporate Conference',    'text' => 'LED Screen & Podium Setup'],
                ['img' => 'images/c2.jpg', 'title' => 'Product Launch Event',    'text' => 'Stage & Lighting Design'],
                ['img' => 'images/c3.jpg', 'title' => 'Award Night Stage',       'text' => 'Premium Stage Fabrication'],
                ['img' => 'images/c4.png', 'title' => 'Seminar Arrangement',     'text' => 'Seating & AV Setup'],
            ];

            // PARTIES
            $parties = [
                ['img' => 'images/B.jpeg', 'title' => 'Kids Birthday Theme',      'text' => 'Balloon & Cartoon Decor'],
                ['img' => 'images/w2.jpeg', 'title' => 'Elegant Birthday Setup',   'text' => 'Pastel Theme Backdrop'],
                ['img' => 'images/bdy.jpeg', 'title' => 'Milestone Birthday Decor', 'text' => 'LED Numbers & Props'],
                ['img' => 'images/event.jpeg', 'title' => 'Neon Party Night',         'text' => 'Glow Theme Lighting'],
            ];

            // TENT SETUP
            $tents = [
                ['img' => 'images/t.jpg', 'title' => 'Luxury Wedding Tent',     'text' => 'Fabric Ceiling & Chandeliers'],
                ['img' => 'images/tent.jpeg', 'title' => 'Outdoor Lawn Tent',       'text' => 'Open Air Canopy Setup'],
                ['img' => 'images/T.jpeg', 'title' => 'Farmhouse Tent Decor',    'text' => 'Rustic Theme Setup'],
                ['img' => 'images/t2.jpg', 'title' => 'Corporate Tent Setup',    'text' => 'Formal Seating Layout'],
            ];

            // CATERING
            $catering = [
                ['img' => 'images/Ca.jpg', 'title' => 'Live Counter Setup',         'text' => 'Chat & Snacks Live Stations'],
                ['img' => 'images/cat.jpeg', 'title' => 'Buffet Layout',              'text' => 'Multi-Cuisine Spread'],
                ['img' => 'images/c2.avif', 'title' => 'Dessert Counter',            'text' => 'Cakes, Pastries & Sweets'],
                ['img' => 'images/Ca4.WEBP', 'title' => 'Welcome Drink Section',      'text' => 'Mocktails & Coolers'],
            ];
        @endphp

        {{-- WEDDINGS --}}
        @foreach ($weddings as $item)
            <div class="col-md-6 col-lg-4 portfolio-item" data-category="weddings">
                <a href="#" class="portfolio-card">
                    <div class="card text-white border-0 shadow-sm">
                        <img src="{{ asset($item['img']) }}" class="card-img" alt="{{ $item['title'] }}">
                        <div class="card-img-overlay d-flex flex-column justify-content-end p-4">
                            <h3 class="card-title">{{ $item['title'] }}</h3>
                            <p class="card-text">{{ $item['text'] }}</p>
                        </div>
                    </div>
                </a>
            </div>
        @endforeach

        {{-- HALDI / MEHENDI --}}
        @foreach ($haldi as $item)
            <div class="col-md-6 col-lg-4 portfolio-item" data-category="haldi">
                <a href="#" class="portfolio-card">
                    <div class="card text-white border-0 shadow-sm">
                        <img src="{{ asset($item['img']) }}" class="card-img" alt="{{ $item['title'] }}">
                        <div class="card-img-overlay d-flex flex-column justify-content-end p-4">
                            <h3 class="card-title">{{ $item['title'] }}</h3>
                            <p class="card-text">{{ $item['text'] }}</p>
                        </div>
                    </div>
                </a>
            </div>
        @endforeach

        {{-- CORPORATE --}}
        @foreach ($corporate as $item)
            <div class="col-md-6 col-lg-4 portfolio-item" data-category="corporate">
                <a href="#" class="portfolio-card">
                    <div class="card text-white border-0 shadow-sm">
                        <img src="{{ asset($item['img']) }}" class="card-img" alt="{{ $item['title'] }}">
                        <div class="card-img-overlay d-flex flex-column justify-content-end p-4">
                            <h3 class="card-title">{{ $item['title'] }}</h3>
                            <p class="card-text">{{ $item['text'] }}</p>
                        </div>
                    </div>
                </a>
            </div>
        @endforeach

        {{-- PARTIES --}}
        @foreach ($parties as $item)
            <div class="col-md-6 col-lg-4 portfolio-item" data-category="parties">
                <a href="#" class="portfolio-card">
                    <div class="card text-white border-0 shadow-sm">
                        <img src="{{ asset($item['img']) }}" class="card-img" alt="{{ $item['title'] }}">
                        <div class="card-img-overlay d-flex flex-column justify-content-end p-4">
                            <h3 class="card-title">{{ $item['title'] }}</h3>
                            <p class="card-text">{{ $item['text'] }}</p>
                        </div>
                    </div>
                </a>
            </div>
        @endforeach

        {{-- TENT SETUP --}}
        @foreach ($tents as $item)
            <div class="col-md-6 col-lg-4 portfolio-item" data-category="tents">
                <a href="#" class="portfolio-card">
                    <div class="card text-white border-0 shadow-sm">
                        <img src="{{ asset($item['img']) }}" class="card-img" alt="{{ $item['title'] }}">
                        <div class="card-img-overlay d-flex flex-column justify-content-end p-4">
                            <h3 class="card-title">{{ $item['title'] }}</h3>
                            <p class="card-text">{{ $item['text'] }}</p>
                        </div>
                    </div>
                </a>
            </div>
        @endforeach

        {{-- CATERING --}}
        @foreach ($catering as $item)
            <div class="col-md-6 col-lg-4 portfolio-item" data-category="catering">
                <a href="#" class="portfolio-card">
                    <div class="card text-white border-0 shadow-sm">
                        <img src="{{ asset($item['img']) }}" class="card-img" alt="{{ $item['title'] }}">
                        <div class="card-img-overlay d-flex flex-column justify-content-end p-4">
                            <h3 class="card-title">{{ $item['title'] }}</h3>
                            <p class="card-text">{{ $item['text'] }}</p>
                        </div>
                    </div>
                </a>
            </div>
        @endforeach

    </div>

    <!-- LIGHTBOX MODAL -->
    <div class="modal fade" id="portfolioLightbox" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-transparent border-0">
          <div class="modal-body">
            <img id="lightboxImage" src="" alt="Preview">
          </div>
          <div class="modal-footer border-0 justify-content-between">
            <div id="lightboxCaption" class="text-white-50"></div>
            <button type="button" class="btn btn-outline-light" data-bs-dismiss="modal">Close</button>
          </div>
        </div>
      </div>
    </div>

</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
  // Filter buttons
  const filterBtns = document.querySelectorAll('.filter-btn');
  const items = document.querySelectorAll('.portfolio-item');

  function showAll() {
    items.forEach(i => {
      i.classList.remove('d-none');
      i.classList.add('fade-in');
    });
  }

  function filter(category) {
    items.forEach(i => {
      const cat = i.getAttribute('data-category') || '';
      if (category === 'all' || cat === category) {
        i.classList.remove('d-none');
        i.classList.add('fade-in');
      } else {
        i.classList.add('d-none');
      }
    });
  }

  filterBtns.forEach(btn => {
    btn.addEventListener('click', function () {
      filterBtns.forEach(b => b.classList.remove('active'));
      this.classList.add('active');

      const cat = this.getAttribute('data-filter');
      if (!cat || cat === 'all') showAll();
      else filter(cat);

      document.querySelector('.portfolio-grid').scrollIntoView({behavior:'smooth', block:'start'});
    });
  });

  // Lightbox open on click
  const lightboxModal = document.getElementById('portfolioLightbox');
  const lightboxImage = document.getElementById('lightboxImage');
  const lightboxCaption = document.getElementById('lightboxCaption');
  let bsModal = null;
  if (typeof bootstrap !== 'undefined') {
    bsModal = new bootstrap.Modal(lightboxModal);
  }

  document.querySelectorAll('.portfolio-card').forEach(card => {
    card.addEventListener('click', function (e) {
      e.preventDefault();
      const img = this.querySelector('.card-img');
      if (!img) return;
      const src = img.getAttribute('src');
      const title = this.querySelector('.card-title') ? this.querySelector('.card-title').innerText : '';
      const subtitle = this.querySelector('.card-text') ? this.querySelector('.card-text').innerText : '';

      lightboxImage.src = src;
      lightboxCaption.textContent = title ? (title + (subtitle ? ' — ' + subtitle : '')) : subtitle;
      if (bsModal) bsModal.show();
    });
  });

});
</script>

@endsection
