@extends('common.masterlayout')

@push('link')
  <style>
    @media (min-width: 578px)
    {
.pheight{
  height: 100%;
}
    }
  </style>

  <style>
    .carousel-container {
      max-width: 900px;
      margin: 50px auto;
      position: relative;
      background-color: #fdfbf9;
    }

    .carousel-inner img {
      width: 100%;
      height: 27.8rem;
      object-fit:contain;     
      border-radius: 10px;
    }

    @media (max-width: 768px) {
      .carousel-inner img {
        height: 300px;
      }
    }

    /* --- Custom Progress Indicators --- */
    .carousel-progress {
      display: flex;
      justify-content: center;
      gap: 10px;
      /* margin-top: 15px; */
    }

    .progress-dot {
      width: 12px;
      height: 12px;
      background: #bbb;
      border-radius: 50%;
      position: relative;
      overflow: hidden;
      transition: all 0.3s ease;
    }

    .progress-dot.active {
      width: 40px;
      border-radius: 20px;
      background: #D72638;
    }

    .progress-bar-fill {
      content: "";
      position: absolute;
      left: 0;
      top: 0;
      bottom: 0;
      width: 0%;
      background: #fff;
      opacity: 0.9;
      transition: width 0s;
    }
  </style>

  <style>
.category-petals {
  background: #fdfbf9;
  padding: 100px 20px;
  text-align: center;
  font-family: "Playfair Display", serif;
  overflow: hidden;
}

.petal-title {
  font-size: 2.6rem;
  color: #c6a76d;
  margin-bottom: 10px;
  letter-spacing: 1px;
}

.petal-subtitle {
  font-family: "Poppins", sans-serif;
  color: #9d8560;
  margin-bottom: 70px;
  font-size: 1rem;
}

/* --- Petal Grid Layout --- */
.petal-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  gap: 30px;
  justify-items: center;
}

.petal-item {
  position: relative;
  width: 100%;
  height: 380px;
  border-radius: 80px 10px 80px 10px;
  background-image: var(--img);
  background-size: cover;
  background-position: center;
  overflow: hidden;
  transition: transform 0.5s ease, box-shadow 0.5s ease;
  cursor: pointer;
}

.petal-item:hover {
  transform: translateY(-10px);
  box-shadow: 0 20px 40px rgba(198, 167, 109, 0.2);
}

.petal-overlay {
  position: absolute;
  inset: 0;
  background: linear-gradient(to top right, rgba(249, 239, 211, 0.4), rgba(255, 255, 255, 0.2));
  border: 2px solid transparent;
  background-clip: padding-box;
  border-radius: 80px 10px 80px 10px;
  transition: all 0.4s ease;
}

.petal-item:hover .petal-overlay {
  background: linear-gradient(to top right, rgba(198, 167, 109, 0.4), rgba(255, 255, 255, 0.2));
}

.petal-name {
  position: absolute;
  bottom: 25px;
  left: 0;
  right: 0;
  font-size: 1.4rem;
  font-weight: 600;
  color: #6c5c3b;
  background: rgba(255, 252, 246, 0.85);
  margin: 0 auto;
  width: fit-content;
  padding: 10px 30px;
  border-radius: 50px;
  font-family: "Poppins", sans-serif;
  letter-spacing: 0.5px;
  box-shadow: 0 4px 10px rgba(198, 167, 109, 0.15);
}

/* --- Responsive --- */
@media (max-width: 768px) {
  .petal-item {
    height: 300px;
    border-radius: 60px 10px 60px 10px;
  }
  .petal-name {
    font-size: 1.1rem;
    padding: 8px 20px;
  }
}

.petal-item {
  animation: floaty 6s ease-in-out infinite;
}
.petal-item:nth-child(2) { animation-delay: 1s; }
.petal-item:nth-child(3) { animation-delay: 2s; }

@keyframes floaty {
  0%, 100% { transform: translateY(0); }
  50% { transform: translateY(-8px); }
}

/* featured collection */
/* Background movement */
#featured-collections {
  background-color: #ffff;
  position: relative;
}

.text-gradient {
  background: linear-gradient(90deg, #d4af37, #b07b3a);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
}

/* Floating silk layers */
.floating-bg, .floating-bg2 {
  position: absolute;
  width: 500px;
  height: 500px;
  background: radial-gradient(circle at 30% 30%, #fce1c6, transparent 60%);
  border-radius: 50%;
  filter: blur(120px);
  opacity: 0.5;
  animation: float1 12s ease-in-out infinite alternate;
  z-index: 0;
}

.floating-bg2 {
  background: radial-gradient(circle at 70% 70%, #f4d2e4, transparent 60%);
  animation: float2 14s ease-in-out infinite alternate;
}

@keyframes float1 {
  from { transform: translate(0, 0) rotate(0deg); }
  to { transform: translate(100px, -80px) rotate(10deg); }
}

@keyframes float2 {
  from { transform: translate(0, 0) rotate(0deg); }
  to { transform: translate(-120px, 60px) rotate(-10deg); }
}

/* Gallery layout */
.collections-gallery {
  display: flex;
  justify-content: center;
  flex-wrap: wrap;
  gap: 2.5rem;
  position: relative;
  z-index: 2;
}

/* Card design */
.collection-card {
  width: 340px;
  height: 440px;
  border-radius: 2rem;
  background-image: var(--img);
  background-size: contain;
  background-position: center;
  position: relative;
  overflow: hidden;
  box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
  transition: transform 0.8s ease, box-shadow 0.8s ease;
  cursor: pointer;
  backdrop-filter: blur(6px);
}

.collection-card:hover {
  transform: translateY(-15px) scale(1.02);
  box-shadow: 0 20px 50px rgba(0, 0, 0, 0.2);
}

/* gold shine effect */
.shine {
  position: absolute;
  top: 0;
  left: -75%;
  width: 50%;
  height: 100%;
  background: linear-gradient(120deg, rgba(255,255,255,0.2) 0%, rgba(255,255,255,0.6) 50%, rgba(255,255,255,0) 100%);
  transform: skewX(-25deg);
  transition: 0.7s;
}

.collection-card:hover .shine {
  left: 125%;
  transition: 0.7s;
}

/* Text overlay */
.collection-info {
  position: absolute;
  bottom: 20px;
  left: 0;
  right: 0;
  text-align: center;
  color: #fff;
  background: rgba(0,0,0,0.35);
  padding: 20px 10px;
  backdrop-filter: blur(3px);
  border-top: 1px solid rgba(255,255,255,0.2);
}

.collection-info h3 {
  font-family: "Playfair Display", serif;
  font-size: 1.6rem;
  margin: 0;
  background: linear-gradient(90deg, #fff8dc, #ffe19f);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
}

.collection-info p {
  font-size: 0.95rem;
  color: #ffeab0;
  margin-top: 5px;
}

/* Responsive */
@media (max-width: 768px) {
  .collection-card {
    width: 90%;
    height: 360px;
  }
  .collection-info h3 { font-size: 1.3rem; }
}

/* shop by occasion */
#shop-occasion {
  background: #ffff;
  position: relative;
  z-index: 1;
}

/* Soft smoky silk background */
.smoky-bg, .smoky-bg2 {
  position: absolute;
  width: 450px;
  height: 450px;
  border-radius: 50%;
  filter: blur(120px);
  opacity: 0.4;
  z-index: 0;
}
.smoky-bg {
  background: radial-gradient(circle at 30% 30%, #f9e5dc, transparent 70%);
  top: -50px; left: -80px;
  animation: floatSmoke1 10s ease-in-out infinite alternate;
}
.smoky-bg2 {
  background: radial-gradient(circle at 70% 70%, #f3e3f1, transparent 70%);
  bottom: -80px; right: -60px;
  animation: floatSmoke2 14s ease-in-out infinite alternate;
}

@keyframes floatSmoke1 {
  from { transform: translate(0,0) scale(1); }
  to { transform: translate(60px, 40px) scale(1.1); }
}
@keyframes floatSmoke2 {
  from { transform: translate(0,0) scale(1); }
  to { transform: translate(-60px, -30px) scale(1.1); }
}

/* Title styling */
.text-gradient {
  background: linear-gradient(90deg, #d4af37, #b07b3a);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  letter-spacing: 0.5px;
}

/* Card layout */
.occasion-wrapper {
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
  gap: 2rem;
  position: relative;
  z-index: 2;
}

.occasion-card {
  width: 200px;
  height: 240px;
  background: #fff;
  border-radius: 1.5rem;
  box-shadow: 0 8px 25px rgba(0,0,0,0.08);
  text-align: center;
  padding: 30px 15px;
  transition: all 0.6s ease;
  position: relative;
  overflow: hidden;
}

.occasion-card::before {
  content: "";
  position: absolute;
  top: -50%;
  left: -50%;
  width: 200%;
  height: 200%;
  background: radial-gradient(circle, rgba(255,224,130,0.2), transparent 70%);
  transform: scale(0);
  transition: transform 0.6s ease;
  z-index: 0;
}

.occasion-card:hover::before {
  transform: scale(1);
}

.occasion-card:hover {
  transform: translateY(-10px);
  box-shadow: 0 15px 40px rgba(0,0,0,0.12);
}

.icon-wrap {
  width: 70px;
  height: 70px;
  background: linear-gradient(145deg, #f9e4b7, #f3d78d);
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  margin: 0 auto 15px auto;
  transition: all 0.5s ease;
  box-shadow: inset 0 2px 4px rgba(255,255,255,0.8),
              0 3px 10px rgba(0,0,0,0.1);
}

.icon-wrap img {
  width: 35px;
  filter: brightness(0.8);
  transition: transform 0.5s ease;
}

.occasion-card:hover .icon-wrap img {
  transform: rotate(10deg) scale(1.1);
}

.occasion-card h3 {
  font-family: "Playfair Display", serif;
  font-size: 1.2rem;
  color: #6e502f;
  margin: 0;
}

.occasion-card p {
  font-size: 0.9rem;
  color: #9b8a7a;
  margin-top: 8px;
}

@media (max-width: 768px) {
  .occasion-card {
    width: 45%;
  }
}

/* Global Shipping + Trust Section */
.trust-section {
  background-color: #fdfbf9;
  background-image: radial-gradient(circle at 10% 20%, #fef5ea 10%, transparent 30%),
                    radial-gradient(circle at 90% 80%, #f9e8f0 10%, transparent 30%);
  position: relative;
  overflow: hidden;
}

.trust-title {
  font-family: 'Playfair Display', serif;
  font-weight: 600;
  font-size: 2.2rem;
  color: #8b6f43;
  letter-spacing: 1px;
}

.trust-subtitle {
  font-size: 1.1rem;
  color: #7c6a58;
}

.trust-card {
  background: #fffdfb;
  border: 1px solid #f1e5d0;
  border-radius: 20px;
  padding: 30px 20px;
  box-shadow: 0 4px 10px rgba(190, 163, 117, 0.15);
  transition: all 0.4s ease;
  position: relative;
  overflow: hidden;
}

.trust-card::before {
  content: "";
  position: absolute;
  top: -40%;
  left: -40%;
  width: 180%;
  height: 180%;
  background: linear-gradient(135deg, rgba(255, 224, 175, 0.3), rgba(255, 240, 220, 0));
  opacity: 0;
  transition: opacity 0.4s;
}

.trust-card:hover::before {
  opacity: 1;
}

.trust-icon {
  font-size: 2.8rem;
  color: #b48b48;
  margin-bottom: 15px;
  transition: transform 0.5s ease, color 0.3s ease;
}

.trust-card:hover .trust-icon {
  transform: scale(1.1) rotate(-5deg);
  color: #9c7842;
}

.trust-card h5 {
  font-weight: 600;
  color: #6a5333;
  font-size: 1.1rem;
}

.trust-card p {
  font-size: 0.95rem;
  color: #8a7a65;
  margin-top: 8px;
}


/* customer-diaries */

  .review-img {
    width: 90px;
    height: 90px;
    border-radius: 50%;
    object-fit: cover;
    border: 3px solid #fffaf2;
    box-shadow: 5px 5px 10px #8a7a65;
  }

  .review-text {
    font-size: 0.95rem;
    color: #444;
    font-style: italic;
  }

  .stars {
    color: #ff4da6;
    font-size: 1rem;
  }

  .review-name {
    font-weight: 600;
    color: #d63384;
  }
  </style>
 
@endpush

@section('main')


<!-- hero section -->
 
<section class="container py-2">
  <div class="row align-items-center">
    <!-- Left Content -->
    <div class="col-md-6">
      <!-- Badge -->
      <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill border bg-light mb-4" style="border-color:#f0d3c8; background-color:#fff5eb;">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
          <path d="M12 2L15 8H9L12 2Z" fill="#D72638"/>
        </svg>
        <span class="small text-muted">Authentic • Handcrafted • Certified</span>
      </div>

      <!-- Heading -->
      <h2 class="fw-bold lh-tight mb-3" style="font-size:2rem;">
        Bring Home <span style="color:#D72638;">Madhubani</span> — Art that Speaks
      </h2>
      <p class="text-muted mb-4">
       
        Discover the timeless grace of India, wherever you are. Our exclusive collection of Mithila masterpieces and royal Banarasi weaves celebrates the soul of Indian womanhood — vibrant, elegant, and unshakably rooted in tradition. Each saree tells a story of artistry passed down through generations, handwoven by skilled artisans who pour their heart into every thread. Whether you’re draped in gold zari or adorned with intricate Madhubani motifs, every piece connects you to home — to the colors, festivals, and memories that define who you are. Step into the world of heritage luxury, crafted for women who carry India’s legacy with modern grace.
      </p>

      <!-- Buttons -->
      <div class="d-flex gap-3 mb-4">
        <a href="/products/new" class="btn btn-danger px-4 py-2 shadow-sm fw-semibold">Shop Collection</a>
        <a href="/about" class="btn btn-outline-secondary px-4 py-2">Learn More</a>
      </div>

      <!-- Featured Artist -->
      {{-- <div class="d-flex align-items-center gap-3 text-muted small">
        <div class="d-flex align-items-center gap-2">
          <div class="rounded overflow-hidden border" style="width:40px;height:40px;background:url('/assets/sample-art-1.jpg') center/cover;"></div>
          <div>
            <div class="fw-semibold">Featured Artist</div>
            <div class="text-secondary small">Sita Devi — Mithila</div>
          </div>
        </div>
      </div> --}}
    </div>

    <!-- Right Content (Hero Image) -->
    <div class="col-md-6 rounded">
      <div class="position-relative " >  
<div class="carousel-container">
  <div id="progressiveCarousel" class="carousel slide" data-bs-ride="false" style="height: 450px;">
    <div class="carousel-inner rounded" id="carouselImages">
      <!-- Slides added via JS -->
    </div>
  </div>

  <!-- Custom Progress Indicators -->
  <div class="carousel-progress" id="progressDots"></div>
</div>
      </div>
    </div>
  </div>
</section>
<!-- hero section ends here -->

<!-- New Arrivals Products section starts here -->
<section id="shop" class="bg-white py-5">
  <div class="container">
    <a href="/products/new" class="text-decoration-none">
      
      <h2 class="text-center pb-5" style="color: #9d8560;font-family: Playfair Display, serif;">The Royal Edit</h2>
    </a>
    {{-- <i class="fa-solid fa-arrow-right"></i> --}}
    <div class="row g-4">
      <!-- Example Card -->
     
        @forelse ($new as $newa)
          
        <div class="col-6 col-sm-6 col-lg-3 d-block d-sm-block d-md-flex d-lg-flex d-xl-flex align-items-center gap-3">
        <div class="card mb-3 border shadow-sm overflow-hidden h-100 itemr" style="background-color:#fffaf2;">
          <a href='/product/{{ $newa->id }}' class="text-decoration-none text-dark view">
            <span class="view_id d-none">{{ $newa->id }}</span>
          <div class="position-relative overflow-hidden">
           <img src="{{ asset('assets/images/product/thumb/'.$newa->thumbnail) }}" class="card-img-top gallery-img" alt="art">
            {{-- <span class="position-absolute top-0 start-0 m-2 small bg-white bg-opacity-75 px-2 py-1 rounded">
              Original
            </span> --}}
          </div> 
         
          <div class="card-body d-flex flex-column">
             
            <h5 class="card-title mb-1 text-truncate">{{ $newa->pro_name }}</h5>
            <p class="card-text text-muted small mb-3">{{ $newa->material }} • {{ $newa->measurement }} m</p>
              </a>
            <div class="mt-auto d-flex justify-content-between align-items-center">
              <span class="fw-bold">${{$newa->new_cost}}</span>
              <div class="btn-group d-flex align-items-center">
                @if (in_array($newa->id, $wishlists))
  <button  class="text-decoration-none p-0 btn" id="wishbtnr">
    <input type="hidden" name="wishval" class="wishval" value="{{ $newa->id }}">
    <img src="{{ asset('assets/images/bookmark.png') }}" alt="" width="32">
  </button>
@else
  <button class="text-decoration-none p-0 btn" id="wishbtn"> {{-- /wish/{{ $newa->id }}  /wish/remove/{{ $newa->id }}--}}
     <input type="hidden" name="wishval" class="wishval" value="{{ $newa->id }}">
    <img src="{{ asset('assets/images/wishlist.png') }}" alt="" width="25">
  </button>
@endif
                
                 
                {{-- <a href='/pcart/{{ }}' class="text-decoration-none pb-2"></a> --}}
                <button class="addcartbtn btn p-0 pb-2" data-id="{{ $newa->id }}"><img src="{{asset('assets/images/shopping-cart.png')}}" alt="" width="40"></button>
              </div>
            </div>
          </div>
        </div>
</div>
         @empty
          <h1>no data found</h1>
        @endforelse
    </div>
  </div>
</section>
<!-- New arrivals Products section wnds here -->
 

<!-- Recent view products -->
@if (session('id') || session('t_id'))
  @php 
 
    // Filter products having non-empty pro_id
    $validViews = collect($rviews)->filter(function($rview) {
        return !empty($rview->pro_id);
    });

    
  @endphp

  @if($validViews->isNotEmpty())
    <section id="artists" class="py-5" style="background-color:#ffffff;">
      <div class="container">
        <h3 class="fs-4 fw-bold mb-4"></h3>
        <h3 class="text-center pb-5" style="color: #9d8560;font-family: Playfair Display, serif;">Recently Viewed Items</h3>

        <div class="d-flex gap-3 overflow-auto pb-2">
          @foreach ($validViews as $rview)
          <a href="product/{{$rview->pro_id}}" class="text-decoration-none text-dark">
            <div class="border rounded p-3" style="max-width:220px; background-color:#fffaf2;">
              <div class="rounded mb-3 overflow-hidden"
                   style="height:150px; background:url('{{ asset("assets/images/product/thumb/".$rview->thumbnail) }}') center/contain no-repeat;">
              </div>
              <div class="fw-semibold text-truncate">{{ $rview->pro_name }}</div>
              <div class="text-muted small w-100 d-flex"><p class="text-truncate w-50">{{ $rview->material }}&nbsp; &nbsp;,</p> ${{ $rview->new_cost }}</div>
            </div>
            </a>
          @endforeach
        </div>
      </div>
    </section>
  @else
   
  @endif
@endif




<!-- Recent view products ends here -->





{{-- category section --}}

<section class="category-petals">
  <div class="container">
    <h2 class="petal-title">Discover Our Fabrics</h2>
    <p class="petal-subtitle">Crafted with elegance, for women of grace</p>

    <div class="petal-grid">
      
      <div class="petal-item" style="--img: url('{{ asset('assets/images/product/thumb/silk.jpg') }}')">
        <div class="petal-overlay"></div>
        <h3 class="petal-name">Silk</h3>
      </div>

      <div class="petal-item" style="--img: url('{{ asset('assets/images/product/thumb/tussar silk.jpg') }}')">
        <div class="petal-overlay"></div>
        <h3 class="petal-name">Tussar Silk</h3>
      </div>

      <div class="petal-item " style="--img: url('{{ asset('assets/images/product/thumb/cotton.jpg') }}')">
        <div class="petal-overlay"></div>
        <h3 class="petal-name">Cotton</h3>
      </div>

      <div class="petal-item" style="--img: url('{{ asset('assets/images/product/thumb/linen.jpg') }}')">
        <div class="petal-overlay"></div>
        <h3 class="petal-name">Linen</h3>
      </div>
    </div>
  </div>
</section>
{{-- category section ends here --}}


<!-- 🌸 Featured Collections Section -->
<section id="featured-collections" class="py-5 position-relative overflow-hidden">
  <div class="container text-center mb-5">
    <h2 class="display-6 fw-bold text-gradient mb-3">The Silk Dream Gallery</h2>
    <p class="text-muted fs-5">Step into a world where elegance meets art — our featured saree edits</p>
  </div>

  <div class="floating-bg"></div>
  <div class="floating-bg2"></div>

  <div class="collections-gallery">
    <!-- Collection 1 -->
    <div class="collection-card" style="--img:url('{{ asset('assets/images/product/thumb/1762252387_thumb.jpg') }}')">
      <div class="shine"></div>
      <div class="collection-info">
        <h3>Banarasi Royale</h3>
        <p>Heritage weaves touched with gold</p>
      </div>
    </div>

    <!-- Collection 2 -->
    <div class="collection-card" style="--img:url('{{ asset('assets/images/product/thumb/1762251031_thumb.jpg') }}')">
      <div class="shine"></div>
      <div class="collection-info">
        <h3>Tussar Tranquil</h3>
        <p>Earthy tones with a royal whisper</p>
      </div>
    </div>

    <!-- Collection 3 -->
    <div class="collection-card" style="--img:url('{{ asset('assets/images/product/thumb/1762249369_thumb.jpg') }}')">
      <div class="shine"></div>
      <div class="collection-info">
        <h3>Wedding Aura</h3>
        <p>For moments that deserve eternal grace</p>
      </div>
    </div>
  </div>
</section>

{{-- Shop by occasion --}}

<section id="shop-occasion" class="py-5 position-relative overflow-hidden">
  <div class="container text-center mb-5">
    <h2 class="display-6 fw-bold text-gradient">Drapes for Every Moment</h2>
    <p class="text-muted fs-5">Find your perfect saree for every celebration, mood, and occasion</p>
  </div>

  <!-- Background Silky Glow -->
  <div class="smoky-bg"></div>
  <div class="smoky-bg2"></div>

  <div class="occasion-wrapper mx-1">
    <!-- Wedding -->
    <div class="occasion-card" data-title="Wedding Glow">
      <div class="icon-wrap">
        <img src="{{ asset('assets/images/wedding.png') }}" alt="Wedding Icon">
      </div>
      <h3>Wedding Glow</h3>
      <p>Adorn yourself in timeless elegance</p>
    </div>

    <!-- Festive -->
    <div class="occasion-card" data-title="Festive Radiance">
      <div class="icon-wrap">
        <img src="{{ asset('assets/images/festive.png') }}" alt="Festive Icon">
      </div>
      <h3>Festive Radiance</h3>
      <p>Light up your celebrations with shimmer</p>
    </div>

    <!-- Office -->
    <div class="occasion-card" data-title="Grace at Work">
      <div class="icon-wrap">
        <img src="{{ asset('assets/images/work.png') }}" alt="Office Icon">
      </div>
      <h3>Grace at Work</h3>
      <p>Power meets poise in every fold</p>
    </div>

    <!-- Party -->
    <div class="occasion-card" data-title="Evening Soirée">
      <div class="icon-wrap">
        <img src="{{ asset('assets/images/party.png') }}" alt="Party Icon">
      </div>
      <h3>Evening Soirée</h3>
      <p>Unfold your charm under the stars</p>
    </div>

    <!-- Daily -->
    <div class="occasion-card" data-title="Daily Elegance">
      <div class="icon-wrap">
        <img src="{{ asset('assets/images/daily.png') }}" alt="Daily Icon">
      </div>
      <h3>Daily Elegance</h3>
      <p>Subtle grace, every single day</p>
    </div>
  </div>
</section>

  <!-- related search -->

@if (session('id') || session('t_id'))
  @php 
 
    // Filter products having non-empty pro_id
    $validViews = collect($suggest)->filter(function($suggest) {
        return !empty($suggest->id);
    });

    
  @endphp

  @if($validViews->isNotEmpty())
    <section id="artists" class="py-5" style="background-color:#ffffff;">
      <div class="container">
        
        <h3 class="text-center pb-5" style="color: #9d8560;font-family: Playfair Display, serif;">You may also like</h3>

        <div class="d-flex gap-3 overflow-auto pb-2">
          @foreach ($validViews as $rview)
          <a href="product/{{$rview->id}}" class="text-decoration-none text-dark">
            <div class="border rounded p-3" style="max-width:220px; background-color:#fffaf2;">
              <div class="rounded mb-3 overflow-hidden "
                   style="height:150px; background:url('{{ asset("assets/images/product/thumb/".$rview->thumbnail) }}') center/contain no-repeat;">
              </div>
              <div class="fw-semibold text-truncate">{{ $rview->pro_name }}</div>
                <div class="text-muted small w-100 d-flex"><p class="text-truncate w-50">{{ $rview->material }}&nbsp; &nbsp;,</p> ${{ $rview->new_cost }}</div>
            </div>
          </a>
          @endforeach
        </div>
      </div>
    </section>
  @else
   
  @endif
@endif

<!-- related search ends here -->

{{-- Global Shipping + Trust Section --}}

<section class="trust-section py-5">
  <div class="container text-center">
    <h2 class="trust-title mb-4">Global Promise of Elegance</h2>
    <p class="trust-subtitle mb-5">Trusted by women across 40+ countries — crafted with love, delivered with care.</p>

    <div class="row justify-content-center gy-4">
      <div class="col-6 col-md-3">
        <div class="trust-card">
          <div class="trust-icon">
            <i class="fas fa-globe-americas"></i>
          </div>
          <h5>Worldwide Delivery</h5>
          <p>We ship handloom treasures to every corner of the world.</p>
        </div>
      </div>

      <div class="col-6 col-md-3">
        <div class="trust-card">
          <div class="trust-icon">
            <i class="fas fa-undo-alt"></i>
          </div>
          <h5>Easy Returns</h5>
          <p>Simple return policies to make your experience worry-free.</p>
        </div>
      </div>

      <div class="col-6 col-md-3">
        <div class="trust-card">
          <div class="trust-icon">
            <i class="fas fa-certificate"></i>
          </div>
          <h5>100% Authentic</h5>
          <p>Each saree hand-woven, tested, and certified for purity.</p>
        </div>
      </div>

      <div class="col-6 col-md-3">
        <div class="trust-card">
          <div class="trust-icon">
            <i class="fas fa-lock"></i>
          </div>
          <h5>Secure Payments</h5>
          <p>Global-grade encryption ensures safe and smooth checkout.</p>
        </div>
      </div>
    </div>
  </div>
</section>


{{-- Customer Diaries --}}

<!-- Customer Review Slider Section -->
{{-- background-color:#fffaf2; --}}
<section class="py-5" style="background-color: #ffff;">
  <div class="container">
    <h3 class="text-center mb-4 trust-title">What Our Customers Say</h3>

    <div id="customerCarousel" class="carousel slide" data-bs-ride="carousel">
      <div class="carousel-inner">
        <!-- Slide 1 -->
        <div class="carousel-item active">
          <div class="row justify-content-center">
            <div class="col-md-4 text-center p-3">
              <img src="https://randomuser.me/api/portraits/women/65.jpg" class="review-img mb-2" alt="Customer 1">
              <div class="review-text mb-2">"Absolutely loved the fabric and detailing. Feels elegant and so comfy!"</div>
              <div class="stars mb-2">★★★★★</div>
              <div class="review-name">Aarohi Sharma</div>
            </div>
            <div class="col-md-4 text-center p-3">
              <img src="https://randomuser.me/api/portraits/women/24.jpg" class="review-img mb-2" alt="Customer 2">
              <div class="review-text mb-2">"Perfect for festive wear! Got so many compliments at the party."</div>
              <div class="stars mb-2">★★★★★</div>
              <div class="review-name">Sneha Patel</div>
            </div>
            <div class="col-md-4 text-center p-3">
              <img src="https://randomuser.me/api/portraits/women/30.jpg" class="review-img mb-2" alt="Customer 3">
              <div class="review-text mb-2">"Loved how soft the saree feels! Definitely buying again."</div>
              <div class="stars mb-2">★★★★☆</div>
              <div class="review-name">Riya Kapoor</div>
            </div>
          </div>
        </div>

        <!-- Slide 2 -->
        <div class="carousel-item">
          <div class="row justify-content-center">
            <div class="col-md-4 text-center p-3">
              <img src="https://randomuser.me/api/portraits/women/52.jpg" class="review-img mb-2" alt="Customer 4">
              <div class="review-text mb-2">"Beautiful prints and perfect stitching. Totally worth it!"</div>
              <div class="stars mb-2">★★★★★</div>
              <div class="review-name">Priya Mehta</div>
            </div>
            <div class="col-md-4 text-center p-3">
              <img src="https://randomuser.me/api/portraits/women/33.jpg" class="review-img mb-2" alt="Customer 5">
              <div class="review-text mb-2">"Lovely design, fits perfectly. Highly recommended!"</div>
              <div class="stars mb-2">★★★★★</div>
              <div class="review-name">Ananya Singh</div>
            </div>
            <div class="col-md-4 text-center p-3">
              <img src="https://randomuser.me/api/portraits/women/40.jpg" class="review-img mb-2" alt="Customer 6">
              <div class="review-text mb-2">"Soft, elegant, and true to the pictures. Loved it!"</div>
              <div class="stars mb-2">★★★★☆</div>
              <div class="review-name">Meera Joshi</div>
            </div>
          </div>
        </div>
      </div>
      <!-- Carousel controls -->
      <button class="carousel-control-prev" type="button" data-bs-target="#customerCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#customerCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
      </button>
    </div>

  </div>
</section>

@endsection

{{-- end of section --}}

@push('script')

<script>

$(document).ready(function() {
  
  var data = @json($new);

  // Extract only the thumbnail URLs
  var images = data.map(item => item.thumbnail);

  var currentIndex = 0;
  var slideDuration = 4000; // ms
  var timer;
  var basePath = "{{ asset('assets/images/product/thumb') }}/";
  if (images.length > 0) {
    // Build slides and dots
    images.forEach((img, index) => {
      $('#carouselImages').append(`
        <div class="carousel-item ${index === 0 ? 'active' : ''}">
          <img src="${basePath}${img}" class="d-block w-100" alt="Slide ${index + 1}">
        </div>
      `);
      $('#progressDots').append(`
        <div class="progress-dot ${index === 0 ? 'active' : ''}">
          <div class="progress-bar-fill"></div>
        </div>
      `);
    });

    startProgress();
  } else {
    $('#carouselImages').append(`
      <div class="carousel-item active">
        <img src="https://via.placeholder.com/900x500?text=No+Images+Available" class="d-block w-100" alt="No image">
      </div>
    `);
  }

  function startProgress() {
    resetProgressBars();
    let $activeDot = $('#progressDots .progress-dot').eq(currentIndex);
    let $fill = $activeDot.find('.progress-bar-fill');
    $fill.css({ width: '0%', transition: 'none' });
    setTimeout(() => {
      $fill.css({ width: '100%', transition: `width ${slideDuration}ms linear` });
    }, 50);

    timer = setTimeout(nextSlide, slideDuration);
  }

  function nextSlide() {
    currentIndex = (currentIndex + 1) % images.length;
    $('#progressiveCarousel .carousel-item').removeClass('active')
      .eq(currentIndex).addClass('active');

    $('#progressDots .progress-dot').removeClass('active')
      .eq(currentIndex).addClass('active');

    startProgress();
  }

  function resetProgressBars() {
    clearTimeout(timer);
    $('.progress-bar-fill').css({ width: '0%', transition: 'none' });
  }

  // Manual dot click
  $('#progressDots').on('click', '.progress-dot', function() {
    currentIndex = $(this).index();
    $('#progressiveCarousel .carousel-item').removeClass('active')
      .eq(currentIndex).addClass('active');

    $('#progressDots .progress-dot').removeClass('active')
      .eq(currentIndex).addClass('active');

    startProgress();
  });
});


// recent view script

 $(document).on("click",".view",function(){
   
    let vid = $(this).closest('.itemr').find('.view_id').text().trim();
   

    console.log(vid);
    
    
   $.ajax({
    url: "/recent/" + vid, // ✅ direct concatenation for dynamic id
    type: "POST",          // ✅ type must be in quotes
    data: {
        vid: vid,
        _token: "{{ csrf_token() }}" // ✅ required for POST requests in Laravel
    },
    success: function (res) {
        console.log(res);
    },
    error: function (xhr) {
        console.error(xhr.responseText);
    }
});
    
  });


// recent view script ends here



  $(document).on("click",".petal-item",function(){
    var text=$(this).find('h3').text();
    
    window.location.href = "/products/" + encodeURIComponent(text);
    
    
  })

   // Example category data ends here 


   //add wish button starts here
   $(document).on('click', '#wishbtn', function() {
  var btn = $(this);
  var val = btn.closest('div').find('.wishval').val();

  $.ajax({
    url: '/wish/' + val,
    type: 'GET',
    data: { id: val },
    success: function(response) {
      // console.log(response);

      if (response.success) {
        // ✅ Change icon dynamically
        btn.find('img').attr('src', '/assets/images/bookmark.png').attr('width', '32');
        btn.attr('id', 'wishbtnr');
        $('#liveToast12').removeClass('text-bg-danger').addClass('text-bg-success');
      } else {
        // ❌ Error case styling
        $('#liveToast12').removeClass('text-bg-success').addClass('text-bg-danger');
      }

      // ✅ Update toast message in both cases
      $('.jqmsg').text(response.message);

      // ✅ Show the toast in both cases
      var toastEl = document.getElementById('liveToast12');
      if (toastEl) {
        var toast = new bootstrap.Toast(toastEl, { delay: 1000 });
        toast.show();
      }
    },
    error: function(xhr, status, error) {
      console.error('AJAX Error:', error);
    }
  });
});

//add wish button ends here


// remove wishbutton starts here

$(document).on('click', '#wishbtnr', function() {
  var btn = $(this);
  var val = btn.closest('div').find('.wishval').val();

  $.ajax({
    url: '/wish/remove/' + val,
    type: 'GET',
    data: { id: val },
    success: function(response) {
      console.log(response);

      if (response.success) {
        // ✅ Revert icon
        btn.find('img').attr('src', '/assets/images/wishlist.png').attr('width', '25');
        btn.attr('id', 'wishbtn');
         $('#liveToast12').removeClass('text-bg-success').addClass('text-bg-danger');
        $('.jqmsg').text(response.message);

        // ✅ Show toast
        var toastEl = document.getElementById('liveToast12');
        if (toastEl) {
          var toast = new bootstrap.Toast(toastEl, { delay: 1000 });
          toast.show();
        }
      }
    }
  });



});


// remove wishbutton ends here



 $(window).on('scroll', function() {
  $(".collection-card").each(function() {
    var top = $(this).offset().top;
    if (top < $(window).scrollTop() + $(window).height() - 100) {
      $(this).css({opacity: 1, transform: 'translateY(0)'});
    }
  });
});
</script>

<script>
$(document).ready(function(){
  $(".occasion-card").hover(function(){
    $(this).find(".icon-wrap").css("background","linear-gradient(145deg,#ffe7a1,#f4c948)");
  },function(){
    $(this).find(".icon-wrap").css("background","linear-gradient(145deg,#f9e4b7,#f3d78d)");
  });
});
</script>

  
@endpush
