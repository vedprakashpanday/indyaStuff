@extends('common.masterlayout')

@push('link')
<style>
  :root{
    --accent:#b85b6a;
    --muted:#f7f3f2;
    --text:#2b2b2b;
    --gold:#d4a84a;
  }
  body{background:var(--muted);color:var(--text);} 
  .about-hero{background:linear-gradient(135deg, rgba(184,91,106,0.06), rgba(212,168,74,0.03)), url('assets/images/hero-saree.jpg') center/cover no-repeat;padding:4rem 2rem;border-radius:12px}
  .eyebrow{letter-spacing:1px;color:var(--accent);font-weight:600}
  .feature-card{background:#ffffff;border-radius:12px;padding:1.25rem;border:1px solid rgba(0,0,0,0.04)}
  .collection-tile{border-radius:12px;overflow:hidden;background:#fff;box-shadow:0 6px 18px rgba(43,43,43,0.06)}
  .collection-tile img{width:100%;height:530px;object-fit:cover}
  .accent-pill{display:inline-block;padding:0.25rem 0.6rem;border-radius:999px;background:rgba(184,91,106,0.08);color:var(--accent);font-weight:600}
  .about-cta{background:linear-gradient(90deg, rgba(184,91,106,0.08), rgba(212,168,74,0.06));padding:2rem;border-radius:12px}
</style>
@endpush

@section('main')

<section class="container my-5">
  <div class="row g-4 align-items-center about-hero shadow-sm">
    <div class="col-lg-7">
      <p class="eyebrow">About Indyastuff</p>
      <h1 class="display-6 mb-3">Crafting Stories — One Handpainted Saree at a Time</h1>
      <p class="lead text-muted">Born in India in 2020 during the pandemic, Indyastuff celebrates traditional Indian weaves and the living art of Madhubani (Mithila) painting. We curate sarees for women who value heritage and subtle luxury.</p>

      <div class="mt-4">
        <div class="feature-card mb-3">
          <h5 class="mb-1">Our Beginning</h5>
          <p class="small text-muted mb-0">Indyastuff began in 2020 to support artisans whose livelihoods were affected by the pandemic. From a small studio to an international audience, we built a brand rooted in authenticity and craft.</p>
        </div>

        <div class="feature-card mb-3">
          <h5 class="mb-1">What We Offer</h5>
          <p class="small text-muted mb-0">We bring premium sarees including <span class="accent-pill">Silk</span>, <span class="accent-pill">Cotton</span>, <span class="accent-pill">Tussar Silk</span>, <span class="accent-pill">Linen</span>, and <span class="accent-pill">Banarasi Sarees with Madhubani painting</span>. Handcrafted, authentic, and photographed honestly.</p>
        </div>

        <div class="feature-card">
          <h5 class="mb-1">Our Promise</h5>
          <p class="small text-muted mb-0">Ethical sourcing, transparent pricing, and international shipping. Every saree carries the story of the artisan who worked on it.</p>
        </div>
      </div>
    </div>

    <div class="col-lg-5 text-center">
      <div class="collection-tile p-0">
        <img src="{{ asset('assets/images/product/thumb/1760768111_thumb.jpg')}}" alt="Indyastuff saree">
        <div class="p-3 text-start">
          <h5>Signature Highlight</h5>
          <p class="small text-muted mb-0">Hand-painted Madhubani motifs on fine Banarasi silk — a fusion of two timeless art traditions.</p>
        </div>
      </div>
    </div>
  </div>

  <div class="row mt-5 g-4">
    <div class="col-lg-7">
      <h3>Our Story</h3>
      <p class="text-muted">Founded in 2020, we started as a promise to uplift artisans affected by the pandemic. We work closely with weavers and Madhubani painters across Bihar and Varanasi to create sarees that honour tradition while fitting modern wardrobes.</p>

      <h5 class="mt-4">Craftsmanship & Artisans</h5>
      <p class="text-muted">Every saree is handwoven or hand-finished. Our Madhubani series brings traditional Mithila art onto premium fabrics — every stroke telling a story.</p>

      <h5 class="mt-4">Sustainability & Care</h5>
      <p class="text-muted">We prioritise natural fibres, low-impact dyes, and provide care instructions to help preserve your saree for generations.</p>
    </div>

    <div class="col-lg-5">
      <div class="feature-card">
        <h6>Why Women Love Us</h6>
        <ul class="list-unstyled small text-muted mb-0">
          <li>• Timeless silhouettes with a modern touch.</li>
          <li>• Handcrafted limited editions.</li>
          <li>• Authentic origin stories for every product.</li>
          <li>• Secure international shipping.</li>
        </ul>
      </div>

      <div class="feature-card mt-3 text-center">
        <h6>Preorder & Customization</h6>
        <p class="small text-muted">Select hand-painted sarees can be customised or preordered.</p>
        <a href="#" class="btn btn-sm btn-outline-secondary">Request Custom Order</a>
      </div>
    </div>
  </div>

  <div class="row mt-5 g-4">
    <div class="col-md-12">
      <h3>Our Collections</h3>
    </div>

    <div class="col-md-4">
      <div class="collection-tile p-0">
        <img src="{{ asset('assets/images/product/thumb/1761138524_thumb.jpg')}}" alt="Silk">
        <div class="p-3"><h5>Silk</h5><p class="small text-muted">From tussar to Banarasi — elegant and luxurious.</p></div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="collection-tile p-0">
        <img src="{{ asset('assets/images/product/thumb/1762252194_thumb.jpg')}}" alt="Cotton">
        <div class="p-3"><h5>Cotton</h5><p class="small text-muted">Soft, breathable, handloomed cotton sarees.</p></div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="collection-tile p-0">
        <img src="{{ asset('assets/images/product/thumb/1762251632_thumb.png')}}" alt="Tussar & Linen">
        <div class="p-3"><h5>Tussar & Linen</h5><p class="small text-muted">Textured, natural drape for everyday elegance.</p></div>
      </div>
    </div>
  </div>

  <div class="row mt-5 g-4 align-items-center">
    <div class="col-md-6">
      <h3>Banarasi × Madhubani</h3>
      <p class="text-muted">A fusion of Banarasi brocade with Mithila storytelling — limited, detailed, heirloom-grade pieces.</p>
    </div>

    <div class="col-md-6">
      <div id="spotlightCarousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner rounded">
          <div class="carousel-item active">
            <img src="{{ asset('assets/images/product/thumb/1761138524_thumb.jpg')}}" class="d-block" alt="slide 1" style="width: 65%">
          </div>
          <div class="carousel-item">
            <img src="{{ asset('assets/images/product/thumb/1762249369_thumb.jpg')}}" class="d-block" alt="slide 2" style="width: 65%">
          </div>
        </div>
      </div>
    </div>
  </div>

  {{-- <div class="row mt-5">
    <div class="col-12 about-cta d-flex flex-column flex-md-row justify-content-between align-items-center">
      <div>
        <h5>Join our community</h5>
        <p class="small text-muted mb-0">Get early access to collections & behind-the-scenes stories.</p>
      </div>
      <form class="d-flex mt-3 mt-md-0" id="subscribeForm">
        <input type="email" class="form-control me-2" placeholder="Your email" required>
        <button class="btn btn-dark">Subscribe</button>
      </form>
    </div>
  </div> --}}

</section>
@endsection

@push('script')
<script>
$(function(){
  $('#subscribeForm').on('submit', function(e){
    e.preventDefault();
    let email = $(this).find('input').val();
    if(!email){ alert('Enter a valid email'); return; }
    $(this).find('button').text('Subscribed').prop('disabled', true);
  });
});
</script>
@endpush
