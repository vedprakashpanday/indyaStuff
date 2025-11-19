@extends('common.masterlayout')

@push('link')
  
<style>   

    .contact-container {
      max-width: 1200px;
      margin: 50px auto;
      background: #fdfbf9;
      border-radius: 20px;
      padding: 40px;
      backdrop-filter: blur(10px);
      box-shadow: 0 0 25px rgba(0, 0, 0, 0.4);
    }

    h2 {
      text-align: center;
      margin-bottom: 30px;
      color: gold;
      font-weight: bold;
      text-shadow: 0 0 10px rgba(255, 215, 0, 0.8);
    }

    .form-control {
      background: rgba(255,255,255,0.1);
      border: 1px solid rgba(255,215,0,0.4);
      color: #fff;
    }

    .form-control:focus {
      background: rgba(255,255,255,0.15);
      border-color: gold;
      box-shadow: 0 0 10px gold;
      color: #fff;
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

    .info-box {
      background: rgba(255,255,255,0.08);
      border: 1px solid rgba(255,215,0,0.3);
      border-radius: 15px;
      padding: 20px;
      text-align: center;
      transition: 0.3s;
    }

    .info-box:hover {
      transform: translateY(-5px);
      box-shadow: 0 0 15px rgba(255, 215, 0, 0.6);
    }

    .info-box i {
      font-size: 30px;
      color: gold;
      margin-bottom: 10px;
    }

    iframe {
      border-radius: 15px;
      width: 100%;
      height: 300px;
      border: none;
      margin-top: 20px;
    }
  </style>



@endpush



@section('main')


<section class="bg-white py-3">
<div class="container contact-container col-11">
  <h2>📞 Contact Us</h2>

  <div class="row g-4">
    <!-- Left: Form -->
    <div class="col-md-7">
      <form>
        <div class="mb-3">
          <input type="text" class="form-control" placeholder="Your Name" required>
        </div>
        <div class="mb-3">
          <input type="email" class="form-control" placeholder="Your Email" required>
        </div>
        <div class="mb-3">
          <input type="text" class="form-control" placeholder="Subject">
        </div>
        <div class="mb-3">
          <textarea class="form-control" rows="5" placeholder="Your Message" required></textarea>
        </div>
        <button class="btn btn-golden w-100">Send Message</button>
      </form>
    </div>

    <!-- Right: Info -->
    <div class="col-md-5">
      <div class="info-box mb-3">
        <i class="bi bi-geo-alt-fill"></i>
        <h6>Address</h6>
        <p><img src="{{ asset('assets/images/india.png') }}" alt="" width="50"><br>India</p>
      </div>
      <div class="info-box mb-3">
        <i class="bi bi-telephone-fill"></i>
        <h6>Call Us / Whatsapp</h6>
        <p>+91 8986235644</p>
      </div>
      <div class="info-box">
        <i class="bi bi-envelope-fill"></i>
        <h6>Email Us</h6>
        <p>indyastuff21@gmail.com</p>
      </div>
    </div>
  </div>

  

</div>
</section>
@endsection