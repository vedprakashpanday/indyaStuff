@extends('common.masterlayout')


@push('link')
  <!-- checkout styling -->
<meta name="csrf-token" content="{{ csrf_token() }}">
 <style>
    .checkout-container {
      max-width: 1200px;
      margin: 40px auto;
      background: #fdfbf9;
      border-radius: 20px;
      padding: 30px;
      backdrop-filter: blur(10px);
      box-shadow: 0 0 25px black;
      overflow: hidden;
    }

    .stepper {
      display: flex;
      justify-content: space-between;
      margin-bottom: 40px;
      position: relative;
    }

    .stepper::before {
      content: "";
      position: absolute;
      top: 50%;
      left: 5%;
      width: 90%;
      height: 3px;
      background: rgba(255, 215, 0, 0.3);
      z-index: 1;
    }

    .step {
      z-index: 2;
      width: 50px;
      height: 50px;
      background: #fcfcfcff;
      border: 2px solid gold;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: bold;
      transition: 0.3s;
    }

    .step.active {
      background: gold;
      color: black;
      box-shadow: 0 0 15px gold;
    }

    .step-content {
      display: none;
      animation: fadeSlide 0.6s ease-in-out;
    }

    .step-content.active {
      display: block;
    }

    @keyframes fadeSlide {
      from { opacity: 0; transform: translateX(50px); }
      to { opacity: 1; transform: translateX(0); }
    }

    .card-custom {
      background: rgba(255, 255, 255, 0.07);
      border: 1px solid rgba(255, 215, 0, 0.4);
      border-radius: 15px;
      padding: 20px;
      margin-bottom: 20px;
      transition: 0.3s;
    }

    .card-custom:hover {
      transform: translateY(-5px);
      box-shadow: 0 0 15px rgba(255, 215, 0, 0.6);
    }

    .btn-golden {
      background: gold;
      color: black;
      font-weight: bold;
      border-radius: 30px;
      padding: 12px 30px;
      transition: 0.3s;
    }

    .btn-golden:hover {
      background: #ffcc00;
      box-shadow: 0 0 15px gold;
    }

    .order-summary {
      border-left: 2px solid rgba(255, 215, 0, 0.4);
      padding-left: 25px;
    }

    .payment-option {
      cursor: pointer;
      padding: 15px;
      border-radius: 10px;
      margin-bottom: 10px;
      border: 1px solid rgba(255, 215, 0, 0.5);
    }

    .payment-option.active {
      background: gold;
      color: black;
      font-weight: bold;
      box-shadow: 0 0 10px gold;
    }
  </style>

@endpush



@section('main')
<section class="bg-white py-4">
<div class="checkout-container container">
  
  <!-- Stepper -->
  <div class="stepper mb-5">
    <div class="step active" data-step="1">1</div>
    <div class="step" data-step="2">2</div>
    <div class="step" data-step="3">3</div>
    <div class="step" data-step="4">4</div>
  </div>

  <div class="row">
    <!-- Left Section -->
    <div class="col-md-8">
@php
 $products1 = session('products', []);
$products2 = session('product', []);

// Step 1️⃣: Merge both arrays
$merged = array_merge($products1, $products2);

// Step 2️⃣: Combine quantities for same product IDs
$combined = [];

foreach ($merged as $item) {
    $item = (array) $item; // ensure array type

    if (isset($combined[$item['id']])) {
        // If product already exists, increase qty
        $combined[$item['id']]['qty'] += $item['qty'] ?? 1;
    } else {
        // Otherwise, add it as new entry
        $combined[$item['id']] = $item;
    }
}

// Step 3️⃣: Reindex array for easy looping
$ssproducts = array_values($combined);
@endphp
      <!-- Step 1: Cart -->
      <div class="step-content active" id="step-1">
        <div class="card-custom p_det">
          <h5>Your Cart</h5>
          @forelse ($ssproducts as $item)
         
          <p>
            
            <img src="{{ asset('assets/images/product/thumb/'.$item['thumbnail']) }}" alt="" width="50" class="rounded"> 
            <span class="text-truncate d-inline-block" style="max-width: 60%; vertical-align: middle;">{{$item['pro_name']}}</span> - 
            <b>${{$item['new_cost']}}</b> - 
            <b>
              <span class="d-none pro_ids">{{$item['id']}}</span>
              <i class="qty">{{$item['qty']}}x</i>
            </b>-
            <b>${{$item['new_cost']*$item['qty']}}</b>
          </p>

    
          
          <hr>
           @empty
              <p>No products in session.</p>
          @endforelse
          <p class="fw-bold">Total: $<span id="total_amt">{{session('cart_total')}}</span></p>
         
        </div>
        <button class="btn btn-golden next-step float-end">Next →</button>
      </div>

      <!-- Step 2: Address -->
<!-- Step 2: Address -->
<div class="step-content" id="step-2">
  <div class="card-custom">
    <h5>Shipping Address</h5>

    <!-- Radio buttons -->
    <div class="mb-3">
      <label><input type="radio" name="addressOption" value="new" checked> Enter New Address</label>
      <label class="ms-3"><input type="radio" name="addressOption" value="same"> Same as Permanent Address</label>
    </div>

    <form id="shippingForm">
      <div class="mb-3">
        <input type="text" id="ship_name" class="form-control" placeholder="Full Name" required>
      </div>
      <div class="mb-3">
        <input type="text" id="ship_address" class="form-control" placeholder="Address Line" required>
      </div>
      <div class="mb-3">
        <input type="number" id="ship_mobile" class="form-control" placeholder="Phone Number" required>
      </div>
      <div class="mb-3 d-flex gap-2">
        <input type="text" id="ship_city" class="form-control" placeholder="City" required>
        <input type="text" id="ship_pincode" class="form-control" placeholder="Pincode" required>
      </div>
    </form>
  </div>

  <button class="btn btn-secondary prev-step">← Back</button>
  <button class="btn btn-golden next-step float-end">Next →</button>
</div>



      <!-- Step 3: Payment -->
      <div class="step-content" id="step-3">
        <div class="card-custom">
          <h5>Payment Method</h5>
          {{-- <div class="payment-option" data-method="Credit Card">💳 Credit Card</div> --}}
          {{-- <div class="payment-option" data-method="cod"><i class="fa-solid fa-sack-dollar"></i> Cash On Delivery</div> --}}
          <div class="payment-option active" data-method="UPI">📱 UPI</div>
        </div>
        <button class="btn btn-secondary prev-step">← Back</button>
        <button class="btn btn-golden next-step float-end" id="rzp-button1">Next →</button>
      </div>

      <!-- Step 4: Confirmation -->
      <div class="step-content" id="step-4">
        <div class="card-custom text-center">
          <h5>🎉 Order Confirmed!</h5>
          <p>Thank you for shopping with us. Your royal package is on its way 👑</p>
        </div>
        <button class="btn btn-secondary prev-step">← Back</button>
        <button class="btn btn-golden float-end">Finish</button>
      </div>
    </div>

    <!-- Right Section -->
    <div class="col-md-4 order-summary">
      <h5>Order Summary</h5>
      @forelse ($ssproducts as $item)
      <div class="d-flex justify-content-between">
        <span class="text-truncate d-inline-block" style="max-width: 80%; vertical-align: middle;">{{$item['pro_name']}}</span><span>${{$item['new_cost']}}</span>
      </div>
      @empty
              <p>No products in session.</p>
          @endforelse
    
      <hr>
      <div class="d-flex justify-content-between fw-bold">
        <span>Total</span><span>${{session('cart_total')}}</span>
      </div>
    </div>
  </div>
</div>
</section>


@endsection

@push('script')

 <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
let currentStep = 1;

function showStep(step) {
  $(".step-content").removeClass("active");
  $("#step-" + step).addClass("active");

  $(".step").removeClass("active");
  $(".step[data-step='" + step + "']").addClass("active");
}

$(".next-step").click(function(){
  // 🧠 Step 1 → Validate address
  if (currentStep === 2) {
    let name=$("#ship_name").val().trim();
    let mobile=$("#ship_mobile").val().trim();
    let address = $("#ship_address").val().trim();
    let city = $("#ship_city").val().trim();
    let pincode = $("#ship_pincode").val().trim();

    if (address === "" || city === "" || pincode === "" || name === "" || mobile === "") {
      // alert("Please fill in all details!");
      showToast("Please fill in all details!", 'error');
      return; // stop here
    }
  }

  // 🧠 Step 3 (payment) → wait for Razorpay success before moving to 4
  if (currentStep === 3) {
    // alert("Please complete the payment first!");
    return; // stop here until payment succeeds
  }

  // move forward only if valid
  if(currentStep < 4) {
    currentStep++;
    showStep(currentStep);
  }
});

$(".prev-step").click(function(){
  if(currentStep > 1) {
    currentStep--;
    showStep(currentStep);
  }
});

$(".payment-option").click(function(){
  $(".payment-option").removeClass("active");
  $(this).addClass("active");
});
</script>

<script>
  $(document).ready(function(){







    $("input[name='addressOption']").on('change', function(){
      if ($(this).val() === 'same') {

        var mobile="{{ session('id') ?? '' }}";
        // console.log(mobile);
        
        $.ajax(
          {
           url: "{{ route('cart.updateadd') }}",  // Route to update session
        method: "POST",
        data: {
            _token: "{{ csrf_token() }}",
            mobile: mobile
        },
        success: function(res){
            if(res.success){
                // console.log("Total updated in session:", res.user);
          $("#ship_name").val(res.user.name);
        $("#ship_address").val(res.user.Address);
        $("#ship_mobile").val(res.user.mobile);
        $("#ship_city").val(res.user.city);
        $("#ship_pincode").val(res.user.pincode);
            }


          }
        }
        );
       
      } else {
        // Clear fields
        $("#shippingForm")[0].reset();
      }
    });
  });

   
</script>

<script src="https://www.paypal.com/sdk/js?client-id={{ config('paypal.sandbox.client_id') }}&currency=USD"></script>
<script>
$('#rzp-button1').on('click', function(e) {
    e.preventDefault();

    const amt = $("#total_amt").text();
    const csrfToken = $('meta[name="csrf-token"]').attr('content');
    let address = $("#ship_address").val().trim();
    
let quantities = [];

$('.qty').each(function() {
    // Remove 'x' at the end and trim spaces
    let qty = $(this).text().replace('x', '').trim();
    quantities.push(parseInt(qty));
});



   $.ajax({
        url: "{{ route('paypal.create') }}",
        type: "POST",
        data: { 
          amount: amt,
          qty:quantities,
               amount:amt,
                address:address

        },
        headers: { 'X-CSRF-TOKEN': csrfToken },
        success: function(res) {
            if (res && res.links) {
                // Find the approval URL
                const approvalUrl = res.links.find(link => link.rel === "approve");
                if (approvalUrl) {
                    // Redirect user to PayPal for approval
                    window.location.href = approvalUrl.href;
                } else {
                    alert("Approval URL not found.");
                }
            } else {
                alert("Unable to create PayPal order.");
            }
        },
        error: function(err) {
            console.error(err);
            alert("Error creating PayPal order.");
        }
    });
});
</script>
<script>
$(document).ready(function() {
    // If PayPal redirected back with ?token=...
    const urlParams = new URLSearchParams(window.location.search);
    const token = urlParams.get('token');

    if (token) {
        $.ajax({
            url: "{{ route('paypal.capture') }}",
            type: "GET",
            data: { 
              token: token,
               

             },
            success: function(res) {
                if (res.success) {
                    // ✅ Payment successful
                    currentStep = 4;
                    showStep(currentStep);
                    console.log(res);

                    // optional: clear the URL so ?token= is gone
                    window.history.replaceState({}, document.title, "{{ url()->current() }}");

                    setTimeout(() => {
                        window.location.href = '/';
                    }, 1000);
                } else {
                    alert(res.message || "Payment not completed!");
                }
            },
            error: function(err) {
                console.error(err);
                alert("Error capturing payment!");
            }
        });
    }
});
</script>
@endpush


{{-- $.ajax({
        url: '/create-order',
        type: 'POST',
        data: {
            amount: amt,
            _token: '{{ csrf_token() }}'
        },
        success: function(order) {
            var options = {
                "key": order.key,
                "amount": order.amount,
                "currency": "INR",
                "name": "Indyastuff Pvt Ltd",
                "description": "Order Payment",
                "order_id": order.id,
                "handler": function (response){
                    $.ajax({
                        url: '/verify-payment',
                        type: 'POST',
                        data: {
                         
                            razorpay_payment_id: response.razorpay_payment_id,
                            razorpay_order_id: response.razorpay_order_id,
                            razorpay_signature: response.razorpay_signature,
                            qty:items,
                             amount:amt,
                          address:ship,
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(res){
                            // alert('Payment successful!');
                            // ✅ Move to next step (success page)
                            currentStep = 4;
                            showStep(currentStep);
                            console.log(res);
                            
                            setTimeout(() => {
                              window.location.href = '/';
                            }, 1000);
                        },
                       error: function(xhr, status, error) {
    console.error("AJAX Error:", {
        status: status,
        code: xhr.status,
        message: error,
        responseText: xhr.responseText
    });

    // Try to extract readable message
    let msg = 'Payment verification failed!';
    try {
        const json = JSON.parse(xhr.responseText);
        if (json.message) msg = json.message;
        else if (json.error) msg = json.error;
    } catch (e) {
        msg = xhr.responseText || msg;
    }

    // Show it to user (toast or alert)
    alert('Error: ' + msg);
}
                    });
                },
                "theme": {
                    "color": "#3399cc"
                }
            };
            var rzp1 = new Razorpay(options);
            rzp1.open();
        }
    }); --}}
