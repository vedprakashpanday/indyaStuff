@extends('common.adminmaster')

@section('main')
 <!-- Main -->
  <div class="main-content">
    <h4 class="fw-bold text-dark">Welcome Back, Ved</h4>
    <p>Here’s your golden empire overview.</p>

    <div class="row g-4 mt-4"  >
      <div class="col-md-3" style="z-index: -1">
        <div class="card p-4 text-center" >
          <i class="bi bi-people fs-1 text-warning"></i>
          <h6 class="mt-2">Users</h6>
          <h4 class="fw-bold">1,245</h4>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card p-4 text-center" style="z-index: -1">
          <i class="bi bi-cart fs-1 text-warning"></i>
          <h6 class="mt-2">Orders</h6>
          <h4 class="fw-bold">980</h4>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card p-4 text-center" style="z-index: -1">
          <i class="bi bi-currency-dollar fs-1 text-warning"></i>
          <h6 class="mt-2">Revenue</h6>
          <h4 class="fw-bold">$42.5K</h4>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card p-4 text-center" style="z-index: -1">
          <i class="bi bi-star fs-1 text-warning"></i>
          <h6 class="mt-2">Feedback</h6>
          <h4 class="fw-bold">327</h4>
        </div>
      </div>
    </div>
  </div>


 @endsection
