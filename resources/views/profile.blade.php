@extends('common.masterlayout')

@push('link')
@if (!session()->has('name'))
    <script>
        window.location.href = "/";
    </script>
@endif
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<style>
/* Table scroll fixes for DataTable */
.table-scroll-wrapper {
  overflow-x: auto !important;
  -webkit-overflow-scrolling: touch;
  border-radius: 10px;
  width: 100%;
  max-width: 100%;
}

/* Prevent overflow caused by DataTables wrapper */
.dataTables_wrapper {
  width: 100% !important;
  overflow-x: auto;
}

/* Keep table full width but allow scroll inside container */
.table.dataTable {
  width: 100% !important;
  min-width: 800px;
  border-collapse: collapse !important;
}

/* Smooth horizontal scrollbar (premium feel) */
.table-scroll-wrapper::-webkit-scrollbar {
  height: 8px;
}
.table-scroll-wrapper::-webkit-scrollbar-thumb {
  background-color: #d4af37;
  border-radius: 10px;
}
.table-scroll-wrapper::-webkit-scrollbar-track {
  background: #f8f9fa;
}

/* Prevent whole page overflow */
html, body {
  overflow-x: hidden;
}

  /* Main container layout */
  .profile-container {
    display: flex;
    flex-wrap: wrap;
    margin: 40px auto;
    max-width: 1200px;
    gap: 20px;
  }

  /* Sidebar */
  .sidebar {
    width: 260px;
    background: #fff;
    border-radius: 15px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.08);
    padding: 25px;
    height: fit-content;
    flex-shrink: 0;
  }

  .sidebar h4 {
    color: #b8860b;
    font-weight: 700;
    text-align: center;
    margin-bottom: 25px;
  }

  .sidebar ul {
    list-style: none;
    padding-left: 0;
  }

  .sidebar ul li {
    padding: 12px 15px;
    margin-bottom: 10px;
    border-radius: 10px;
    cursor: pointer;
    transition: all 0.3s;
    text-align: center;
    font-weight: 500;
  }

  .sidebar ul li:hover,
  .sidebar ul li.active {
    background: linear-gradient(135deg, #fce3ec, #fff5e1);
    color: #b8860b;
    font-weight: 600;
  }

  /* Content area */
  .content-area {
    flex: 1;
    min-width: 300px;
  }

  .section {
    display: none;
    background: #fff;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.08);
    padding: 30px;
    animation: fadeIn 0.4s ease;
  }

  .section.active {
    display: block;
  }

  @keyframes fadeIn {
    from {opacity: 0; transform: translateY(10px);}
    to {opacity: 1; transform: translateY(0);}
  }

  /* Address Card */
  .address-card {
    background: #fffaf3;
    border: 1px solid #f3e1c8;
    border-radius: 10px;
    padding: 20px;
    margin-bottom: 20px;
  }

  .address-card h6 {
    color: #b8860b;
    font-weight: 600;
  }

  /* Buttons */
  .btn-gold {
    background: linear-gradient(135deg, #b8860b, #d4af37);
    color: white;
    border: none;
    border-radius: 8px;
    padding: 8px 16px;
    transition: all 0.3s;
  }

  .btn-gold:hover {
    background: linear-gradient(135deg, #c7a12c, #b8860b);
  }

  /* DataTable styling */
  table.dataTable thead {
    background-color: #fff5e1;
    color: #b8860b;
    font-weight: 600;
  }

  /* Card hover */
  .text-gold {
    color: #b8860b !important;
  }

  .card:hover {
    transform: translateY(-5px);
    transition: all 0.3s ease;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
  }

  /* Responsive adjustments */
  @media (max-width: 991px) {

  

    .profile-container {
      flex-direction: column;
      margin: 20px;
    }

    .sidebar {
      width: 100%;
      text-align: center;
      padding: 20px;
    }

    .sidebar ul li {
      display: inline-block;
      margin: 5px;
      padding: 10px 15px;
    }

    .content-area {
      margin-left: 0;
    }

    .section {
      padding: 20px;
    }

    .address-card {
      padding: 15px;
    }

    .card h3, .card h5 {
      font-size: 1.2rem;
    }

    .card h6 {
      font-size: 0.9rem;
    }
  }

  @media (max-width: 575px) {
   
    .row.g-4 > [class*='col-'] {
      width: 100%;
    }

    .sidebar ul li {
      display: block;
      width: 100%;
      margin: 5px 0;
    }

    .card {
      text-align: center;
    }

    .btn-gold, .btn-danger {
      width: 100%;
      margin-bottom: 10px;
    }
  }

   .empty-message {
      text-align: center;
      color: #888;
      font-size: 1.2rem;
      margin-top: 60px;
    }

    .order-section {
  border-radius: 12px;
  transition: 0.3s;
}
.order-section:hover {
  transform: translateY(-3px);
  box-shadow: 0 6px 15px rgba(0,0,0,0.1);
}
</style>
@endpush

@section('main')


<div class="profile-container">
    <!-- Sidebar -->
    <div class="sidebar">
      <h4>My Account</h4>
      <ul >
        <li class="active text-start" data-target="#dashboard">Dashboard</li>
        <li class="text-start" data-target="#addresses">Addresses</li>
        <li class="text-start" data-target="#orders" id="ordertab">Orders</li>
        <li class="text-start" data-target="#wishlist" id="wishlisttab12">Wishlist</li>
        <li class="text-start" data-target="#profile">Profile</li>
        <li class="text-start" data-target="#password">Change Password</li>
      </ul>
    </div>

    <!-- Content -->
    <div class="content-area" style="width: 90vw;">

      <!-- Dashboard -->
<div class="section active" id="dashboard">
  <h4 class="mb-4 text-gold text-uppercase">Welcome,{{ session('name') }}!</h4>
  <p class="mb-4">Here’s a quick overview of your recent activity and account info.</p>

  <div class="row g-4">
    <!-- Total Orders -->
    <div class="col-md-4">
      <div class="card text-center shadow-sm border-0" style="background: linear-gradient(135deg, #fff5e1, #fce3ec); border-radius: 15px;">
        <div class="card-body">
          <h6 class="fw-bold text-uppercase text-muted mb-2">Total Orders</h6>
          <h3 class="fw-bold text-gold mb-0">12</h3>
        </div>
      </div>
    </div>

    <!-- Wishlist Items -->
    <div class="col-md-4">
      <div class="card text-center shadow-sm border-0" style="background: linear-gradient(135deg, #fff5e1, #fce3ec); border-radius: 15px;">
        <div class="card-body">
          <h6 class="fw-bold text-uppercase text-muted mb-2">Wishlist Items</h6>
          <h3 class="fw-bold text-gold mb-0">5</h3>
        </div>
      </div>
    </div>

    <!-- Default Shipping -->
    <div class="col-md-4">
      <div class="card text-center shadow-sm border-0" style="background: linear-gradient(135deg, #fff5e1, #fce3ec); border-radius: 15px;">
        <div class="card-body">
          <h6 class="fw-bold text-uppercase text-muted mb-2">Default Shipping</h6>
          <h5 class="fw-bold text-gold mb-0">Mumbai, India</h5>
        </div>
      </div>
    </div>
  </div>
</div>


      <!-- Addresses -->
      <div class="section" id="addresses">
        <h4 class="text-gold mb-3">My Addresses</h4>

        <div class="address-card">
          <h6>Billing Address</h6>
          <p>Riya Sharma<br>123 Royal Street, Mumbai, India<br>+91 9876543210</p>
          <button class="btn btn-gold btn-sm me-2">Edit</button>
          <button class="btn btn-danger btn-sm">Delete</button>
        </div>

        <div class="address-card">
          <h6>Shipping Address</h6>
          <p>Riya Sharma<br>45 Lotus Avenue, Delhi, India<br>+91 9123456780</p>
          <button class="btn btn-gold btn-sm me-2">Edit</button>
          <button class="btn btn-danger btn-sm">Delete</button>
        </div>
      </div>

 <!-- Orders Section -->
<div class="section" id="orders" >
  <h4 class="text-gold mb-3">My Orders</h4>

  <!-- Scroll container -->
  <div class="table-responsive table-scroll-wrapper" id='order_data'>
   <section class="container my-3">
  <div class="row order-section shadow-sm bg-white rounded overflow-hidden">
    <!-- Left: Product Image -->
    <div class="col-md-5 p-0">
      <img src="https://via.placeholder.com/500x500.png?text=Product+Image" class="img-fluid h-100 w-100" style="object-fit: cover;" alt="Product Image">
    </div>

    <!-- Right: Product + Order Details -->
    <div class="col-md-7 p-4">
      <h5 class="fw-bold mb-2">Premium Cotton Shirt</h5>
      <p class="mb-1"><strong>Material:</strong> 100% Cotton</p>
      <p class="mb-1"><strong>Price:</strong> ₹999</p>

      <div class="mt-3 p-3 bg-light rounded">
        <h6 class="fw-semibold mb-2">Order Details</h6>
        <p class="mb-1"><strong>Order ID:</strong> #ORD12345</p>
        <p class="mb-1"><strong>Date:</strong> 08-Nov-2025</p>
        <p class="mb-1"><strong>Status:</strong> <span class="badge bg-success">Delivered</span></p>
        <p class="mb-0"><strong>Shipping:</strong> Ved Prakash Pandey, Patna, Bihar - 800001</p>
      </div>

      <div class="mt-4 d-flex gap-3">
        <button class="btn btn-primary rounded-pill px-4" id="downloadInvoice">Download Invoice</button>
        <button class="btn btn-success rounded-pill px-4" id="reorder">Reorder</button>
      </div>
    </div>
  </div>
</section>

  </div>
</div>

      <!-- Wishlist -->
      <div class="section" id="wishlist">
        <h4 class="text-gold mb-3">My Wishlist</h4>
        <div class="row g-4" id='wishlistdata'>
          <div class="col-md-4" >
            <div class="card border-0 shadow-sm" >
              <img src="https://images.unsplash.com/photo-1585238342020-96629efb0ee0" class="card-img-top" alt="">
              <div class="card-body text-center">
                <h6>Banarasi Silk Saree</h6>
                <p class="text-muted small mb-1">₹5,499</p>
                <button class="btn btn-gold btn-sm">Buy Now</button>
                <button class="btn btn-outline-danger btn-sm ms-2 remove-item">Remove</button>
              </div>
            </div>
          </div>
        </div>
        {{-- <div class="mt-4 text-center">
          <a href="wishlist.html" class="btn btn-gold">Go to Wishlist Page</a>
        </div> --}}
      </div>

      <!-- Profile -->
      <div class="section" id="profile">
        <h4 class="text-gold mb-3">Profile Information</h4>
        <form class="row g-3">
          <div class="col-md-6">
            <label class="form-label">Full Name</label>
            <input type="text" class="form-control" value="Riya Sharma">
          </div>
          <div class="col-md-6">
            <label class="form-label">Email</label>
            <input type="email" class="form-control" value="riya.sharma@example.com">
          </div>
          <div class="col-md-6">
            <label class="form-label">Phone</label>
            <input type="text" class="form-control" value="+91 9876543210">
          </div>
          <div class="col-md-6">
            <label class="form-label">City</label>
            <input type="text" class="form-control" value="Mumbai">
          </div>
          <div class="col-12 mt-3">
            <button class="btn btn-gold">Update Profile</button>
          </div>
        </form>
      </div>

      <!-- Change Password -->
      <div class="section" id="password">
        <h4 class="text-gold mb-3">Change Password</h4>
        <form class="row g-3">
          <div class="col-md-6">
            <label class="form-label">Old Password</label>
            <input type="password" class="form-control">
          </div>
          <div class="col-md-6">
            <label class="form-label">New Password</label>
            <input type="password" class="form-control">
          </div>
          <div class="col-md-6">
            <label class="form-label">Confirm New Password</label>
            <input type="text" class="form-control">
          </div>
          <div class="col-12 mt-3">
            <button class="btn btn-gold">Update Password</button>
          </div>
        </form>
      </div>

    </div>
  </div>



@endsection



@push('script')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
    $(document).ready(function(){
      // Sidebar section switching
      $(".sidebar ul li").click(function(){
        $(".sidebar ul li").removeClass("active");
        $(this).addClass("active");
        $(".section").removeClass("active");
        $($(this).data("target")).addClass("active");
      });

      // DataTable init
      $('#orderTable').DataTable();

      // Remove wishlist item
      $('.remove-item').click(function(){
        $(this).closest('.col-md-4').fadeOut(400, function(){
          $(this).remove();
        });
      });

// $('#wishlisttab12').on('click', function(){
//   console.log('clicked');

 
// });

      
    });

    $('#orderTable').DataTable({
  scrollX: true,
  responsive: true,
  autoWidth: false,
});


  </script>
 
 <script>
  $(document).on('click', '#wishlisttab12', function(){
  $.ajax({
    url: "{{ route('wish') }}",
    method: "GET",
    success: function(response) {
      // console.log(response); // Already parsed JSON array
      
      // Example: dynamically show wishlist items
      if (response.length > 0) {
  let html = '';
  response.forEach(item => {
    html += `
      <div class="col-md-4 mb-3">
        <div class="card border-0 shadow-sm">
          <a href='/product/${item.id}' class="text-decoration-none text-dark view">
          <img src="{{ asset('assets/images/product/thumb') }}/${item.thumbnail}" class="card-img-top" alt="${item.pro_name}">
          <div class="card-body text-center">
            <h6 class='text-truncate'>${item.pro_name}</h6>
            <p class="text-muted small mb-1">$${item.new_cost}</p>
            <button class="btn btn-gold btn-sm btn-buy" data-id="${item.id}">Buy Now</button>
            <button class="btn btn-outline-danger btn-sm ms-2 remove-item" data-id="${item.id}">Remove</button>
          </div>
          </a>
        </div>
      </div>`;
  });
  $('#wishlistdata').html(html);
} else {
  $('#wishlistdata').html(`
    <div class="col-12 text-center py-5">
      <p class="empty-message fs-5 text-muted">Your wishlist is empty</p>
    </div>
  `);
}
    },
    error: function() {
      $('#wishlist-content').html("<p class='text-danger text-center'>Failed to load wishlist.</p>");
    }
  });
});
 </script>

 <script>
  $(document).on('click', '#ordertab', function() {
  // console.log('clicked');
  
  $.ajax({
    url: '/get-order',
    type: 'POST',
    data: {
      _token: "{{ csrf_token() }}"
    },
    dataType: 'json',
success: function(res) {
  // console.log(res);

  let html = '';

  res.forEach(item => {
    // ensure it's an array
    let products = Array.isArray(item.products) ? item.products : [item.products];

    products.forEach(prod => {
      if (!prod) return; // skip nulls
      html += `
      
      <section class="container my-3">
  <div class="row order-section shadow-sm bg-white rounded overflow-hidden align-items-center py-3">
    
    <!-- Left: Image -->
    <div class="col-md-4 p-0 d-flex justify-content-center align-items-center bg-light">
      <a href='/product/${item.pro_id}' class="text-decoration-none text-dark view">
      <img 
        src="/assets/images/product/thumb/${prod.thumbnail}" 
        class="img-fluid rounded" 
        style="max-height: 250px; width: auto; object-fit: cover;" 
        alt="Product Image">
</a>
    </div>

    <!-- Right: Details -->
    <div class="col-md-8 p-3" style="height:16.5rem;">
      <div class="d-flex flex-column justify-content-between invc" style="height: 100%;">
        <div>
          <h6 class="fw-bold mb-1"><span class='pro_name'>${prod.pro_name}</span></h6>
          <p class="mb-0 small"><strong>Material:</strong> ${prod.material}</p>
          <p class="mb-0 small"><strong>Price:</strong> <span class='cost'>$${prod.new_cost}</span></p>
          <p class="mb-0 small"><strong>Quantity:</strong> <span class='quant'>${item.quantity}</span></p>
        </div>

        <div class="mt-2 bg-light rounded p-2 small">
          <strong>Order ID:</strong> <span class='order_id'>#${item.order_id}</span> |
          <strong>Date:</strong> <span class='order_time'>${item.created_at}</span><br>
          <strong>Amount:</strong> $${item.amount} |
          <strong>Status:</strong> <span class="badge bg-success">${item.status}</span>
        </div>

        <div class="mt-2 d-flex gap-2 flex-wrap">
          <button class="btn btn-primary btn-sm rounded-pill px-3 downloadInvoice" data-id="${item.pro_id}">
            Product Invoice
          </button>
          <button class="btn btn-outline-danger btn-sm rounded-pill px-3 reorder downloadOrder" data-id="${item.order_id}" >
            Order Invoice
          </button>
          <button class="btn btn-outline-success rounded-pill px-3 reorder addcartbtn " data-id="${item.pro_id}" >
            Order Again
          </button>
        </div>
      </div>
    </div>
    
  </div>
</section>

`;
    });
  });

  $('#order_data').html(html || '<p class="text-center text-muted">No orders found.</p>');
},
    error: function(err) {
      console.error("Error:", err);
    }
  });
});

 </script>

 <script>
  $(document).on('click', '.btn-buy', function (e) {
    e.preventDefault();
    let productId = $(this).data('id');
// console.log(productId);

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

$(document).on('click', '.remove-item', function(e) {
  e.preventDefault();
let val = $(this).data('id');
  $.ajax({
    url: '/wish/remove/' + val,
    type: 'GET',
    data: { id: val },
    success: function(response) {
      // console.log(response);

      if (response.success) {
        // ✅ Revert icon
        // btn.find('img').attr('src', '/assets/images/wishlist.png').attr('width', '25');
        // btn.attr('id', 'wishbtn');
         $('#liveToast12').removeClass('text-bg-success').addClass('text-bg-danger');
        $('.jqmsg').text(response.message);

        // ✅ Show toast
        var toastEl = document.getElementById('liveToast12');
        if (toastEl) {
          var toast = new bootstrap.Toast(toastEl, { delay: 1000 });
          toast.show();
        }

         $.ajax({
    url: "{{ route('wish') }}",
    method: "GET",
    success: function(response) {
      // console.log(response); // Already parsed JSON array
      
      // Example: dynamically show wishlist items
      if (response.length > 0) {
  let html = '';
  response.forEach(item => {
    html += `
      <div class="col-md-4 mb-3">
        <div class="card border-0 shadow-sm">
          <img src="{{ asset('assets/images/product/thumb') }}/${item.thumbnail}" class="card-img-top" alt="${item.pro_name}">
          <div class="card-body text-center">
            <h6 class='text-truncate'>${item.pro_name}</h6>
            <p class="text-muted small mb-1">₹${item.new_cost}</p>
            <button class="btn btn-gold btn-sm btn-buy" data-id="${item.id}">Buy Now</button>
            <button class="btn btn-outline-danger btn-sm ms-2 remove-item" data-id="${item.id}">Remove</button>
          </div>
        </div>
      </div>`;
  });
  $('#wishlistdata').html(html);
} else {
  $('#wishlistdata').html(`
    <div class="col-12 text-center py-5">
      <p class="empty-message fs-5 text-muted">Your wishlist is empty</p>
    </div>
  `);
}
    },
    error: function() {
      $('#wishlist-content').html("<p class='text-danger text-center'>Failed to load wishlist.</p>");
    }
  });
      }
    }
  });
});

$(document).on('click', '.downloadInvoice', function() {
    // Get the parent .invc div of the clicked button
    var $parent = $(this).closest('.invc');
    let val = $(this).data('id');
    
    var order_id = $parent.find('.order_id').text(); 
    

    

    console.log({
      
        order_id,
        val
       
    });



    // You can now send this data via AJAX or use it to generate invoice

$.ajax({
  url: "/get-invco",
  type: "GET",
  data: {
    order_id: order_id,
   pro_id:val
  },
  xhrFields: {
    responseType: 'blob'
  },
  success: function (res) {
    const url = window.URL.createObjectURL(res);
    const a = document.createElement('a');
    a.href = url;
    a.download = order_id + ".pdf";
    document.body.appendChild(a);
    a.click();
    a.remove();
  },
  error: function (xhr) {
    console.error(xhr.responseText);
  }
});
});

$(document).on('click', '.downloadOrder', function() {
    // Get the parent .invc div of the clicked button
    var $parent = $(this).closest('.invc');    
    
    var order_id = $parent.find('.order_id').text();
  
    console.log({
       
        order_id,
       
       
    });



    // You can now send this data via AJAX or use it to generate invoice

$.ajax({
  url: "/get-invco",
  type: "GET",
  data: {    
    order_id: order_id,
   
  },
  xhrFields: {
    responseType: 'blob'
  },
  success: function (res) {
    const url = window.URL.createObjectURL(res);
    const a = document.createElement('a');
    a.href = url;
    a.download = order_id + ".pdf";
    document.body.appendChild(a);
    a.click();
    a.remove();
  },
  error: function (xhr) {
    console.error(xhr.responseText);
  }
});
});



</script>
@endpush