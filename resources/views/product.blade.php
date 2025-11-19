@extends('common.masterlayout')

@push('link')
  <style>
    /* Mobile View Fix */
@media (max-width: 576px) {
    .custom-pagination .pagination {
        width: 100%;
        display: flex;
        justify-content: space-between; /* left & right */
    }

    .custom-pagination .page-item {
        margin: 0 !important;
    }
}


    @media (min-width: 578px)
    {
.pheight{
  height: 100%;
}
    }
  </style>

  <style>
/* filter */
.filter-section {
  transition: all 0.3s ease;
}

.filter-section:hover {
  box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
}

.color-btn {
  width: 28px;
  height: 28px;
  border-radius: 50%;
  border: 2px solid #e0e0e0;
  cursor: pointer;
  transition: transform 0.2s ease, border-color 0.2s ease;
}

.color-btn:hover {
  transform: scale(1.1);
  border-color: #000;
}

.color-btn.active {
  border-color: #000;
  transform: scale(1.15);
}

@media (max-width: 768px) {
  .filter-section {
    padding: 1.5rem;
  }
}

  .elegant-placeholder {
  position: relative;
  padding: 100px 20px;
  background: #fdfbf9; /* Matches your site */
  text-align: center;
  overflow: hidden;
}

.golden-wave {
  position: absolute;
  top: 0;
  left: -10%;
  width: 120%;
  height: 180px;
  background: linear-gradient(135deg, rgba(210,170,100,0.15), rgba(255,255,255,0));
  border-bottom-left-radius: 50%;
  border-bottom-right-radius: 50%;
  transform: translateY(-50px);
  animation: waveGlow 6s ease-in-out infinite alternate;
}

.placeholder-content {
  position: relative;
  z-index: 2;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
}

.placeholder-graphic img {
  width: 160px;
  opacity: 0.9;
  animation: floaty 4s ease-in-out infinite;
  filter: drop-shadow(0px 8px 15px rgba(190,150,100,0.2));
}

.placeholder-title {
  font-family: 'Playfair Display', serif;
  font-size: 2rem;
  color: #4b3b2f;
  margin-top: 30px;
  letter-spacing: 1px;
}

.placeholder-desc {
  font-family: 'Poppins', sans-serif;
  font-size: 1rem;
  color: #7a6450;
  margin: 15px 0 25px;
  line-height: 1.6;
}

.explore-btn {
  background: linear-gradient(135deg, #d8a35c, #b98a46);
  border: none;
  color: #fff;
  padding: 12px 35px;
  border-radius: 50px;
  font-family: 'Poppins', sans-serif;
  font-weight: 500;
  font-size: 1rem;
  cursor: pointer;
  transition: all 0.3s ease;
  box-shadow: 0 6px 20px rgba(183,139,75,0.25);
}

.explore-btn:hover {
  transform: translateY(-3px);
  box-shadow: 0 10px 25px rgba(183,139,75,0.35);
}

/* Animations */
@keyframes floaty {
  0%, 100% { transform: translateY(0); }
  50% { transform: translateY(-8px); }
}

@keyframes waveGlow {
  0% { opacity: 0.6; transform: translateY(-50px) scale(1); }
  100% { opacity: 1; transform: translateY(-60px) scale(1.05); }
}

/* Responsive */
@media (max-width: 600px) {
  .placeholder-title {
    font-size: 1.5rem;
  }
  .placeholder-graphic img {
    width: 130px;
  }
}

</style>

@endpush


@section('main')


<section class="bg-white">
<div class="container-fluid py-5">
  <div class="row g-4">
    
    <!-- Desktop Filters Sidebar -->
    <!-- Filter Sidebar -->
<div class="d-none  d-lg-block d-xl-block d-xxl-block col-lg-3 col-md-4 mb-4">
  <div class="filter-section p-4 shadow-lg rounded-4 bg-white border-0">
    <h4 class="fw-bold mb-4 text-dark border-bottom pb-2">Filters</h4>

    <!-- Category -->
    <div class="mb-4">
      <h6 class="fw-semibold text-secondary mb-3">Category</h6>
      <div class="form-check">
        <input class="form-check-input" type="checkbox" id="cat1" value="Tussar Silk">
        <label class="form-check-label" for="cat1">Tussar Silk</label>
      </div>
      <div class="form-check">
        <input class="form-check-input" type="checkbox" id="cat2" value="Silk">
        <label class="form-check-label" for="cat2">Silk</label>
      </div>
      <div class="form-check">
        <input class="form-check-input" type="checkbox" id="cat3" value="Linen">
        <label class="form-check-label" for="cat3">Linen</label>
      </div>
      <div class="form-check">
        <input class="form-check-input" type="checkbox" id="cat4" value="Cotton">
        <label class="form-check-label" for="cat4">Cotton</label>
      </div>
    </div>

    <!-- Price -->
    <div class="mb-4">
  <h6 class="fw-semibold text-secondary mb-3">Price Range</h6>

  <div class="d-flex align-items-center justify-content-between mb-2">
    <span class="small text-muted">₹50000</span>
    <span id="priceValue" class="fw-bold text-dark">₹500000</span>
    <span class="small text-muted">₹10,00000+</span>
  </div>

  <input type="range" 
         class="form-range" 
         id="priceRange" 
         min="500" 
         max="10000" 
         step="500" 
         value="5000">
</div>

    <!-- Color -->
    <div class="mb-4">
      <h6 class="fw-semibold text-secondary mb-3">Color</h6>
      <div class="d-flex flex-wrap gap-2">
         @foreach ($new as $newa)
            <button type="button" class="color-btn" style="background-color:{{ $newa->color }}" title="{{ $newa->color }}" value="{{ $newa->color }}"></button>
        @endforeach
        {{-- <button type="button" class="color-btn" style="background-color:#198754" title="Green"></button>
        <button type="button" class="color-btn" style="background-color:#ffc107" title="Yellow"></button>
        <button type="button" class="color-btn" style="background-color:#0d6efd" title="Blue"></button>
        <button type="button" class="color-btn" style="background-color:#6f42c1" title="Purple"></button> --}}
      </div>
    </div>

    <button class="btn btn-dark w-100 rounded-3 py-2 fw-semibold apply">Apply Filters</button>
  </div>
</div>


    <!-- Product Gallery -->
    <div class="col-md-12 col-sm-12 col-lg-9 col-xl-9 col-xxl-9">

      <!-- Mobile Filter Button -->
      

      <!-- Top bar -->
      <div class="d-flex justify-content-between align-items-center mb-4 gap-3">
         <div class="col-2 d-flex d-sm-flex d-md-flex d-lg-none d-xl-none align-items-center">
         <button class="btn btn-outline-dark " data-bs-toggle="offcanvas" data-bs-target="#filterCanvas">
  Filters
</button>

<div class="offcanvas offcanvas-start" tabindex="-1" id="filterCanvas">
  <div class="offcanvas-header">
    <h5 class="offcanvas-title">Filters</h5>
    <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
  </div>
  <div class="offcanvas-body">
    <div class="col-lg-3 col-md-4 mb-4">
  <div class="filter-section p-4 shadow-lg rounded-4 bg-white border-0">
    <h4 class="fw-bold mb-4 text-dark border-bottom pb-2">Filters</h4>

    <!-- Category -->
    <div class="mb-4">
      <h6 class="fw-semibold text-secondary mb-3">Category</h6>
      <div class="form-check">
        <input class="form-check-input" type="checkbox" id="Tussar">
        <label class="form-check-label" for="Tussar">Tussar Silk</label>
      </div>
      <div class="form-check">
        <input class="form-check-input" type="checkbox" id="Silk">
        <label class="form-check-label" for="Silk">Silk</label>
      </div>
      <div class="form-check">
        <input class="form-check-input" type="checkbox" id="Linen">
        <label class="form-check-label" for="Linen">Linen</label>
      </div>
      <div class="form-check">
        <input class="form-check-input" type="checkbox" id="Cotton">
        <label class="form-check-label" for="Cotton">Cotton</label>
      </div>
    </div>

    <!-- Price -->
    <div class="mb-4">
  <h6 class="fw-semibold text-secondary mb-3">Price Range</h6>

  <div class="d-flex align-items-center justify-content-between mb-2">
    <span class="small text-muted">₹50000</span>
    <span id="priceValue1" class="fw-bold text-dark">₹500000</span>
    <span class="small text-muted">₹10,00000+</span>
  </div>

  <input type="range" 
         class="form-range" 
         id="priceRange1" 
         min="50000" 
         max="1000000" 
         step="50000" 
         value="500000">
</div>

    <!-- Color -->
    <div class="mb-4">
      <h6 class="fw-semibold text-secondary mb-3">Color</h6>
      <div class="d-flex flex-wrap gap-2">
        @foreach ($new as $newa)
            <button type="button" class="color-btn" style="background-color:#dc3545" title="{{ $newa->color }}"></button>
        @endforeach
        
        {{-- <button type="button" class="color-btn" style="background-color:#198754" title="Green"></button>
        <button type="button" class="color-btn" style="background-color:#ffc107" title="Yellow"></button>
        <button type="button" class="color-btn" style="background-color:#0d6efd" title="Blue"></button>
        <button type="button" class="color-btn" style="background-color:#6f42c1" title="Purple"></button> --}}
      </div>
    </div>

    <button class="btn btn-dark w-100 rounded-3 py-2 fw-semibold">Apply Filters</button>
  </div>
</div>
  </div>
</div>
        </div>
        {{-- <div class="col-5 col-sm-3 col-md-3 col-lg-3 col-xl-3">
          <input type="text" class="form-control" placeholder="Search products...">
        </div> --}}
        <div class="col-4 col-sm-2 col-md-2 col-lg-2 col-xl-2">
          <select class="form-select">
            <option>Sort <i class="fa-solid fa-up-down fs-1"></i></option>
            <option>Sort by Price (Low to High)</option>
            <option>Sort by Price (High to Low)</option>
          </select>
        </div>
      </div>
  
      <!-- Products Grid -->
   <div class="row g-4">
      <!-- Example Card -->
      
        @forelse ($new as $newa)
          
       <div class="col-6 col-sm-6 col-lg-3 d-block d-sm-block d-md-flex d-lg-flex d-xl-flex align-items-center gap-3 ">
        <div class="card h-100 border shadow-sm overflow-hidden mb-3 itemr" style="background-color:#fffaf2;">
          <a href='/product/{{ $newa->id }}' class="text-decoration-none text-dark view overflow-hidden">
            <span class="view_id d-none">{{ $newa->id }}</span>
          <div class="position-relative overflow-hidden" 
     style="width:100%; height:100%; background:#f8f8f8;">

    <img src="{{ asset('assets/images/product/thumb/'.$newa->thumbnail) }}" 
         class="card-img-top gallery-img" 
         alt="art"
         style="width:100%; height:100%; object-fit:cover;">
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
                <button class="text-decoration-none p-0 btn" id="wishbtn">
                  <input type="hidden" name="wishval" class="wishval" value="{{ $newa->id }}">
                  <img src="{{ asset('assets/images/wishlist.png') }}" alt="" width="25">
                </button>
              @endif
                 <button class="addcartbtn btn p-0 pb-2" data-id="{{ $newa->id }}"><img src="{{asset('assets/images/shopping-cart.png')}}" alt="" width="40"></button>
                
              </div>
            </div>
          </div>
        </div>
</div>
         @empty
          <section class="elegant-placeholder">
  <div class="golden-wave"></div>
  
  <div class="placeholder-content">
    <div class="placeholder-graphic">
      <img src="{{ asset('assets/images/logo.png') }}" alt="Elegant Illustration">
    </div>
    <h2 class="placeholder-title">Something Beautiful is Blooming</h2>
    <p class="placeholder-desc">
      Our artisans are preparing exquisite creations.<br>
      Please check back soon for the next elegant collection.
    </p>
    <button class="explore-btn"><a href="/" class="text-decoration-none text-white"> Explore Other Collections</a></button>
  </div>
</section>


        @endforelse



      
      <!-- Repeat more cards... -->
    </div>

      <!-- Pagination -->
      {{-- <nav aria-label="Page navigation" class="mt-5">
        <ul class="pagination justify-content-center">
          <li class="page-item disabled"><a class="page-link" href="#">«</a></li>
          <li class="page-item active"><a class="page-link" href="#">1</a></li>
          <li class="page-item"><a class="page-link" href="#">2</a></li>
          <li class="page-item"><a class="page-link" href="#">3</a></li>
          <li class="page-item"><a class="page-link" href="#">»</a></li>
        </ul>
      </nav> --}}
      <div class="w-100 py-5 my-5 px-5 custom-pagination">
{{ $new->links('pagination::bootstrap-5') }}
      </div>
      


       <!-- Recent view products -->
@if (session('id')|| session('t_id'))
  

<section id="artists" class="py-3" style="background-color:#ffffff;">
 
    <h3 class="fs-4 fw-bold mb-4">Recently View</h3>

    <div class="d-flex gap-3 overflow-auto pb-2">
      <!-- Artist Card 1 -->
      @forelse ($rviews as $rview)
        
      
      <div class="border rounded  p-3" style="max-width:220px; background-color:#fffaf2;">
        <div class="rounded mb-3 overflow-hidden" style="height:150px; background:url('{{ asset("assets/images/product/thumb/".$rview->thumbnail) }}') center/contain;"></div>
        <div class="fw-semibold text-truncate">{{$rview->pro_name}}</div>
        <div class="text-muted small">{{$rview->material}},${{$rview->new_cost}}</div>
      </div>

      @empty
        
      @endforelse

     
  </div>
</section>
@endif

<!-- Recent view products ends here -->
    </div>


   
  </div>
</div>
</section>

<!-- Mobile Filter Modal -->
{{-- <div class="modal fade" id="filterModal" tabindex="-1" aria-labelledby="filterModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title fw-bold" id="filterModalLabel">Filters</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <h6>Category</h6>
          <div>
            <input type="checkbox" id="m-cat1"> <label for="m-cat1">Banarasi</label><br>
            <input type="checkbox" id="m-cat2"> <label for="m-cat2">Silk</label><br>
            <input type="checkbox" id="m-cat3"> <label for="m-cat3">Cotton</label>
          </div>
        </div>

        <div class="mb-3">
          <h6>Price Range</h6>
          <input type="range" class="form-range" min="500" max="10000" step="500">
        </div>

        <div class="mb-3">
          <h6>Color</h6>
          <span class="badge rounded-pill bg-danger">Red</span>
          <span class="badge rounded-pill bg-success">Green</span>
          <span class="badge rounded-pill bg-primary">Blue</span>
          <span class="badge rounded-pill bg-dark">Black</span>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary w-100" data-bs-dismiss="modal">Apply Filters</button>
      </div>
    </div>
  </div>
</div> --}}

@endsection




@push('script')
  <script>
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



<script>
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
          var toast = new bootstrap.Toast(toastEl);
          toast.show();
        }
      }
    }
  });
});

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

$(document).ready(function() {
  $('#priceRange').on('input change', function() {
    let val = $(this).val();
    $('#priceValue').text('$' + val);
  });

   $('#priceRange1').on('input change', function() {
    let val = $(this).val();
    $('#priceValue1').text('$' + val);
  });
});

$(document).on("click",".apply",function(){
 let selected = [];
$('.form-check-input:checked').each(function() {
    selected.push($(this).val());
});
const price= $('#priceValue').text();
  

})
</script>
@endpush



