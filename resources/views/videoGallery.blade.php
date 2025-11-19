@extends('common.masterlayout')

@push('link')
    <style>
    body {
      background-color: #fffaf2;
    }

    .video-section {
      padding: 60px 0;
    }

    .video-card {
      position: relative;
      overflow: hidden;
      border-radius: 15px;
      cursor: pointer;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .video-card img {
      width: 100%;
      height: 250px;
      object-fit: cover;
      border-radius: 15px;
      transition: transform 0.4s ease;
    }

    .video-card:hover img {
      transform: scale(1.08);
    }

    .video-card:hover {
      box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    }

    .play-icon {
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      color: white;
      font-size: 3rem;
      opacity: 0.8;
      transition: opacity 0.3s;
    }

    .video-card:hover .play-icon {
      opacity: 1;
    }

    @media (max-width: 576px) {
      .video-card img {
        height: 180px;
      }
    }
  </style>
@endpush

@section('main')

<section class="video-section">
    <div class="container">
      <h2 class="text-center fw-bold mb-4">Our Video Gallery</h2>
      <p class="text-center text-muted mb-5">Watch our latest saree showcases, artisan stories, and styling tips.</p>

      <div class="row g-4">

        <!-- Video 1 -->
        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
          <div class="video-card" data-bs-toggle="modal" data-bs-target="#videoModal" data-video="https://www.youtube.com/embed/qD6mF0FzPpM">
            <img src="https://img.youtube.com/vi/qD6mF0FzPpM/hqdefault.jpg" alt="Video 1">
            <i class="fa-solid fa-circle-play play-icon"></i>
          </div>
        </div>

        <!-- Video 2 -->
        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
          <div class="video-card" data-bs-toggle="modal" data-bs-target="#videoModal" data-video="https://www.youtube.com/embed/dQw4w9WgXcQ">
            <img src="https://img.youtube.com/vi/dQw4w9WgXcQ/hqdefault.jpg" alt="Video 2">
            <i class="fa-solid fa-circle-play play-icon"></i>
          </div>
        </div>

        <!-- Video 3 -->
        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
          <div class="video-card" data-bs-toggle="modal" data-bs-target="#videoModal" data-video="https://www.youtube.com/embed/ScMzIvxBSi4">
            <img src="https://img.youtube.com/vi/ScMzIvxBSi4/hqdefault.jpg" alt="Video 3">
            <i class="fa-solid fa-circle-play play-icon"></i>
          </div>
        </div>

        <!-- Video 4 -->
        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
          <div class="video-card" data-bs-toggle="modal" data-bs-target="#videoModal" data-video="https://www.youtube.com/embed/oHg5SJYRHA0">
            <img src="https://img.youtube.com/vi/oHg5SJYRHA0/hqdefault.jpg" alt="Video 4">
            <i class="fa-solid fa-circle-play play-icon"></i>
          </div>
        </div>

        <!-- Video 5 -->
        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
          <div class="video-card" data-bs-toggle="modal" data-bs-target="#videoModal" data-video="https://www.youtube.com/embed/tgbNymZ7vqY">
            <img src="https://img.youtube.com/vi/tgbNymZ7vqY/hqdefault.jpg" alt="Video 5">
            <i class="fa-solid fa-circle-play play-icon"></i>
          </div>
        </div>

        <!-- Video 6 -->
        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
          <div class="video-card" data-bs-toggle="modal" data-bs-target="#videoModal" data-video="https://www.youtube.com/embed/L_jWHffIx5E">
            <img src="https://img.youtube.com/vi/L_jWHffIx5E/hqdefault.jpg" alt="Video 6">
            <i class="fa-solid fa-circle-play play-icon"></i>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- Modal for Video -->
  <div class="modal fade" id="videoModal" tabindex="-1" aria-labelledby="videoModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content bg-transparent border-0">
        <button type="button" class="btn-close btn-close-white ms-auto me-2 mt-2" data-bs-dismiss="modal" aria-label="Close"></button>
        <div class="ratio ratio-16x9">
          <iframe id="videoFrame" src="" allowfullscreen></iframe>
        </div>
      </div>
    </div>
  </div>


@endsection

@push('script')
    <script>
    // Open video in modal
    $(".video-card").on("click", function () {
      var videoSrc = $(this).data("video");
      $("#videoFrame").attr("src", videoSrc + "?autoplay=1");
    });

    // Stop video when modal closes
    $("#videoModal").on("hidden.bs.modal", function () {
      $("#videoFrame").attr("src", "");
    });
  </script>
@endpush