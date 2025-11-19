@extends('common.masterlayout')

@push('link')

@endpush

@section('main')
<section class="py-5" style="background-color:#fffaf2;">
  <div class="container">
    <div class="row align-items-center">
      
      <!-- Left: Image -->
      <div class="col-lg-6 mb-4 mb-lg-0">
        <img src="{{ asset('assets/images/product/images/1760768111_img_68f3306f6b905.jpg') }}" 
             alt="Madhubani Saree" class="img-fluid rounded-4 shadow-lg"style="width: 65%">
      </div>

      <!-- Right: Content -->
      <div class="col-lg-6">
        <h2 class="fw-bold mb-3" style="color:#7b3f00;">Why Preorder from <span style="color:#c15b00;">Indyastuff?</span></h2>
        <p class="text-muted mb-4" style="line-height:1.8;">
          Every Madhubani saree at <strong>Indyastuff</strong> is more than just fabric — it’s a living piece of heritage. 
          Each stroke of the brush is hand-painted by skilled artisans of Mithila, bringing to life stories of tradition, 
          culture, and divine beauty. Our creations are not mass-produced — they are <em>crafted with patience, pride, and soul.</em>
        </p>

        <div class="mb-3">
          <h5 class="fw-semibold mb-2">✨ Available in four elegant weaves:</h5>
          <ul class="list-unstyled ms-3">
            <li>🌸 <strong>Pure Silk:</strong> Radiant drape and timeless luxury.</li>
            <li>🌾 <strong>Tussar Silk:</strong> Raw, textured beauty with a natural sheen.</li>
            <li>🌼 <strong>Cotton:</strong> Light, breathable and graceful for everyday elegance.</li>
            <li>🌿 <strong>Linen:</strong> Cool, earthy and effortlessly sophisticated.</li>
          </ul>
        </div>

        <p class="text-muted" style="line-height:1.8;">
          Since each saree is made to order, we open limited preorders to ensure perfection in every detail. 
          By preordering, you are giving our artists time to create a masterpiece just for you — 
          a saree that carries your story in its threads.
        </p>

        <div class="mt-4">
          <a href="#" class="btn btn-warning rounded-pill px-4 py-2 fw-semibold shadow">
            Preorder Your Saree Now
          </a>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection

@push('script')

@endpush