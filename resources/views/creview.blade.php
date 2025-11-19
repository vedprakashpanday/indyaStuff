@extends('common.masterlayout')

@push('link')
    <style>
    body {
      background-color: #fffaf2;
    }

    .review-section {
      padding: 70px 0;
      background: #fff;
    }

    .review-card {
      background-color: #fffaf2;
      border-radius: 20px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
      padding: 30px;
      text-align: center;
      transition: transform 0.3s ease;
    }

    .review-card:hover {
      transform: translateY(-5px);
    }

    .review-img {
      width: 80px;
      height: 80px;
      object-fit: cover;
      border-radius: 50%;
      margin-bottom: 15px;
    }

    .review-name {
      font-weight: 600;
      margin-bottom: 5px;
    }

    .review-stars i {
      color: #f4c430;
      font-size: 1rem;
    }

    .carousel-indicators [data-bs-target] {
      background-color: #f4c430;
    }

    @media (max-width: 576px) {
      .review-card {
        padding: 20px;
      }
    }
  </style>
@endpush


@section('main')
 <section class="review-section">
    <div class="container">
      <h2 class="text-center fw-bold mb-4">What Our Customers Say</h2>
      <p class="text-center text-muted mb-5">Real reviews from people who love our products and craftsmanship.</p>

      <div id="reviewCarousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner">

          <!-- Review 1 -->
          <div class="carousel-item active">
            <div class="row justify-content-center">
              <div class="col-12 col-md-8 col-lg-6">
                <div class="review-card">
                  <img src="https://randomuser.me/api/portraits/women/45.jpg" class="review-img" alt="Customer 1">
                  <h5 class="review-name">Priya Sharma</h5>
                  <div class="review-stars mb-2">
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-regular fa-star"></i>
                  </div>
                  <p class="text-muted small">
                    I absolutely loved my Banarasi saree! The quality is premium, and it arrived beautifully packed.  
                    Definitely ordering again soon.
                  </p>
                </div>
              </div>
            </div>
          </div>

          <!-- Review 2 -->
          <div class="carousel-item">
            <div class="row justify-content-center">
              <div class="col-12 col-md-8 col-lg-6">
                <div class="review-card">
                  <img src="https://randomuser.me/api/portraits/men/32.jpg" class="review-img" alt="Customer 2">
                  <h5 class="review-name">Rohit Verma</h5>
                  <div class="review-stars mb-2">
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star-half-stroke"></i>
                    <i class="fa-regular fa-star"></i>
                  </div>
                  <p class="text-muted small">
                    The customer service was great. They helped me choose the right fabric for gifting my mom.  
                    She loved it!
                  </p>
                </div>
              </div>
            </div>
          </div>

          <!-- Review 3 -->
          <div class="carousel-item">
            <div class="row justify-content-center">
              <div class="col-12 col-md-8 col-lg-6">
                <div class="review-card">
                  <img src="https://randomuser.me/api/portraits/women/55.jpg" class="review-img" alt="Customer 3">
                  <h5 class="review-name">Ananya Gupta</h5>
                  <div class="review-stars mb-2">
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                  </div>
                  <p class="text-muted small">
                    Beautifully handcrafted sarees! The texture, color, and packaging — everything speaks of quality and care.
                  </p>
                </div>
              </div>
            </div>
          </div>

        </div>

        <!-- Carousel Controls -->
        <button class="carousel-control-prev" type="button" data-bs-target="#reviewCarousel" data-bs-slide="prev">
          <span class="carousel-control-prev-icon bg-dark rounded-circle p-2" aria-hidden="true"></span>
          <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#reviewCarousel" data-bs-slide="next">
          <span class="carousel-control-next-icon bg-dark rounded-circle p-2" aria-hidden="true"></span>
          <span class="visually-hidden">Next</span>
        </button>

        <!-- Indicators -->
        <div class="carousel-indicators mt-4">
          <button type="button" data-bs-target="#reviewCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
          <button type="button" data-bs-target="#reviewCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
          <button type="button" data-bs-target="#reviewCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
        </div>
      </div>
    </div>
  </section>
@endsection

@push('script')
    
@endpush