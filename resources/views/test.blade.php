<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>My Profile | Luxe Collection</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

  <style>
    body {
      background-color: #fff8f3;
      font-family: 'Poppins', sans-serif;
      color: #333;
    }
    .profile-container {
      display: flex;
      margin: 40px auto;
      max-width: 1200px;
    }
    .sidebar {
      width: 260px;
      background: #fff;
      border-radius: 15px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.08);
      padding: 25px;
      height: fit-content;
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

    .content-area {
      flex: 1;
      margin-left: 30px;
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

    table.dataTable thead {
      background-color: #fff5e1;
      color: #b8860b;
      font-weight: 600;
    }

    .text-gold {
  color: #b8860b !important;
}

.card:hover {
  transform: translateY(-5px);
  transition: all 0.3s ease;
  box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}
  </style>
</head>
<body>

  <div class="profile-container">
    <!-- Sidebar -->
    <div class="sidebar">
      <h4>My Account</h4>
      <ul>
        <li class="active" data-target="#dashboard">Dashboard</li>
        <li data-target="#addresses">Addresses</li>
        <li data-target="#orders">Orders</li>
        <li data-target="#wishlist">Wishlist</li>
        <li data-target="#profile">Profile</li>
        <li data-target="#password">Change Password</li>
      </ul>
    </div>

    <!-- Content -->
    <div class="content-area">

      <!-- Dashboard -->
<div class="section active" id="dashboard">
  <h4 class="mb-4 text-gold">Welcome, Riya Sharma ✨</h4>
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

      <!-- Orders -->
      <div class="section" id="orders">
        <h4 class="text-gold mb-3">My Orders</h4>
        <table id="orderTable" class="table table-striped table-bordered">
          <thead>
            <tr>
              <th>Order ID</th>
              <th>Date</th>
              <th>Product</th>
              <th>Amount</th>
              <th>Status</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>#1001</td>
              <td>2025-10-01</td>
              <td>Banarasi Saree</td>
              <td>₹5499</td>
              <td><span class="badge bg-success">Delivered</span></td>
              <td><button class="btn btn-gold btn-sm">View</button></td>
            </tr>
            <tr>
              <td>#1002</td>
              <td>2025-10-11</td>
              <td>Kundan Necklace</td>
              <td>₹7999</td>
              <td><span class="badge bg-warning text-dark">Shipped</span></td>
              <td><button class="btn btn-gold btn-sm">View</button></td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Wishlist -->
      <div class="section" id="wishlist">
        <h4 class="text-gold mb-3">My Wishlist</h4>
        <div class="row g-4">
          <div class="col-md-4">
            <div class="card border-0 shadow-sm">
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
        <div class="mt-4 text-center">
          <a href="wishlist.html" class="btn btn-gold">Go to Wishlist Page</a>
        </div>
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
    });
  </script>

</body>
</html>
