@extends('common.masterlayout')

@push('link')
    <style>
    body {
      background-color: #fffaf2;
    }

    .gallery-section {
      padding: 60px 0;
    }

    .gallery-item {
      overflow: hidden;
      border-radius: 15px;
      cursor: pointer;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .gallery-item img {
      width: 100%;
      height: 300px;
      object-fit: fill;
      border-radius: 15px;
      transition: transform 0.4s ease;
    }

    .gallery-item:hover img {
      transform: scale(1.08);
    }

    .gallery-item:hover {
      box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    }

    @media (max-width: 576px) {
      .gallery-item img {
        height: 150px;
      }
    }
  </style>
@endpush

@section('main')
<!-- Image Gallery Section -->
  <section class="gallery-section">
    <div class="container">
      <h2 class="text-center fw-bold mb-4">Our Image Gallery</h2>
      <p class="text-center mb-5 text-muted">Explore glimpses of our beautiful handcrafted sarees and artisan work.</p>

      <div class="row g-4 justify-content-center">
        <!-- Image 1 -->
        <div class="col-5 col-sm-6 col-md-4 col-lg-3">
          <div class="gallery-item" data-bs-toggle="modal" data-bs-target="#imageModal" data-img="{{ asset('assets/images/product/images/1760768111_img_68f3306f69e80.jpg') }}">
            <img src="{{ asset('assets/images/product/images/1760768111_img_68f3306f69e80.jpg') }}" alt="Gallery Image 1">
          </div>
        </div>

        <!-- Image 2 -->
        <div class="col-5 col-sm-6 col-md-4 col-lg-3">
          <div class="gallery-item" data-bs-toggle="modal" data-bs-target="#imageModal" data-img="{{ asset('assets/images/product/thumb/1761136247_thumb.jpg') }}">
            <img src="{{ asset('assets/images/product/thumb/1761136247_thumb.jpg') }}" alt="Gallery Image 2">
          </div>
        </div>

        <!-- Image 3 -->
        <div class="col-5 col-sm-6 col-md-4 col-lg-3">
          <div class="gallery-item" data-bs-toggle="modal" data-bs-target="#imageModal" data-img="{{ asset('assets/images/product/thumb/1761138524_thumb.jpg') }}">
            <img src="{{ asset('assets/images/product/thumb/1761138524_thumb.jpg') }}" alt="Gallery Image 3">
          </div>
        </div>

        <!-- Image 4 -->
        <div class="col-5 col-sm-6 col-md-4 col-lg-3">
          <div class="gallery-item" data-bs-toggle="modal" data-bs-target="#imageModal" data-img="{{ asset('assets/images/product/thumb/1762252466_thumb.jpg') }}">
            <img src="{{ asset('assets/images/product/thumb/1762252466_thumb.jpg') }}" alt="Gallery Image 4">
          </div>
        </div>

        <!-- Image 5 -->
        <div class="col-5 col-sm-6 col-md-4 col-lg-3">
          <div class="gallery-item" data-bs-toggle="modal" data-bs-target="#imageModal" data-img="{{ asset('assets/images/product/thumb/1762252117_thumb.jpg') }}">
            <img src="{{ asset('assets/images/product/thumb/1762252117_thumb.jpg') }}" alt="Gallery Image 5">
          </div>
        </div>

        <!-- Image 6 -->
        <div class="col-5 col-sm-6 col-md-4 col-lg-3">
          <div class="gallery-item" data-bs-toggle="modal" data-bs-target="#imageModal" data-img="{{ asset('assets/images/product/thumb/1762251720_thumb.png') }}">
            <img src="{{ asset('assets/images/product/thumb/1762251720_thumb.png') }}" alt="Gallery Image 6">
          </div>
        </div>

        <!-- Image 7 -->
        <div class="col-5 col-sm-6 col-md-4 col-lg-3">
          <div class="gallery-item" data-bs-toggle="modal" data-bs-target="#imageModal" data-img="{{ asset('assets/images/product/thumb/1762251367_thumb.jpg') }}">
            <img src="{{ asset('assets/images/product/thumb/1762251367_thumb.jpg') }}" alt="Gallery Image 7">
          </div>
        </div>

        <!-- Image 8 -->
        <div class="col-5 col-sm-6 col-md-4 col-lg-3">
          <div class="gallery-item" data-bs-toggle="modal" data-bs-target="#imageModal" data-img="{{ asset('assets/images/product/thumb/1762251632_thumb.png') }}">
            <img src="{{ asset('assets/images/product/thumb/1762251632_thumb.png') }}" alt="Gallery Image 8">
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Modal for Image Preview -->
  <div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content bg-transparent border-0 text-center">
        <button type="button" class="btn-close btn-close-white ms-auto me-2 mt-2" data-bs-dismiss="modal" aria-label="Close"></button>
        <img id="modalImage" src="" class="img-fluid rounded-4 mx-auto" alt="Gallery Preview" style="width: 25rem;">
      </div>
    </div>
  </div>

@endsection

@push('script')
    <!-- jQuery for modal image -->
  <script>
    $('.gallery-item').on('click', function() {
      var imgSrc = $(this).data('img');
      $('#modalImage').attr('src', imgSrc);
    });
  </script>
@endpush