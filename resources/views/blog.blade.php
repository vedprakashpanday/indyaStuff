@extends('common.masterlayout')

@push('link')
    <style>
    body {
      background-color: #fffaf2;
    }
    .blog-card img {
      height: 200px;
      object-fit: contain;
    }
    .category-btn {
      border-radius: 20px;
    }
    .blog-card:hover {
      transform: translateY(-5px);
      transition: 0.3s ease-in-out;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }
  </style>
@endpush
@section('main')

 
<section class="py-5">
    <div class="container">

      <!-- Section Header -->
      <div class="text-center mb-5">
        <h2 class="fw-bold">Latest Blog Posts</h2>
        <p class="text-muted">Discover tips, stories, and insights about handlooms, sarees, and Indian craftsmanship.</p>
      </div>

      <!-- Filter Buttons -->
      <div class="text-center mb-4">
        <button class="btn btn-outline-dark category-btn mx-1 active" data-filter="all">All</button>
        <button class="btn btn-outline-dark category-btn mx-1" data-filter="handloom">Handloom</button>
        <button class="btn btn-outline-dark category-btn mx-1" data-filter="banarasi">Banarasi</button>
        <button class="btn btn-outline-dark category-btn mx-1" data-filter="fashion">Fashion</button>
      </div>

      <!-- Blog Cards -->
      <div class="row g-4" id="blogList">
        <!-- Blog 1 -->
        <div class="col-12 col-md-6 col-lg-4 blog-item" data-category="handloom">
          <div class="card blog-card border-0 shadow-sm rounded-4 h-100">
            <img src="{{ asset('assets/images/product/thumb/1760768111_thumb.jpg') }}" class="card-img-top" alt="Handloom Sarees">
            <div class="card-body">
              <h5 class="card-title">The Timeless Beauty of Mithila Handloom</h5>
              <p class="card-text text-muted small">Explore the heritage and artistry behind traditional Mithila sarees, woven with stories of culture and creativity.</p>
              <a href="/blogr" class="btn btn-sm btn-outline-primary rounded-pill">Read More</a>
            </div>
          </div>
        </div>

        <!-- Blog 2 -->
        <div class="col-12 col-md-6 col-lg-4 blog-item" data-category="banarasi">
          <div class="card blog-card border-0 shadow-sm rounded-4 h-100">
            <img src="{{ asset('assets/images/product/thumb/1762252387_thumb.jpg') }}" class="card-img-top" alt="Banarasi Sarees">
            <div class="card-body">
              <h5 class="card-title">Banarasi Sarees — Royal Elegance Reimagined</h5>
              <p class="card-text text-muted small">Banarasi silk sarees have been symbols of royalty for centuries. Here’s why they remain a timeless favorite.</p>
              <a href="/blogr" class="btn btn-sm btn-outline-primary rounded-pill">Read More</a>
            </div>
          </div>
        </div>

        <!-- Blog 3 -->
        <div class="col-12 col-md-6 col-lg-4 blog-item" data-category="fashion">
          <div class="card blog-card border-0 shadow-sm rounded-4 h-100">
            <img src="{{ asset('assets/images/product/thumb/1762250258_thumb.jpg') }}" class="card-img-top" alt="Indian Fashion">
            <div class="card-body">
              <h5 class="card-title">Saree Styling Tips for Modern Women</h5>
              <p class="card-text text-muted small">Discover how to pair traditional sarees with modern accessories to create a bold and elegant look.</p>
              <a href="/blogr" class="btn btn-sm btn-outline-primary rounded-pill">Read More</a>
            </div>
          </div>
        </div>

        <!-- Blog 4 -->
        <div class="col-12 col-md-6 col-lg-4 blog-item" data-category="handloom">
          <div class="card blog-card border-0 shadow-sm rounded-4 h-100">
            <img src="{{ asset('assets/images/product/thumb/1762252008_thumb.jpg') }}" class="card-img-top" alt="Artisan Work">
            <div class="card-body">
              <h5 class="card-title">Meet the Artisans Behind Our Sarees</h5>
              <p class="card-text text-muted small">A look at the skilled weavers and artists who keep India’s textile traditions alive, one thread at a time.</p>
              <a href="/blogr" class="btn btn-sm btn-outline-primary rounded-pill">Read More</a>
            </div>
          </div>
        </div>

        <!-- Blog 5 -->
        <div class="col-12 col-md-6 col-lg-4 blog-item" data-category="fashion">
          <div class="card blog-card border-0 shadow-sm rounded-4 h-100">
            <img src="{{ asset('assets/images/product/thumb/1762252117_thumb.jpg') }}" class="card-img-top" alt="Festive Sarees">
            <div class="card-body">
              <h5 class="card-title">Festive Saree Trends of 2025</h5>
              <p class="card-text text-muted small">Bright hues, golden zari, and hand-painted motifs are ruling the festive fashion scene this year.</p>
              <a href="/blogr" class="btn btn-sm btn-outline-primary rounded-pill">Read More</a>
              {{-- /blogr --}}
            </div>
          </div>
        </div>
      </div>

    </div>
  </section>
@endsection

@push('script')
    <script>
    $(document).ready(function() {
      $(".category-btn").click(function() {
        const filter = $(this).data("filter");
        $(".category-btn").removeClass("active");
        $(this).addClass("active");

        if (filter === "all") {
          $(".blog-item").show(300);
        } else {
          $(".blog-item").hide(300);
          $('.blog-item[data-category="' + filter + '"]').show(300);
        }
      });
    });
  </script>

@endpush
