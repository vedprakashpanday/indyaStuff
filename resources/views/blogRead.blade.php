  @extends('common.masterlayout')
  
  @push('link')
      <style>
    body {
      background-color: #fffaf2;
      line-height: 1.7;
    }
    .blog-hero {
      height: 400px;
      background-size: cover;
      background-position: center;
      border-bottom: 5px solid #dc3545;
    }
    .author-box img {
      width: 60px;
      height: 60px;
      border-radius: 50%;
      object-fit: cover;
    }
    .related-card img {
      height: 150px;
      object-fit: cover;
      border-radius: 10px;
    }
    .comment-box textarea {
      border-radius: 10px;
    }
  </style>
  @endpush

  @section('main')
  <!-- Blog Hero Section -->
  <section class="blog-hero" style="background-image: url('{{ asset("assets/images/bg-2.jpg") }}');">
  </section>

  <!-- Blog Content -->
  <section class="py-5">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-8">

          <h1 class="fw-bold mb-3">The Timeless Beauty of Mithila Handloom</h1>
          <div class="d-flex align-items-center text-muted mb-4">
            <i class="fa-regular fa-calendar me-2"></i> <span>November 10, 2025</span>
            <span class="mx-3">•</span>
            <i class="fa-regular fa-user me-2"></i> <span>By <strong>IndyaStuff Team</strong></span>
          </div>

          <img src="https://images.unsplash.com/photo-1607192954418-6c9a6e77f845" class="img-fluid rounded-4 mb-4" alt="Mithila Handloom">

          <p>
            The Mithila region, known for its vibrant art and cultural legacy, is home to one of India’s oldest weaving traditions. Mithila handloom sarees are characterized by their detailed motifs, vibrant colors, and symbolic storytelling woven into every thread.
          </p>

          <p>
            Each piece reflects the craftsmanship passed down through generations. From dyeing natural fibers to hand-weaving intricate borders, every process is done with care, preserving authenticity and sustainability.
          </p>

          <blockquote class="blockquote border-start border-3 border-danger ps-3 my-4">
            “A handwoven saree is not just fabric — it’s a six-yard poem written by the artisan’s heart.”
          </blockquote>

          <p>
            The modern revival of Mithila handloom sarees celebrates both tradition and innovation. Designers are now blending traditional motifs with contemporary aesthetics, making these sarees versatile for every occasion.
          </p>

          <div class="mt-5 border-top pt-4">
            <div class="author-box d-flex align-items-center gap-3">
              <img src="https://randomuser.me/api/portraits/women/65.jpg" alt="Author">
              <div>
                <h6 class="fw-bold mb-0">Author: IndyaStuff Team</h6>
                <small class="text-muted">Promoting India’s heritage through authentic handcrafted sarees.</small>
              </div>
            </div>
          </div>

          <div class="mt-5">
            <a href="#comments" class="btn btn-outline-danger rounded-pill scroll-comment">
              <i class="fa-regular fa-comment-dots me-2"></i> Leave a Comment
            </a>
          </div>

        </div>
      </div>
    </div>
  </section>

  <!-- Related Posts -->
  <section class="py-5 bg-light">
    <div class="container">
      <h3 class="fw-bold mb-4 text-center">Related Posts</h3>
      <div class="row g-4">
        <div class="col-12 col-md-4">
          <div class="related-card card border-0 shadow-sm p-2">
            <img src="https://images.unsplash.com/photo-1621605815975-bf47d0c2af1f" class="card-img-top" alt="Banarasi Saree">
            <div class="card-body">
              <h6 class="card-title fw-bold">Banarasi Sarees — Royal Elegance</h6>
              <a href="#" class="text-decoration-none text-danger small">Read More →</a>
            </div>
          </div>
        </div>

        <div class="col-12 col-md-4">
          <div class="related-card card border-0 shadow-sm p-2">
            <img src="https://images.unsplash.com/photo-1543076447-215ad9ba6923" class="card-img-top" alt="Artisans">
            <div class="card-body">
              <h6 class="card-title fw-bold">Meet the Artisans Behind Our Sarees</h6>
              <a href="#" class="text-decoration-none text-danger small">Read More →</a>
            </div>
          </div>
        </div>

        <div class="col-12 col-md-4">
          <div class="related-card card border-0 shadow-sm p-2">
            <img src="https://images.unsplash.com/photo-1603126857594-2a4f35c7d8f9" class="card-img-top" alt="Trends">
            <div class="card-body">
              <h6 class="card-title fw-bold">Festive Saree Trends 2025</h6>
              <a href="#" class="text-decoration-none text-danger small">Read More →</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Comment Section -->
  <section id="comments" class="py-5">
    <div class="container">
      <div class="col-lg-8 mx-auto">
        <h4 class="fw-bold mb-4">Leave a Comment</h4>
        <form class="comment-box">
          <div class="mb-3">
            <label class="form-label">Name</label>
            <input type="text" class="form-control rounded-3" placeholder="Your name">
          </div>
          <div class="mb-3">
            <label class="form-label">Comment</label>
            <textarea class="form-control" rows="4" placeholder="Write your comment..."></textarea>
          </div>
          <button type="button" class="btn btn-danger rounded-pill">Post Comment</button>
        </form>
      </div>
    </div>
  </section>
@endsection
  @push('script')
      <script>
    // Smooth scroll to comment box
    $(".scroll-comment").on("click", function(e) {
      e.preventDefault();
      $("html, body").animate({
        scrollTop: $("#comments").offset().top - 100
      }, 600);
    });
  </script>
  @endpush
