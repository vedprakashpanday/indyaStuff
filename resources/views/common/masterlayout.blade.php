<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IndyaStuff</title>
    <link rel="shortcut icon" href="{{ asset('assets/images/logo.png') }}" type="image/x-icon">

    <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;800&family=Poppins:wght@300;500&display=swap" rel="stylesheet">

    <!-- external css -->
     <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">

     <!-- Bootstrap CDN -->
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

       <!-- bootstrap js -->
     <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>


      <!-- fontawsome icon -->
       <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

       <!-- swiperjs css cdn -->
        <link  rel="stylesheet"  href="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.css" />

      @stack('link')

     
        <style>
        *
        {
            margin: 0;
            padding: 0;
        }

        body
        {
            background-color: #fcfaf7;
             margin: 0;
            padding: 0;          
        }

        .swiper {
  width: 90vw;
  height: 450px;
}


/* <!-- Hover zoom effect --> */

  .gallery-img {
    transition: transform .5s ease;
  }
  .card:hover .gallery-img {
    transform: scale(1.2);
    cursor: pointer;
  }

       </style>


<style>
  /* Hide menus initially */
.subcat-menu, .endcat-menu {
  display: none;
  z-index: 999;
}

/* Arrow style */
.arrow {
  display: inline-block;
     margin-left: 1px;
    margin-bottom: 2px;
  border: solid #333;
  border-width: 0 2px 2px 0;
  padding: 3px;
  transform: rotate(45deg); /* default ▶ */
  transition: transform 0.3s ease;
}

/* Rotate arrow when active ▼ */
.arrow.active {
  transform: rotate(-45deg);
}

/* Optional hover effects */
.main-cat:hover, .subcat-link:hover {
  color: #d72638 !important;
}

.list-unstyled li:hover{
  cursor: pointer;
}
</style>




  <style>
    .navbar-nav .nav-link {
  color: #333 !important;
  transition: all 0.3s ease;
}
.navbar-nav .nav-link:hover {
  color: #d72638 !important;
}
.dropdown-menu a.dropdown-item:hover {
  background-color: #f8f9fa;
  color: #d72638;
}
.badge {
  font-size: 0.65rem;
  padding: 4px 6px;
}
/* Multi-level dropdown hover */
.dropdown-submenu .dropdown-menu {
  top: 0;
  left: 100%;
  margin-top: -1px;
}

.dropdown-menu > .dropdown-submenu:hover > .dropdown-menu {
  display: block;
}

.cart {
  position: relative;
}

.cart-dropdown {
  display: none; /* hide by default */
  transition: all 0.3s ease;
}

/* Show dropdown on hover */
.cart:click .cart-dropdown {
  display: block;
}

/* Optional: subtle fade-in animation */
.cart-dropdown {
  opacity: 0;
  transform: translateY(5px);
  transition: opacity 0.25s ease, transform 0.25s ease;
}
.cart:click .cart-dropdown {
  opacity: 1;
  transform: translateY(0);
}

/* Ensure cart stays above navbar items */
.cart-dropdown {
  z-index: 1050;
}

/* Smooth dropdown hover for nav */
.navbar .dropdown:hover > .dropdown-menu {
  display: block;
}





/* User menu (custom, avoids Bootstrap .dropdown) */
.user-menu { position: relative; display: inline-block; }

.user-toggle {
  background:#d72638;
  color:#fff;
  border:0;
  padding:6px 10px;
  font-size:0.85rem;
  border-radius:4px;
  display:flex;
  align-items:center;
  gap:6px;
  cursor:pointer;
  box-shadow:0 2px 6px rgba(0,0,0,0.08);
}
.user-toggle:focus { outline:2px solid rgba(215,38,56,0.25); }

/* panel */
.user-panel {
  position: absolute;
  right: 0;
  top: calc(100% + 8px);
  min-width: 150px;
  background: #fff;
  border-radius: 8px;
  box-shadow: 0 10px 25px rgba(15,15,15,0.12);
  padding: 6px;
  display: none; /* controlled by JS */
  z-index: 2200;
}

/* items */
.user-item {
  display: flex;
  align-items: center;
  gap:8px;
  padding:8px 10px;
  font-size:0.9rem;
  color:#333;
  text-decoration:none;
  background: transparent;
  border: 0;
  width: 100%;
  text-align: left;
}
.user-item:hover, .user-item:focus {
  background: #f8f9fa;
  color: #d72638;
  outline: none;
}
.user-logout { background: transparent; cursor: pointer; border: 0; width:100%; }

/* small responsive tweak */
@media (max-width: 575px) {
  .user-panel { right: 8px; left: 8px; min-width: 150px; }
  .user-toggle { padding:6px 8px; font-size:0.85rem; }
}

  </style>


  <style>
 /* Initially hidden */
.subcat-menu, .endcat-menu {
  display: none;
  min-width: 200px;
  z-index: 1000;
}

/* Subcategory dropdown */
.subcat-menu {
  top: 100%;
  left: 0;
}

/* Endcategory dropdown — positioned 25% overlapping & right-aligned */
.endcat-menu {
  top: 25%;
  left: 100%;
}

/* Hover effects */
.subcat-link:hover, .endcat-menu a:hover {
  background-color: #f8f9fa;
  color: #d72638;
}
</style>

<style>
  /* USER DROPDOWN STYLING */
.user-dropdown {
  position: relative;
}

.user-btn {
  background-color:transparent;
  color: #d72638;
  border: 1px solid #d72638; 
  font-weight: 500;
  cursor: pointer;
  padding: 6px 10px;
  border-radius: 4px;
}
.user-arrow {
  display: inline-block;
  margin-left: 1px;
  margin-bottom: 3px;
  width: 6px;
  height: 6px;
  border-left: 2px solid #000000;
  border-bottom: 2px solid #000000;
  transform: rotate(-45deg);
  transition: transform 0.2s ease;
}
.user-arrow:hover {
  display: inline-block;
  margin-left: 1px;
  margin-bottom: 3px;
  width: 6px;
  height: 6px;
  border-left: 2px solid #d72638;
  border-bottom: 2px solid #d72638;
  transform: rotate(-45deg);
  transition: transform 0.2s ease;
}


.user-btn:hover {
  background-color:  #d72638;
  color: #f8f9fa;
  border:none;
  font-weight: 500;
  cursor: pointer;
  padding: 6px 10px;
  border-radius: 4px;
}

.user-dropdown-menu {
  position: absolute;
  top: 110%;
  right: 0;
  background: #fff;
  border-radius: 8px;
  min-width: 160px;
  display: none;
  flex-direction: column;
  z-index: 999;
  padding: 8px 0;
  box-shadow: 0 4px 15px rgba(0,0,0,0.15);
}

.user-dropdown-menu.show {
  display: flex;
  animation: fadeIn 0.2s ease-in-out;
}

.user-dropdown-item {
  padding: 8px 14px;
  color: #333;
  text-decoration: none;
  display: flex;
  align-items: center;
  transition: background 0.2s;
}

.user-dropdown-item:hover {
  background-color: #f0f0f0;
}

.logout-btn {
  background: none;
  border: none;
  width: 100%;
  text-align: left;
  color: #333;
  padding: 8px 14px;
}
.logout-btn:hover {
  background-color: #ffe5e5;
}

/* Smooth dropdown animation */
@keyframes fadeIn {
  from { opacity: 0; transform: translateY(-5px); }
  to { opacity: 1; transform: translateY(0); }
}

</style>
     
 
</head>
<body>
   <!-- Add this at the very top of your page -->
<div id="top"></div>
     <header style="background-color:#fdfbf9;">
        <!-- top header section starts here-->
        
        {{-- <section class="top d-none d-sm-none d-md-none d-lg-flex d-xl-flex d-xxl-flex gap-2 align-items-center" style="background-color:white">
           <div class="container">
          <div class="py-2 d-flex justify-content-between ">
            <div class="left d-none d-sm-flex d-md-flex d-lg-flex d-xl-flex gap-2 align-items-center mx-3"><i class="fa-regular fa-envelope"></i><span>indyastuff@gmail.com</span></div>
            <div class="middle text-center w-100"><span class="fw-bold">IndyaStuff</span></div>
            <div class="right  me-3 d-none d-sm-flex d-md-flex d-lg-flex d-xl-flex">
                <i class="fa-brands fa-facebook"></i>
                <i class="fa-brands fa-instagram"></i>
                <i class="fa-brands fa-amazon"></i>
                <i class="fa-brands fa-youtube"></i>
                <i class="fa-brands fa-x-twitter"></i>
            </div>
            </div>
            </div>
        </section> --}}

         <!-- top header section ends here-->

         <!-- main header section starts here -->

     <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
  <div class="container">
    <!-- Logo -->
    <a class="navbar-brand col-2 col-sm-2 col-md-2 col-lg-1 col-xl-1 col-xxl-1" href="/">
      <img src="{{ asset('assets/images/logo.png') }}" alt="Logo"  class="img-fluid">
    </a>

    {{-- cart mobile view starts here --}}

    <!-- Right Section -->
      <div class="d-flex d-sm-flex d-md-flex d-lg-none d-xl-none align-items-center justify-content-end gap-3 col-9">

        <!-- Search -->
<form class="d-flex position-relative" id="searchForm1">
  <input class="form-control form-control-sm me-2" type="search" id="searchBox1" placeholder="Search..." aria-label="Search" autocomplete="off">
  
  <!-- Suggestion Box -->
  <div id="suggestionBox1" 
       class="position-absolute bg-white border rounded shadow-sm mt-5 w-100"
       style="z-index: 1000; display:none;">
  </div>

  <div id="suggestion-box1" 
       class="position-absolute bg-white border rounded shadow-sm mt-5 w-100"
       style="z-index: 1000; display:none;">
  </div>
</form>

        <!-- Cart -->
        @php
          $ssproducts = session('products', []);
          $ssproducts = array_slice($ssproducts, 0, 2);
        @endphp
   <div class="cart position-relative" id="cart-im" style="cursor:pointer;">
  <span class="fs-4">🛒</span>

  @if(count(session('products', [])) != 0)
    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-success">
      {{ count(session('products', [])) }}
    </span>
  @endif

  <div id="cart-fm" class="d-none position-absolute bg-white shadow rounded p-2"
       style="top:45px; right:0; min-width:200px; z-index:1000;">
       
    @forelse ($ssproducts as $item)
      <div class="d-flex align-items-center mb-2 border-bottom pb-2">
        <img src="{{ asset('assets/images/product/thumb/'.$item['thumbnail']) }}" 
             alt="thumb"
             class="rounded me-2" 
             style="width:60px; height:60px; object-fit:contain;">
        <div>
          <h6 class="mb-1 text-truncate" style="max-width:150px;">{{ $item['pro_name'] }}</h6>
          <small class="text-muted">Qty: {{ $item['qty'] }} | ${{ $item['new_cost'] }}</small>
        </div>
      </div>
    @empty
      <p class="text-center fw-bold py-3">Luxury starts with your first choice.</p>
    @endforelse

    <div class="text-center mt-2">
      <a href="/cart" class="btn btn-sm btn-outline-dark col-12">View Cart</a>
    </div>
  </div>
</div>

        
    {{-- mobile view --}}

    <!-- Mobile toggle -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar"
      aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
</div>

    <!-- Navbar Links -->
    <div class="collapse navbar-collapse" id="mainNavbar">
      <ul class="navbar-nav mx-auto align-items-lg-center">

        <li class="nav-item mx-2">
          <a class="nav-link" href="/">Home</a>
        </li>

     <!-- Category Menu -->
<li class="nav-item category-item position-relative ms-2">
  <a href="#" class="nav-link main-cat">
    {{ $cat->cat_name }}
    <span class="arrow"></span>
  </a>

  <!-- Subcategories -->
  <ul class="subcat-menu list-unstyled shadow border bg-white p-2 position-absolute">
    @foreach ($sub as $subItem)
      <li class="subcat-item position-relative mb-1">
        <a href="#" class="text-dark d-block px-2 py-1 subcat-link text-decoration-none" data-subid="{{ $subItem->sub_id }}">
          {{ $subItem->sub_name }}
          <span class="arrow"></span>
        </a>

        <!-- Endcategories -->
        <ul class="endcat-menu list-unstyled shadow border bg-white p-2 position-absolute">
          @foreach ($end->where('sub_id', $subItem->sub_id) as $endItem)
            <li>
              <a href="/products/cat" class="text-decoration-none text-dark d-block px-2 py-1">
                {{ $endItem->end_name }}
              </a>
            </li>
          @endforeach
        </ul>
      </li>
    @endforeach
  </ul>
</li>


        <li class="nav-item mx-2">
          <a class="nav-link" href="/about">About</a>
        </li>

        <li class="nav-item mx-2">
          <a class="nav-link" href="/contact">Contact</a>
        </li>

         <li class="nav-item mx-2 d-inline d-sm-inline d-md-inline d-lg-none d-xl-none d-xxl-none">
            @php $user = session()->get('name'); @endphp

@if($user)
  <div id="user-menu" class="user-menu">
    <button id="user-toggle" class="user-toggle" aria-haspopup="true" aria-expanded="false" type="button">
      <i class="fa-solid fa-user me-1"></i> {{ $user }}
      <i class="fa-solid fa-caret-down ms-1 small"></i>
    </button>

    <div id="user-panel" class="user-panel" role="menu" aria-hidden="true">
      <a href="/profile" class="user-item" role="menuitem">
        <i class="fa-solid fa-user-circle me-2"></i> Profile
      </a>

      <button class="user-item user-logout" type="button" role="menuitem">
        <i class="fa-solid fa-power-off me-2 text-danger"></i> Logout
      </button>
    </div>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
      @csrf
    </form>
  </div>
@else
  <a href="/login" class="btn btn-danger btn-sm text-white">
    <i class="fa-solid fa-right-to-bracket me-1"></i> Sign in
  </a>
@endif
        </li>
      </ul>

      <!-- Right Section -->
      <div class="d-none d-sm-none d-md-none d-lg-flex d-xl-flex align-items-center gap-3 ">
        <!-- Search -->
        <form class="d-flex position-relative" id="searchForm">
  <input class="form-control form-control-sm me-2" type="search" id="searchBox" placeholder="Search..." aria-label="Search" autocomplete="off" name="search" value="{{ old('search') }}">
  
  <!-- Suggestion Box -->
  <div id="suggestion-box" 
       class="position-absolute bg-white border rounded shadow-sm mt-5 text-truncate overflow-auto"
       style="z-index: 1000; display:none; width: 15rem;
                              height: auto;
                              opacity: 0.95;">
  </div>

  <div id="suggestionBox" 
       class="position-absolute bg-white border rounded shadow-sm mt-5 text-truncate overflow-auto"
       style="z-index: 1000; display:none; width: 15rem;
                              height: auto;
                              opacity: 0.95;">
  </div>
</form>
        

        <!-- Cart -->
        @php
          $ssproducts = session('products', []);
          $ssproducts = array_slice($ssproducts, 0, 2);
        @endphp
 <div class="position-relative" id="cart-i" style="cursor:pointer;">
  <span class="fs-4">🛒</span>

  @if(count(session('products', [])) != 0)
    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-success">
      {{ count(session('products', [])) }}
    </span>
  @endif

  <div id="cart-f" class="d-none position-absolute bg-white shadow rounded p-2"
       style="top:45px; right:0; width:280px; z-index:1000;">
       
    @forelse ($ssproducts as $item)
      <div class="d-flex align-items-center mb-2 border-bottom pb-2">
        <img src="{{ asset('assets/images/product/thumb/'.$item['thumbnail']) }}" 
             alt="thumb"
             class="rounded me-2" 
             style="width:60px; height:60px; object-fit:fill;">
        <div>
          <h6 class="mb-1 text-truncate" style="max-width:150px;">{{ $item['pro_name'] }}</h6>
          <small class="text-muted">Qty: {{ $item['qty'] }} | ${{ $item['new_cost'] }}</small>
        </div>
      </div>
    @empty
      <p class="text-center fw-bold py-3">Luxury starts with your first choice.</p>
    @endforelse

    <div class="text-center mt-2">
      <a href="/cart" class="btn btn-sm btn-outline-dark w-100">View Cart</a>
    </div>
  </div>
</div>

      <!-- USER MENU -->  


@if($user)
  <div class="user-dropdown position-relative d-inline-block">
    <button class="user-btn" id="user-btn">

      @php
      $fullName = session()->get('name');;
      $firstName = explode(' ', $fullName)[0];
      @endphp
      
      <i class="fa-solid fa-user me-1"></i> {{ $firstName }}
      <i class="fa-solid fa-caret-down ms-1 small"></i>
    </button>

    <div class="user-dropdown-menu shadow" id="user-dropdown-menu">
      <a href="/profile" class="user-dropdown-item">
        <i class="fa-solid fa-user-circle me-2"></i> Profile
      </a>
      <button type="button" class="user-dropdown-item logout-btn">
        <i class="fa-solid fa-power-off me-2 text-danger"></i> Logout
      </button>
    </div>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
      @csrf
    </form>
  </div>
@else
  <a href="/login" class="btn btn-danger btn-sm text-white">
    <i class="fa-solid fa-right-to-bracket me-1"></i> Sign in
  </a>
@endif

      </div>
    </div>
  </div>
</nav>
     </header>
     <!-- main header ends here -->


     {{-- main section starts here --}}
<main id="main-content">
@yield('main')
</main>
<!-- main end here -->



<!-- ✅ Responsive Footer -->
<footer style="background-color:#fffaf2;" class="pb-3">
  <div class="container py-5">
    <div class="row gy-4">

      <!-- About Us -->
      <div class="col-12 col-sm-6 col-md-4 col-lg-2">
        <h5 class="fw-bold mb-3 border-bottom pb-2">About Us</h5>
        <p class="small mb-0">
          At IndyaStuff, we bring the timeless beauty of Indian handloom to your doorstep.
          Specializing in authentic Mithila-designed sarees and exquisite Banarasi sarees...
          <a href="/about" class="text-decoration-none text-dark fw-semibold">know more</a>
        </p>
      </div>

      <!-- Get In Touch -->
      <div class="col-12 col-sm-6 col-md-4 col-lg-2">
        <h5 class="fw-bold mb-3 border-bottom pb-2">Get In Touch</h5>
        <div class="small d-flex flex-column gap-2">
          <div>📞&nbsp;&nbsp;+91 8986235644</div>
          <div><i class="fa-regular fa-envelope me-2"></i>indyastuff21@gmail.com</div>
          <div class="mt-2">
            <i class="fa-brands fa-facebook me-2"></i>
            <i class="fa-brands fa-instagram me-2"></i>
            <i class="fa-brands fa-youtube me-2"></i>
            <i class="fa-brands fa-amazon"></i>
          </div>
        </div>
      </div>

      <!-- Information -->
      <div class="col-12 col-sm-6 col-md-4 col-lg-2">
        <h5 class="fw-bold mb-3 border-bottom pb-2">Information</h5>
        <ul class="list-unstyled small mb-0">
          <li><a href="/about" class="text-decoration-none text-dark">About Us</a></li>
          <li><a href="/blog" class="text-decoration-none text-dark">Blog</a></li>
          <li><a href="/gallery" class="text-decoration-none text-dark">Image Gallery</a></li>
          <li><a href="#" class="text-decoration-none text-dark">Video Gallery</a></li>
          <li><a href="#" class="text-decoration-none text-dark">Customer Reviews</a></li>
          <li><a href="#" class="text-decoration-none text-dark">Why Pre Order?</a></li>
        </ul>
      </div>

      <!-- Useful Links -->
      <div class="col-12 col-sm-6 col-md-4 col-lg-2">
        <h5 class="fw-bold mb-3 border-bottom pb-2">Useful Links</h5>
        <ul class="list-unstyled small mb-0">
          <li><a href="/pop" class="text-decoration-none text-dark">Privacy Policy</a></li>
          <li><a href="/shipping-policy" class="text-decoration-none text-dark">Shipping Policy</a></li>
          <li><a href="/refund-policy" class="text-decoration-none text-dark">Refund Policy</a></li>
          <li><a href="/terms" class="text-decoration-none text-dark">Terms Of Services</a></li>
        </ul>
      </div>

      <!-- Newsletter -->
      <div class="col-12 col-sm-12 col-md-6 col-lg-4">
        <h5 class="fw-bold mb-3 border-bottom pb-2">Newsletter Subscription</h5>
        <p class="small mb-3">Subscribe to our newsletter and get 10% off your first purchase</p>
        <div class="input-group mb-3">
          <input type="email" class="form-control rounded-start-pill" placeholder="Your Email Address">
          <button class="btn btn-danger rounded-end-pill" type="button">Subscribe</button>
        </div>
        <p class="small mb-1">Secure and Encrypted Payment</p>
        <div class="fs-3">
          <i class="fa-brands fa-cc-visa me-2"></i>
          <i class="fa-brands fa-cc-mastercard me-2"></i>
          <i class="fa-brands fa-paypal"></i>
        </div>
      </div>

    </div>
  </div>

  <!-- Back to Top -->
  <a href="#top"
     class="position-fixed bottom-0 end-0 btn btn-success text-white mb-3 me-3"
     style="z-index:9999; display:none;"
     id="backToTop">
    <i class="fa-regular fa-circle-up"></i>
  </a>
</footer>

<div class="btm-footer bg-white text-center py-3 fixed-bottom">
    © 2020 IndyaStuff | Designed by <a href="https://indyastuff.com/" class="text-dark text-decoration-none">IndyaStuff</a>
  </div>
<!-- footer Ends Here -->
  


     <!-- swiperjs script ends here -->
     <script src="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.js"></script>
       
      <!-- jQuery -->
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

@stack('script')

{{-- backtotop --}}
<script>
  const btn = document.getElementById('backToTop');
  window.addEventListener('scroll', () => {
    if (window.scrollY > 300) {
      btn.style.display = 'block';
    } else {
      btn.style.display = 'none';
    }
  });
</script>


  <script>
     const swiper = new Swiper('.swiper', {
  // Optional parameters
  direction: 'horizontal',
  loop: true,

  // If we need pagination
  pagination: {
    el: '.swiper-pagination',
  },

  // Navigation arrows
  navigation: {
    nextEl: '.swiper-button-next',
    prevEl: '.swiper-button-prev',
  },

  
});
</script>


<script>
  // Example jQuery code
$(document).on('click', '.addcartbtn', function (e) {
    e.preventDefault();
    let productId = $(this).data('id');

    $.ajax({
        url: '/pcart/cart/' + productId,
        method: 'GET',
        success: function (response) {
            updateCartHeader(); // ✅ cart update function call
            showToast('Product added to cart!', 'success');
        },
        error: function () {
           showToast('Error adding item!', 'error');
        }
    });
});



function updateCartHeader() {
    $.ajax({
        url: '/cart/data',
        method: 'GET',
        success: function (items) {
            let count = items.length;
            let html = '';

            if (count === 0) {
                html = `<p class="text-center fw-bold py-3">Luxury starts with your first choice.</p>`;
            } else {
                items.slice(0, 2).forEach(item => {
                    html += `
                        <div class="d-flex align-items-center mb-2 border-bottom pb-2">
                            <img src="/assets/images/product/thumb/${item.thumbnail}" 
                                 alt="thumb"
                                 class="rounded me-2" 
                                 style="width:60px; height:60px; object-fit:contain;">
                            <div>
                                <h6 class="mb-1 text-truncate" style="max-width:150px;">${item.pro_name}</h6>
                                <small class="text-muted">Qty: ${item.qty} | $${item.new_cost}</small>
                            </div>
                        </div>`;
                });
            }

            $('#cart-f').html(html + `<div class="text-center mt-2">
                <a href="/cart" class="btn btn-sm btn-outline-dark w-100">View Cart</a>
            </div>`);
             $('#cart-fm').html(html + `<div class="text-center mt-2">
                <a href="/cart" class="btn btn-sm btn-outline-dark w-100">View Cart</a>
            </div>`);

            // Update badge count
            if (count > 0) {
                $('#cart-i .badge').remove();
                $('#cart-im .badge').remove();
                $('#cart-i').append(`<span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-success">${count}</span>`);
                  $('#cart-im').append(`<span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-success">${count}</span>`);
            } else {
                $('#cart-i .badge').remove();
                $('#cart-im .badge').remove();
            }
        }
    });
}


function showToast(message, type = 'success') {
    // Change toast background based on type
    let toastEl = $('#liveToast12');
    let body = toastEl.find('.jqmsg');
    
    toastEl.removeClass('text-bg-success text-bg-danger text-bg-warning');
    if (type === 'error') toastEl.addClass('text-bg-danger');
    else if (type === 'warning') toastEl.addClass('text-bg-warning');
    else toastEl.addClass('text-bg-success');
    
    body.text(message);

    // Bootstrap 5 toast show
    const toast = new bootstrap.Toast(toastEl[0]);
    toast.show();
}
</script>




<script>
  function changeImage(element) {
    document.getElementById("mainImage").src = element.src;
  }
</script>

<script>

 $(document).ready(function() {
    // When mouse enters .cart-i → show .cart-f
    $("#cart-i").hover(function() {
      // console.log("entered");
      
        $("#cart-f").stop(true, true).removeClass("d-none");
    });

    // When mouse leaves .cart-i → hide .cart-f after a short delay if not hovering .cart-f
    $("#cart-i").mouseleave(function() {
        setTimeout(function() {
            if (!$("#cart-f").is(":hover")) {
                $("#cart-f").addClass("d-none");
            }
        }, 50);
    });

    // When mouse enters .cart-f → keep it shown
    $("#cart-f").mouseenter(function() {
        $(this).stop(true, true).removeClass("d-none");
    });

    // When mouse leaves .cart-f → hide it
    $("#cart-f").mouseleave(function() {
        $(this).addClass("d-none");
    });


  $("#cart-im").on("click", function (e) {
    e.preventDefault();
    e.stopPropagation(); // prevent document click from firing immediately
    $("#cart-fm").toggleClass("d-none");
  });

  // Prevent closing when clicking inside the dropdown
  $("#cart-fm").on("click", function (e) {
    e.stopPropagation(); // allow links inside to work
  });

  // Close cart when clicking outside
  $(document).on("click mouseleave", function () {
    $("#cart-fm").addClass("d-none");
  });

    // When mouse enters .cart-f → keep it shown
    $("#cart-fm").mouseenter(function() {
        $(this).stop(true, true).removeClass("d-none");
    });

    // When mouse leaves .cart-f → hide it
    $("#cart-fm").mouseleave(function() {
        $(this).addClass("d-none");
    });
   
});

 $(document).on('change','#qty',function(){
  
    var qty=$("#qty").val();

        // console.log(qty);

        
        $.ajax(
          {
           url: "{{ route('cart.updateqty') }}",  // Route to update session
        method: "POST",
        data: {
            _token: "{{ csrf_token() }}",
            qty: qty
        },
        success: function(res){
            if(res.success){
                // console.log("Total updated in session:", res.user);
          $("#ship_name").val(res.user.name);
        $("#ship_address").val(res.user.Address);
        $("#ship_mobile").val(res.user.mobile);
        $("#ship_city").val("");
        $("#ship_pincode").val("");
            }


          }
        }
        );

    });
</script>

@if(session('success'))
<div class="toast-container position-fixed top-0 end-0 p-3">
  <div id="liveToast" class="toast align-items-center text-bg-success" role="alert" aria-live="assertive" aria-atomic="true">    
    <div class="toast-body">
      {{ session('success') }}   {{ session('error') }} 
    </div>    
  </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var toastEl = document.querySelector('.toast')
    var toast = new bootstrap.Toast(toastEl, { delay: 3000 })
    toast.show()
});
</script>
@endif

<div class="toast-container position-fixed top-0 end-0 p-3">
  <div id="liveToast12" class="toast align-items-center text-bg-success border-0 " role="alert" aria-live="assertive" aria-atomic="true">
    <div class="toast-body jqmsg">
      <!-- Message will appear here -->
    </div>
  </div>
</div>

@if(session('error'))
<div class="toast-container position-fixed top-0 end-0 p-3">
  <div id="liveToast" class="toast align-items-center text-bg-danger" role="alert" aria-live="assertive" aria-atomic="true">    
    <div class="toast-body">
      {{ session('error') }}
    </div>    
  </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var toastEl = document.querySelector('.toast')
    var toast = new bootstrap.Toast(toastEl, { delay: 3000 })
    toast.show()
});
</script>
@endif

  <script>
    // Wait 3 seconds (3000 ms), then fade out the alert
    setTimeout(() => {
        const flash = document.getElementById('flash-message');
        if (flash) {
            flash.style.transition = 'opacity 0.5s ease';
            flash.style.opacity = '0';
            setTimeout(() => flash.remove(), 500); // remove from DOM
        }
    }, 3000);
</script>


<script>
$(document).ready(function() {
  // Enable click for mobile devices
  $('.dropdown-submenu > a').on('click', function(e) {
    var submenu = $(this).next('.dropdown-menu');
    if (submenu.length) {
      e.preventDefault(); // prevent navigation
      submenu.toggle();
    }
  });

  // Close other submenus when one opens
  $('.dropdown-menu').on('click', function(e) {
    e.stopPropagation(); // prevent closing parent menu
  });
});
</script>

<script>
  $(function(){
  var $toggle = $("#user-toggle");
  var $panel  = $("#user-panel");
  var $menu   = $("#user-menu");

  // toggle panel
  $toggle.on("click", function(e){
    console.log("entered");
    
    e.stopPropagation();
    var opened = $panel.is(":visible");
    if (opened) {
      closePanel();
    } else {
      openPanel();
    }
  });

  // click inside panel should not close
  $panel.on("click", function(e){ e.stopPropagation(); });

  // close on outside click
  $(document).on("click", function(){
    closePanel();
  });

  // close on ESC
  $(document).on("keydown", function(e){
    if (e.key === "Escape") closePanel();
  });

  // logout button submits hidden form
  $menu.find(".user-logout").on("click", function(e){
    e.preventDefault();
    $("#logout-form").submit();
  });

  function openPanel() {
    $panel.fadeIn(120).attr("aria-hidden", "false");
    $toggle.attr("aria-expanded","true");
  }
  function closePanel() {
    $panel.fadeOut(120).attr("aria-hidden","true");
    $toggle.attr("aria-expanded","false");
  }
});
</script>

<script>
  $(document).ready(function(){
  // Toggle dropdown on click
  $("#user-btn").on("click", function(e){
    e.stopPropagation();
    $("#user-dropdown-menu").toggleClass("show");
  });

  // Hide dropdown when clicking outside
  $(document).on("click", function(){
    $("#user-dropdown-menu").removeClass("show");
  });

  // Logout
  $(".logout-btn").on("click", function(){
    $("#logout-form").submit();
  });
});

</script>

<script>
$(document).ready(function() {
  // Toggle Subcategories
  $(".main-cat").on("click", function(e) {
    e.preventDefault();

    // Close other subcats
    $(".subcat-menu").not($(this).next()).slideUp(200);
    $(".main-cat .arrow").not($(this).find(".arrow")).removeClass("active");

    // Toggle this subcat
    $(this).next(".subcat-menu").stop(true, true).slideToggle(200);
    $(this).find(".arrow").toggleClass("active");
  });

  // Toggle Endcategories
  $(".subcat-link").on("click", function(e) {
    e.preventDefault();
    let subItem = $(this).closest(".subcat-item");

    // Close others
    $(".endcat-menu").not(subItem.find(".endcat-menu")).slideUp(200);
    $(".subcat-link .arrow").not($(this).find(".arrow")).removeClass("active");

    // Toggle this one
    subItem.find(".endcat-menu").stop(true, true).slideToggle(200);
    $(this).find(".arrow").toggleClass("active");
  });

  // Click outside to close everything
  $(document).on("click", function(e) {
    if (!$(e.target).closest(".category-item").length) {
      $(".subcat-menu, .endcat-menu").slideUp(200);
      $(".arrow").removeClass("active");
    }
  });
});

// search box 


// $('#searchBox, #searchBox1').on('input', function (e) {
//     e.preventDefault(); // optional for safety

//     let query = $(this).val().trim();
//       if(query.length > 1){
//           $.ajax({
//               url: "{{ route('ajax.search') }}", // 👈 route define karenge niche
//               type: "GET",
//               data: {query: query},
//               success: function(data){
//                   $('#suggestion-box').html(data).show();
//               }
//           });
//       } else {
//           $('#suggestion-box').hide();
//       }
// });

  // 🟢 When user clicks on suggestion
  // $(document).on('click', '.suggestion-item', function(){
  //     let material = $(this).data('material');

  //    if (/silk/i.test(material)) {
  //       window.location.href = '/products/silk';
  //   } 
  //   else if (/cotton/i.test(material)) {
  //       window.location.href = '/products/cotton';
  //   } 
  //   else if (/tussar/i.test(material)) {
  //       window.location.href = '/products/Tussar silk';
  //   } 
  //   else if (/linen/i.test(material)) {
  //       window.location.href = '/products/Linen';
  //   }
  //   else if (/saree/i.test(material)) {
  //       window.location.href = '/products/new';
  //   } 
  //   else {
  //       // agar koi match nahi mila to default route
  //       window.location.href = '/products/cat';
  //   } // 👈 redirect to product page
  // });

// 🟢 If user presses Enter
  $('#searchBox, #searchBox1').on('keypress', function(e){
      if(e.which == 13){
          e.preventDefault();
          let query = $(this).val().trim();
          if(query !== ''){
             if (/si/i.test(query)) {
        window.location.href = '/products/silk';
    } 
    else if (/cot/i.test(query)) {
        window.location.href = '/products/cotton';
    } 
    else if (/tus/i.test(query)||/tas/i.test(query)) {
        window.location.href = '/products/Tussar Silk';
    } 
    else if (/li/i.test(query)) {
        window.location.href = '/products/Linen';
    }
    else if (/sa/i.test(query)) {
        window.location.href = '/products/new';
    } 
    else {
        // agar koi match nahi mila to default route
        window.location.href = '/products/cat';
    } // 👈 redirect 
          }
        }
  })
  ;




  $('#searchBox,#searchBox1').on('input', function() {
    let query = $(this).val().trim();

    if (query.length === 0) {
        $('#suggestion-box, #suggestion-box1').html('');
        return;
    }
// console.log(query);

    // Detect keywords like "under 1000" or "above 500"
    let underMatch = query.match(/under\s+(\d+)/i);
    let aboveMatch = query.match(/above\s+(\d+)/i);
    let baseTerm = query.replace(/(under|above)\s+\d+/i, '').trim(); // remove 'under/above' part
  //  console.log(underMatch);
   
    if (underMatch || aboveMatch) {           
        let priceType = underMatch ? 'under' : 'above';
        let priceValue = underMatch ? underMatch[1] : aboveMatch[1];

        // show dynamic suggestion
        $('#suggestion-box, #suggestion-box1').html(`
            <ul class="list-unstyled m-0 p-2">
                <li class="suggestion-item"
                    data-term="${baseTerm}"
                    data-type="${priceType}"
                    data-value="${priceValue}"
                    style="padding:8px 10px;cursor:pointer;border-bottom:1px solid #eee">
                    <strong class="text-truncate d-block" style="max-width:250px;">
                        ${baseTerm || 'Products'} ${priceType} $${priceValue}
                    </strong>
                    <small class="text-muted">in Price Filter</small>
                </li>
            </ul>
            <div class='d-flex align-items-center justify-content-center py-3 text-mute'>See More</div>
        `);
          
      
    } else {
        // normal search suggestion request
        
          $.ajax({
              url: "{{ route('ajax.search') }}", // 👈 route define karenge niche
              type: "GET",
              data: {query: query},
              success: function(data){
                  $('#suggestion-box, #suggestion-box1').html(data).show();
              }
          });
      //  else {
      //     $('#suggestion-box').hide();
      // }
    }
});

$(document).on('click', '.suggestion-item', function(e) {
    let baseTerm = $(this).data('term');
    let priceType = $(this).data('type');
    let priceValue = $(this).data('value');

    console.log(baseTerm);
    console.log(priceType);
    console.log(priceValue);
    
    
    
    if (priceType && priceValue) {

      window.location.href = '/products/' + baseTerm + '/' + priceType + '/' + priceValue;

        // Filtered price search
        
      }
     else {
    let material = $(this).data('material');

     if (/silk/i.test(material)) {
        window.location.href = '/products/silk';
    } 
    else if (/cotton/i.test(material)) {
        window.location.href = '/products/cotton';
    } 
    else if (/tussar/i.test(material)) {
        window.location.href = '/products/Tussar silk';
    } 
    else if (/linen/i.test(material)) {
        window.location.href = '/products/Linen';
    }
    else if (/saree/i.test(material)) {
        window.location.href = '/products/new';
    } 
    else {
        // agar koi match nahi mila to default route
        window.location.href = '/products/cat';
    } // 👈 redirect to 
    }
});

</script>

<script>
  $(document).on("click","#pop",function(){
 window.open("{{ route('pop') }}", "_blank");

  });
</script>




  
</body>
</html>