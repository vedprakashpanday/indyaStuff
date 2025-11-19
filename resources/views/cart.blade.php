 @extends('common.masterlayout')
 
@push('link')
  
<!-- cart styling -->

  <style>
   
    .cart-container {
      background: #fdfbf9;
      backdrop-filter: blur(10px);
      border-radius: 20px;
      padding: 30px;
      box-shadow: 0 0 25px rgba(66, 63, 47, 0.3);
    }
    .cart-title {
      font-size: 2rem;
      font-weight: bold;
      color: #000;
      border-bottom: 2px solid #000;
      display: inline-block;
      padding-bottom: 5px;
    }
    .cart-item {
      border-bottom: 1px solid rgba(255, 255, 255, 0.1);
      padding: 15px 0;
      transition: all 0.3s ease;
    }
    .cart-item:hover {
      background: rgba(255, 215, 0, 0.05);
      border-radius: 15px;
    }
    .item-img {
      width: 100px;
      height: 100px;
      object-fit: fill;
      object-position: center;
      border-radius: 10px;
      border: 2px solid #FFD700;
    }
    .btn-royal {
      background: #FFD700;
      color: #000;
      border-radius: 30px;
      font-weight: bold;
      transition: all 0.3s ease;
    }
    .btn-royal:hover {
      background: #e6c200;
      transform: scale(1.05);
    }
    .summary-box {
      background-color:#fffaf2;
      border: 1px solid #FFD700;
      border-radius: 15px;
      padding: 20px;
    }
    .summary-box h5 {
      color: black;
    }
    .quantity-input {
  width: 65%;
    text-align: center;
    border: none;
    border-radius: 8px;
    background: #fdbe03cf;
    color: #000000;
    font-weight: 650;
    }
  </style>

@endpush


 @section('main')




 <section class="bg-white py-4">
 <div class="container my-5">
    <div class="cart-container">
      <h2 class="cart-title mb-4">🛒 Your Cart</h2>
       @php
    $ssproducts = session('products', []);
    // $ssproducts = array_slice($ssproducts, 0, 4);
@endphp

@forelse ($ssproducts as $item)
  <div class="cart-item row align-items-center text-dark d-none d-sm-none d-md-flex d-lg-flex d-xl-flex">
    <div class="col-md-2">
      <img src="{{asset('assets/images/product/thumb/'.$item['thumbnail'])}}" class="item-img">
    </div>

    <div class="col-md-4">
      <input type="hidden" class="pro-id" value="{{ $item['id'] }}">
      <h5 class="text-truncate">{{ $item['pro_name'] }}</h5>
      <p class="text-muted text-truncate">{{ $item['desc'] }}</p>
    </div>

    <div class="col-md-2">
      <input type="number" class="quantity-input form-control" value="{{ $item['qty'] }}" min="1">
      <input type="hidden" class="qty-id" value="{{ $item['id'] }}">
    </div>

    <div class="col-md-2">
      <h5>{{ $item['new_cost'] }}</h5>
    </div>

    <div class="col-md-2 text-end">
      <input type="hidden" class="remove-id" value="{{ $item['id'] }}" id="remove_id">
      <button class="btn btn-danger btn-sm remove-item">Remove</button>
    </div>
  </div>

<div class="d-flex d-sm-flex d-md-none d-lg-none d-xl-none rounded my-2 cart-items">
  <div class="left col-4 " >
    <img src="{{asset('assets/images/product/thumb/'.$item['thumbnail'])}}" class="img-fluid rounded-start h-100" style="">
  </div>
  <div class="right border rounded-end col-8 px-2 py-2">
    <div class="col-md-2 mb-2">
       <h5 class="text-truncate">{{ $item['pro_name'] }}</h5>
      <p class="text-muted text-truncate">{{ $item['desc'] }}</p>
    </div>
    <div class="col-md-2 mb-2">
       <input type="number" class="quantity-input w-25" value="{{ $item['qty'] }}" min="1">
      <input type="hidden" class="qty-id" value="{{ $item['id'] }}">
    </div>
    <div class="col-md-2 mb-2">  <h5>{{ $item['new_cost'] }}</h5></div>
    <div class="col-md-2">
      <input type="hidden" class="remove-id" value="{{ $item['id'] }}" id="remove_id">
      <button class="btn btn-danger btn-sm remove-items">Remove</button>
    </div>
  </div>
  </div>
@empty
  {{ view('emptycart') }}
@endforelse
      

      <!-- Summary -->
      <div class="row mt-4">
        <div class="col-md-6"></div>
        <div class="col-md-6">
          <div class="summary-box text-dark">
            <h5>Order Summary</h5>
            <div class="d-flex justify-content-between">
              <span>Subtotal</span>
              <span id="subtotal">₹6100</span>
            </div>
            <div class="d-flex justify-content-between">
              <span>Shipping</span>
              <span>$100</span>
            </div>
            <hr>
            <div class="d-flex justify-content-between fw-bold">
              <span>Total</span>
              <span id="total">₹6200</span>
            </div>
            @if(session()->has('name'))
              <a class="btn btn-royal w-100 mt-3" href="/checkout">Proceed to Checkout</a>
              @else
              <a class="btn btn-royal w-100 mt-3" href="/login">Login to Checkout</a>
            @endisset

            
          </div>
        </div>
      </div>
    </div>
  </div>
  </section>
@endsection


   @push('script')
     <script>
    $(document).ready(function(){
      function updateSummary(){
    let subtotal = 0;


    if (!$('.cart-items').hasClass('d-md-none ') || !$('.cart-items').hasClass('d-lg-none')|| !$('.cart-items').hasClass('d-xl-none')) {
    $(".cart-items").each(function(){
        let price = parseInt($(this).find("h5").last().text().replace("$","")) || 0;
        let qty = parseInt($(this).find(".quantity-input").val()) || 0;
        subtotal += price * qty;
    });
} 
  if (
  !$('.cart-item').hasClass('d-none') ||
  !$('.cart-item').hasClass('d-sm-none')
) {
    $(".cart-item").each(function(){
        let price = parseInt($(this).find("h5").last().text().replace("$","")) || 0;
        let qty = parseInt($(this).find(".quantity-input").val()) || 0;
        subtotal += price * qty;
    });
}

    let total = subtotal + 100;

    $("#subtotal").text("$" + subtotal);
    $("#total").text("$" + total);

    // Send total to Laravel session via AJAX
    $.ajax({
        url: "{{ route('cart.updateTotal') }}",  // Route to update session
        method: "POST",
        data: {
            _token: "{{ csrf_token() }}",
            total: total
        },
        success: function(res){
            // if(res.success){
            //     console.log("Total updated in session:", total);
            // }
        }
    });
}

// Trigger summary update on quantity change
$(".quantity-input").on("change", function(){
   
    var qty=$(this).closest('.cart-item').find('.quantity-input').val();
    let id = $(this).closest('.cart-item').find('.qty-id').val();
    // console.log(qty);
    // console.log(id);
    
           $.ajax({
        url: "{{ route('cart.updateqty') }}",  // Route to update session
        method: "POST",
        data: {
            _token: "{{ csrf_token() }}",
            qty: qty,
            id:id
        },
        success: function(res){
            if(res.success){
                console.log("Total updated in session:", res.qty);
                console.log("Total updated in session:", res);
                
            }
        }
    });
    //  location.reload();
     updateSummary();
});

     $(document).on("click", ".remove-item", function() {
    var $btn = $(this); // ✅ Store the clicked element
    var $cartItem = $btn.closest(".cart-item");
    // var $cartItems = $btn.closest(".cart-items");
    var id = $cartItem.find("#remove_id").val(); // ✅ safer way
    //  var id = $cartItems.find("#remove_id").val(); // ✅ safer way

    // Optional fadeout animation
    $cartItem.fadeOut(300);

    $.ajax({
        url: "{{ route('cart.updateitem') }}",
        method: "POST",
        data: {
            _token: "{{ csrf_token() }}",
            id: id
        },
        success: function(res) {
            if (res.success) {
                // console.log("Removed:", res.removed_id);
                // console.log("Remaining:", res.remaining);

                // ✅ Remove the element after server confirms
                $cartItem.remove();

                // ✅ Update total or summary display
                updateSummary();
                location.reload();
            }
        },
        error: function(err) {
            console.error("Remove failed:", err);
            $cartItem.show(); // rollback if needed
        }
    });
});


     $(document).on("click", ".remove-items", function() {
    var $btn = $(this); // ✅ Store the clicked element
    var $cartItem = $btn.closest(".cart-items");
    // var $cartItems = $btn.closest(".cart-items");
    var id = $cartItem.find("#remove_id").val(); // ✅ safer way
    //  var id = $cartItems.find("#remove_id").val(); // ✅ safer way

    // Optional fadeout animation
    $cartItem.fadeOut(300);

    $.ajax({
        url: "{{ route('cart.updateitem') }}",
        method: "POST",
        data: {
            _token: "{{ csrf_token() }}",
            id: id
        },
        success: function(res) {
            if (res.success) {
                // console.log("Removed:", res.removed_id);
                // console.log("Remaining:", res.remaining);

                // ✅ Remove the element after server confirms
                $cartItem.remove();

                // ✅ Update total or summary display
                updateSummary();
                location.reload();
            }
        },
        error: function(err) {
            console.error("Remove failed:", err);
            $cartItem.show(); // rollback if needed
        }
    });
});





      updateSummary();
    });
  </script>
   @endpush
  
    
