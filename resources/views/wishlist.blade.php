@extends('common.masterlayout')

@push('link')
     <style>    
    .wishlist-header
    {
      text-align: center;
      padding: 50px 0;
      background: linear-gradient(135deg, #fce3ec 0%, #fff5e1 100%);
    }

    .wishlist-header h1
     {
      font-weight: 700;
      font-size: 2.8rem;
      color: #b8860b;
      letter-spacing: 1px;
    }
    .product-card {
      border: none;
      background-color: #fff;
      border-radius: 15px;
      box-shadow: 0 5px 20px rgba(0,0,0,0.08);
      transition: all 0.3s ease;
      overflow: hidden;
      position: relative;
    }
    .product-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 30px rgba(0,0,0,0.12);
    }
    .product-card img {
      border-radius: 15px 15px 0 0;
      width: 100%;
      height: 280px;
      object-fit: cover;
    }
    .product-info {
      padding: 20px;
      text-align: center;
    }
    .product-info h5 {
      color: #222;
      font-weight: 600;
      margin-bottom: 10px;
    }
    .product-info p {
      color: #777;
      font-size: 0.9rem;
    }
    .price {
      font-size: 1.2rem;
      color: #b8860b;
      font-weight: 600;
      margin: 10px 0 15px 0;
    }

    .action-buttons {
      display: flex;
      justify-content: center;
      gap: 10px;
    }
    .btn-buy {
      background: linear-gradient(135deg, #b8860b, #f3c766);
      color: #fff;
      border: none;
      font-weight: 600;
      padding: 8px 18px;
      border-radius: 30px;
      transition: 0.3s;
    }
    .btn-buy:hover {
      background: linear-gradient(135deg, #f3c766, #b8860b);
      transform: scale(1.05);
    }
    .btn-remove {
      background: #f5ccd8;
      color: #8b0000;
      border: none;
      font-weight: 600;
      padding: 8px 18px;
      border-radius: 30px;
      transition: 0.3s;
    }
    .btn-remove:hover {
      background: #f3a9b9;
      transform: scale(1.05);
    }

    .empty-message {
      text-align: center;
      color: #888;
      font-size: 1.2rem;
      margin-top: 60px;
    }
  </style>
@endpush

@section('main')
 <!-- Header Section -->
  <section class="wishlist-header">
    <h1>My Wishlist</h1>
    <p class="text-muted">Your handpicked treasures await you 💫</p>
  </section>

  <!-- Wishlist Grid -->
  <div class="container py-5">
    <div class="row g-4" id="wishlist-container">
      
      <!-- Product 1 -->
      <div class="col-md-4 col-sm-6">
        <div class="product-card">
          <img src="{{ asset('assets/images/product/thumb/1760768111_thumb.jpg') }}" alt="Silk Saree">
          <div class="product-info">
            <h5>Banarasi Silk Saree</h5>
            <p>Graceful gold weave with traditional motifs.</p>
            <div class="price">₹5,499</div>
            <div class="action-buttons">
              <button class="btn-buy">Buy Now</button>
              <button class="btn-remove">Remove</button>
            </div>
          </div>
        </div>
      </div>

      <!-- Product 2 -->
      <div class="col-md-4 col-sm-6">
        <div class="product-card">
          <img src="{{ asset('assets/images/product/thumb/1761129568_thumb.jpg') }}" alt="Jewellery">
          <div class="product-info">
            <h5>Kundan Necklace</h5>
            <p>Elegant handcrafted necklace for special occasions.</p>
            <div class="price">₹7,999</div>
            <div class="action-buttons">
              <button class="btn-buy">Buy Now</button>
              <button class="btn-remove">Remove</button>
            </div>
          </div>
        </div>
      </div>

      <!-- Product 3 -->
      <div class="col-md-4 col-sm-6">
        <div class="product-card">
          <img src="https://images.unsplash.com/photo-1613553474178-8d8dbe2e57f1" alt="Handbag">
          <div class="product-info">
            <h5>Velvet Handbag</h5>
            <p>Royal maroon bag with gold-plated chain strap.</p>
            <div class="price">₹3,499</div>
            <div class="action-buttons">
              <button class="btn-buy">Buy Now</button>
              <button class="btn-remove">Remove</button>
            </div>
          </div>
        </div>
      </div>

    </div>

    <p class="empty-message d-none" id="empty-msg">Your wishlist is empty ✨</p>
  </div>


@endsection

@push('sript')
    <script>
    $(document).ready(function() {
      // Remove item animation
      $('.btn-remove').click(function() {
        let card = $(this).closest('.col-md-4');
        card.fadeOut(400, function() {
          card.remove();
          if ($('#wishlist-container .col-md-4').length === 0) {
            $('#empty-msg').removeClass('d-none');
          }
        });
      });

      // Buy Now button (redirect demo)
      $('.btn-buy').click(function() {
        let productName = $(this).closest('.product-info').find('h5').text();
        alert('Redirecting to checkout for: ' + productName);
        // window.location.href = '/checkout?product=' + encodeURIComponent(productName);
      });
    });
  </script>
@endpush