<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>IndyaStuff | Admin</title>
  <link rel="shortcut icon" href="{{ asset('assets/images/logo.png') }}" type="image/x-icon">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">  
  <link rel="stylesheet" href="https://cdn.datatables.net/2.3.4/css/dataTables.dataTables.css" /> 
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

  @stack('link')

  @push('link')
    <style>
    body {
      background: linear-gradient(135deg, #fff8e1, #f9e79f);
      font-family: 'Poppins', sans-serif;
    }

    /* Sidebar */
    .sidebar {
      width: 250px;
      height: 100vh;
      background: linear-gradient(180deg, #f9e79f, #f7dc6f);
      position: fixed;
      top: 0;
      left: 0;
      padding-top: 70px;
      transition: all 0.3s ease;
      box-shadow: 3px 0 10px rgba(0, 0, 0, 0.1);
    }

    .sidebar.collapsed {
      width: 80px;
    }

    .sidebar ul {
      list-style: none;
      padding: 0;
    }

    .sidebar ul li {
      padding: 12px 20px;
      color: #6b4f02;
      font-weight: 500;
      position: relative;
      cursor: pointer;
      transition: background 0.2s;
    }

    .sidebar ul li:hover {
      background: rgba(255, 255, 255, 0.4);
    }

    .sidebar ul li i {
      margin-right: 10px;
      font-size: 1.2rem;
      transition: all 0.3s ease;
    }

    .sidebar.collapsed ul li span {
      display: none;
    }

    .sidebar ul li .submenu {
      list-style: none;
      padding-left: 40px;
      display: none;
    }

    .sidebar ul li.active .submenu {
      display: block;
    }

    .sidebar.collapsed .submenu {
      display: none !important;
    }

    /* Hover submenu when collapsed */
    .sidebar.collapsed ul li:hover .submenu {
      display: block !important;
      position: absolute;
      left: 80px;
      top: 0;
      background: #fdf3c6;
      padding: 10px 15px;
      border-radius: 8px;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
      z-index: 100;
      width:12rem;
    }

    .sidebar ul li .submenu li {
      padding: 8px 10px;
      font-size: 0.9rem;
    }

    .sidebar.collapsed ul li .arrow {
      display: none;
    }

    /* Header */
    .header {
      height: 70px;
      background: linear-gradient(90deg, #f7dc6f, #f9e79f);
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 0 20px;
      position: fixed;
      width: 100%;
      z-index: 10;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }

    .header .logo {
      font-weight: 700;
      color: #6b4f02;
    }

    .header-right i {
      margin-left: 20px;
      font-size: 1.3rem;
      cursor: pointer;
      color: #6b4f02;
      position: relative;
    }

    .dropdown-menu {
      border-radius: 10px;
      background: #fffaf0;
    }

    .dropdown-item:hover {
      background: #f9e79f;
    }

    /* Main content */
    .main-content {
      margin-left: 250px;
      padding: 100px 20px 70px 20px;
      transition: margin-left 0.3s;
    }

    .sidebar.collapsed ~ .main-content {
      margin-left: 80px;
    }

    /* Cards */
    .card {
      border: none;
      border-radius: 20px;
      background: #fff8e1;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
      transition: transform 0.2s;
    }

    .card:hover {
      transform: translateY(-5px);
    }

    .footer {
      text-align: center;
      padding: 10px;
      background: #f7dc6f;
      position: fixed;
      bottom: 0;
      width: 100%;
      font-size: 0.9rem;
      color: #6b4f02;
      font-weight: 500;
    }

    @media (min-width: 768px) {
    .col-md-3 {
        flex: 0 0 auto;
        width: 25%;
        z-index: -1;
    }
}
  </style>

  @endpush
  
 
</head>
<body>

  <!-- Header -->
  <div class="header">
    <div class="d-flex align-items-center">
      <i class="bi bi-list fs-3 me-3" id="toggle-btn" style="cursor:pointer;"></i>
      <a class="navbar-brand p-0 m-0" href="/admin" ><img src="{{ asset('assets/images/logo.png') }}" alt="Logo" style="width:100px;"></a>
      <div class="logo text-dark">IndyaStuff</div>
    </div>
    <div class="header-right d-flex align-items-center">
      <div class="dropdown me-3">
        <i class="bi bi-bell" id="notificationDropdown" data-bs-toggle="dropdown"></i>
        <ul class="dropdown-menu dropdown-menu-end">
          <li><span class="dropdown-item">New Order Received</span></li>
          <li><span class="dropdown-item">5 Users Registered</span></li>
        </ul>
      </div>
      <div class="dropdown">
        <i class="bi bi-person-circle" id="profileDropdown" data-bs-toggle="dropdown"></i>
        <ul class="dropdown-menu dropdown-menu-end">
          <li><span class="dropdown-item">Profile</span></li>
          <li><span class="dropdown-item">Settings</span></li>
          <li><hr class="dropdown-divider"></li>
          <a href="/l" class="text-decoration-none"><li><span class="dropdown-item text-danger">Logout</span></li></a>
        </ul>
      </div>
    </div>
  </div>

  <!-- Sidebar -->
  <div class="sidebar">
    <ul>
      <a href="/admin" class="text-decoration-none"><li><i class="bi bi-house-door"></i> <span>Dashboard</span></li></a>
      <a href="/A-product" class="text-decoration-none"><li><i class="bi bi-people"></i> <span>Users</span></li></a>

      <li class="has-submenu">
        <i class="bi bi-box"></i> <span>Products</span>
        <i class="bi bi-chevron-down float-end arrow"></i>
        <ul class="submenu">
          <a href="/A-product" class="text-decoration-none"><li><i class="bi bi-plus-circle"></i> Add Product</li></a>
          <a href="/apro" class="text-decoration-none"><li><i class="bi bi-info-circle"></i> Product Details</li></a>
        </ul>
      </li>

       <li class="has-submenu">
        <i class="fa-solid fa-list"></i> <span>category</span>
        <i class="bi bi-chevron-down float-end arrow"></i>
        <ul class="submenu">
          <a href="/cat" class="text-decoration-none"><li><i class="bi bi-plus-circle"></i> Add Category</li></a>
          <a href="/catdet" class="text-decoration-none"><li><i class="bi bi-info-circle"></i> Category Details</li></a>
        </ul>
      </li>

       <li class="has-submenu">
        <i class="fa-solid fa-layer-group"></i> <span>Sub-Category</span>
        <i class="bi bi-chevron-down float-end arrow"></i>
        <ul class="submenu">
          <a href="/subcat/subcatp" class="text-decoration-none"><li><i class="bi bi-plus-circle"></i> Add SubCategory</li></a>
          <a href="/subdet" class="text-decoration-none"><li><i class="bi bi-info-circle"></i> Sub-Category Details</li></a>
        </ul>
      </li>

       <li class="has-submenu">
        <i class="fa-solid fa-table"></i> <span>End Category</span>
        <i class="bi bi-chevron-down float-end arrow"></i>
        <ul class="submenu">
          <a href="/subcatend" class="text-decoration-none"><li><i class="bi bi-plus-circle"></i> Add EndCategory</li></a>
          <a href="/apro" class="text-decoration-none"><li><i class="bi bi-info-circle"></i> EndCategory Details</li></a>
        </ul>
      </li>

      <a href="/A-product" class="text-decoration-none"><li><i class="bi bi-cart"></i> <span>Orders</span></li></a>
      <a href="/A-product" class="text-decoration-none"><li><i class="bi bi-graph-up"></i> <span>Reports</span></li></a>
      <a href="/A-product" class="text-decoration-none"><li><i class="bi bi-gear"></i> <span>Settings</span></li></a>
    </ul>
  </div>



@yield('main')

  <div class="footer">
    © 2025 IndyaStuff Admin | Designed by InfoEra
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
   <script src="https://cdn.datatables.net/2.3.4/js/dataTables.js"></script>

   
  @stack('script')
 
  @push('script')
    <script>
    $(document).ready(function(){
         $('#myTable').DataTable();
      // Toggle sidebar
      $("#toggle-btn").click(function(){
        $(".sidebar").toggleClass("collapsed");
        // Close any open submenu when collapsing
        if ($(".sidebar").hasClass("collapsed")) {
          $(".sidebar ul li").removeClass("active");
          $(".submenu").slideUp(200);
        }
      });

      // Expand sidebar if user clicks while collapsed
      $(".sidebar ul li").click(function(e){
        if ($(".sidebar").hasClass("collapsed")) {
          $(".sidebar").removeClass("collapsed");
          e.stopPropagation();
          return;
        }

        // Toggle submenu if has one
        if ($(this).hasClass("has-submenu"))
        {
          $(this).toggleClass("active").find(".submenu").slideToggle(200);
          $(".sidebar ul li").not(this).removeClass("active").find(".submenu").slideUp(200);
        }

        
      });
    });


    
  </script>
  @endpush
</body>
</html>