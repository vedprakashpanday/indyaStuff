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
    .product-card {
      background: #faf6f0;
      border-radius: 20px;
      box-shadow: 0px 8px 20px rgba(0,0,0,0.1);
      overflow: hidden;
    }
    .product-image {
      height: 100%;
      object-fit: cover;
      border-radius: 10px 10px 10px 10px;
      transition: transform 0.4s ease;
    }
    .product-image:hover {
      transform: scale(1.02);
    }
    .thumbnail {
      cursor: pointer;
      border: 2px solid transparent;
      border-radius: 8px;
      transition: 0.3s;
    }
    .thumbnail:hover {
      border: 2px solid #d35400;
    }
    .price-tag {
      font-size: 1.5rem;
      color: #c0392b;
      font-weight: 600;
    }
    .btn-buy {
      background: linear-gradient(135deg,#e67e22,#d35400);
      color: white;
      border-radius: 50px;
      padding: 10px 25px;
      transition: 0.3s;
    }
    .btn-buy:hover {
      background: linear-gradient(135deg,#d35400,#c0392b);
      transform: translateY(-2px);
    }
    .btn-cart {
      border: 2px solid #d35400;
      border-radius: 50px;
      padding: 10px 25px;
      color: #d35400;
      transition: 0.3s;
    }
    .btn-cart:hover {
      background: #d35400;
      color: white;
    }
    .badge-offer {
      background: #c0392b;
      color: white;
      font-size: 0.9rem;
      padding: 6px 12px;
      border-radius: 30px;
      position: absolute;
      top: 15px;
      left: 15px;
    }
  </style>
@endpush

@section('main')

   

  <!-- product details ends here -->

 
<section class="bg-white">

<div class="container py-5">
  @forelse ($details as $detail)
    
 
  <div class="row g-4 align-items-center product-card">
    
    <!-- Product Image with Thumbnails -->
    <div class="col-md-6 position-relative">
      <span class="badge-offer">20% OFF</span>
      <img id="mainImage" src="{{asset('assets/images/product/thumb/'.$detail->thumbnail )}}" alt="Elegant Saree" class="w-100 product-image mb-3">

      <!-- Thumbnails -->
      <div class="d-flex gap-3 overflow-x-auto">

        @php
        $images = json_decode($detail->images);
        @endphp

        @foreach ($images as $image)
          
        
        <img src="{{asset('assets/images/product/images/'.$image )}}" class="thumbnail" width="80" onclick="changeImage(this)">

        @endforeach
       
      </div>
    </div>

    <!-- Product Details -->
    <div class="col-md-6 p-5 d-flex flex-column justify-content-between">
      <div class="top">
      <h2 class="fw-bold">{{ $detail->pro_name }}</h2>
</div>
    @php
    // Clean unwanted quotes
    $cleanDesc = str_replace('"""', '', $detail->desc);

    // Split text before 'Product Details'
    $split = preg_split('/Product\s+Details:/i', $cleanDesc, 2);

    // Short part before Product Details
    $shortDesc = trim($split[0]);

    // Full description with Product Details in bold
    $fullDesc = isset($split[1])
        ? $split[0] . ' <strong>Product Details:</strong> ' . $split[1]
        : $cleanDesc;
@endphp

<div class="product-description">
    <p class="text-muted">{{ Str::limit($shortDesc, 200) }}...</p>

    <!-- Show More button -->
    <button type="button" 
            class="btn btn-link p-0 text-decoration-none text-primary"
            data-bs-toggle="modal" 
            data-bs-target="#descModal{{ $detail->id }}">
        Show more
    </button>
</div>

<!-- Bootstrap Modal -->
<div class="modal fade" id="descModal{{ $detail->id }}" tabindex="-1" aria-labelledby="descModalLabel{{ $detail->id }}" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-scrollable">  <!-- scrollable modal -->
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="descModalLabel{{ $detail->id }}">
          {{ $detail->pro_name }} – Full Description
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body" style="max-height:70vh; overflow-y:auto;">
        <p class="text-muted">{!! nl2br($fullDesc) !!}</p>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>


      {{-- <p class="text-muted">{{ $detail->desc }}</p> --}}
      
      <div class="d-flex align-items-center mb-3">
        <span class="price-tag me-3">${{$detail->new_cost}}</span>
        <del class="text-muted">${{$detail->old_cost}}</del>
      </div>

      <p><strong>Color:</strong> {{$detail->color}}</p>
      <p><strong>Material:</strong> {{$detail->material}}</p>
      <p><strong>Length:</strong> {{$detail->measurement}} Meters</p>
      <p><strong>Blouse:</strong> {{$detail->blouse_piece}} </p>

      <div class="d-flex gap-3 mt-4">
        {{-- <input type="hidden" name="wishval" class="wishval" value="{{ $newa->id }}"> --}}
        <button class="btn btn-buy" data-id="{{ $detail->id }}">Buy Now</button>
        <button class="btn btn-cart addcartbtn" data-id="{{ $detail->id }}"> Add to Cart</button>
        <button class="btn btn-cart" data-id="{{ $detail->id }}" id="wishbtn">Wishlist</button>
      
      </div>

      <hr class="my-4">
      
      <h6>Highlights</h6>
      <ul>
        <li>Free shipping across India</li>
        <li>Cash on Delivery available</li>
        <li>7-day easy return policy</li>
      </ul>
    </div>
  </div>

   @empty
    
  @endforelse

  <!-- Similar Products Section -->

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
        
        <h3 class="text-center pb-5" style="color: #9d8560;font-family: Playfair Display, serif;">Recently Viewed Items</h3>

        <div class="d-flex gap-3 overflow-auto pb-2">
          @foreach ($validViews as $rview)
            <div class="border rounded p-3" style="max-width:220px; background-color:#fffaf2;">
              <div class="rounded mb-3 overflow-hidden "
                   style="height:150px; background:url('{{ asset("assets/images/product/thumb/".$rview->thumbnail) }}') center/contain no-repeat;">
              </div>
              <div class="fw-semibold text-truncate">{{ $rview->pro_name }}</div>
              <div class="text-muted small">{{ $rview->material }}, ${{ $rview->new_cost }}</div>
            </div>
          @endforeach
        </div>
      </div>
    </section>
  @else
   
  @endif
@endif




<!-- Recent view products ends here -->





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
            <div class="border rounded p-3" style="max-width:220px; background-color:#fffaf2;">
              <div class="rounded mb-3 overflow-hidden "
                   style="height:150px; background:url('{{ asset("assets/images/product/thumb/".$rview->thumbnail) }}') center/contain no-repeat;">
              </div>
              <div class="fw-semibold text-truncate">{{ $rview->pro_name }}</div>
              <div class="text-muted small">{{ $rview->material }}, ${{ $rview->new_cost }}</div>
            </div>
          @endforeach
        </div>
      </div>
    </section>
  @else
   
  @endif
@endif

<!-- related search ends here -->


</section>

@push('script')

<script>
  $(document).on('click', '.btn-buy', function (e) {
    e.preventDefault();
    let productId = $(this).data('id');
console.log(productId);

    $.ajax({
        url: '/pcart/buy/' + productId,
        method: 'GET',
        success: function (response) {           
            // console.log(response);
                if (response.status === 'success') {
                // showToast(response.message, 'success');
                // console.log(response.name);
                
                // redirect after short delay
                setTimeout(() => {
                    window.location.href = '/cart';
                }, 1000);
            
        }
        // else{
        //   showToast('Login to CheckOut', 'error');
        //     setTimeout(() => {
        //             window.location.href = '/login';
        //         }, 1000);
        // }
      },
        error: function () {
           showToast('Error adding item!', 'error');
        }
    });
});


</script>
  <script>
$(document).on('click', '#wishbtn', function() {
  var btn = $(this);
  var val = btn.data('id');
console.log(val);

  $.ajax({
    url: '/wish/' + val,
    type: 'GET',
    data: { id: val },
    success: function(response) {
      // console.log(response);

      if (response.success) {
        // ✅ Change icon dynamically
        // btn.find('img').attr('src', '/assets/images/bookmark.png').attr('width', '32');
        // btn.attr('id', 'wishbtnr');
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
        var toast = new bootstrap.Toast(toastEl, { delay: 3000 });
        toast.show();
      }
    },
    error: function(xhr, status, error) {
      console.error('AJAX Error:', error);
    }
  });
});
</script>
@endpush
@endsection