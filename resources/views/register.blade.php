@extends('common.masterlayout')

@push('link')
<style>
  /* ==== MITHILA REGISTRATION STYLING ==== */
  .register-section {
    background: linear-gradient(135deg, #faf6f0, #fffaf2);
    min-height: 100vh;
    position: relative;
    font-family: 'Poppins', sans-serif;
    overflow: hidden;
  }

  /* Subtle Mithila pattern background */
  .register-section::before {
    content: "";
    position: absolute;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background: url('{{ asset("assets/images/bg-3.jpg") }}') no-repeat center center;
    opacity: 0.45;
   
  }

  .register-card {
    background: #fffaf2;
    border-radius: 1rem;
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    overflow: hidden;
    z-index: 2;
    position: relative;
  }

  .register-image {
    background: url('{{ asset("assets/images/login12.jpg") }}') center/cover no-repeat;
    min-height: 100%;
    position: relative;
  }

  /* Add a luxury gold overlay on image */
  .register-image::after {
    content: "";
    position: absolute;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background: linear-gradient(to bottom right, rgba(250,246,240,0.4), rgba(255,250,242,0.5));
    mix-blend-mode: multiply;
  }

  .register-card h2 {
    color: #4a3b2e;
    font-family: 'Playfair Display', serif;
    font-weight: 700;
  }

  .form-floating label {
    color: #6c584c;
  }

  .form-control:focus {
    border-color: #c1a26b;
    box-shadow: 0 0 8px rgba(193,162,107,0.4);
  }

  .btn-submit {
    background: linear-gradient(90deg, #c1a26b, #a87c4f);
    color: #fff;
    border: none;
    border-radius: 10px;
    transition: all 0.3s ease;
  }

  .btn-submit:hover {
    background: linear-gradient(90deg, #a87c4f, #c1a26b);
    transform: translateY(-2px);
  }

  .btn-reset {
    background-color: #d3c5b3;
    border-radius: 10px;
    color: #4a3b2e;
  }

  .btn-reset:hover {
    background-color: #c1a26b;
    color: #fff;
  }

  .form-check-label {
    color: #5a4632;
  }

  .register-footer a {
    color: #a87c4f;
    text-decoration: none;
  }

  .register-footer a:hover {
    text-decoration: underline;
  }

</style>

<style>
    .btn-gradient {
      background: linear-gradient(90deg, #f0a96a, #d78148);
      border: none;
      transition: all 0.3s ease;
    }
    .btn-gradient:hover {
      background: linear-gradient(90deg, #d78148, #f0a96a);
      transform: scale(1.03);
    }
    .text-gradient {
      background: linear-gradient(90deg, #f0a96a, #d78148);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }
  </style>
@endpush


@section('main')
<section class="py-5 register-section" 
         style="background: linear-gradient(135deg, #f9f5ef 0%, #fffaf4 100%); min-height: 80vh;">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8">
        
        <div class="card border-0 shadow-lg rounded-5 p-4 p-md-5 position-relative" 
             style="backdrop-filter: blur(10px); background: rgba(255, 255, 255, 0.8); border: 1px solid rgba(255,255,255,0.3);">
          
          <!-- Subtle floating shapes -->
          <div class="position-absolute top-0 end-0 translate-middle-y opacity-25" style="width:120px; height:120px; background: radial-gradient(circle, #e2b77f, transparent 70%); border-radius:50%;"></div>
          <div class="position-absolute bottom-0 start-0 opacity-25" style="width:100px; height:100px; background: radial-gradient(circle, #ffdeb9, transparent 70%); border-radius:50%;"></div>
          
          <!-- Header -->
          <div class="text-center mb-4">
            <img src="{{ asset('assets/images/logo.png') }}" alt="Logo" width="80" class="mb-2">
            <h3 class="fw-bold text-dark">Create Your Account</h3>
            <p class="text-muted small mb-0">Join <strong>IndyaStuff</strong> and start your journey today</p>
          </div>

          <!-- Form -->
          <form action="/signup" method="POST">
            @csrf
            <div class="row">
              <div class="col-md-6 mb-3">
                <div class="form-floating">
                  <input type="text" name="name" id="name" class="form-control shadow-sm" placeholder="Name" value="{{ old('name') }}">
                  <label for="name">Full Name</label>
                </div>
                @error('name') <div class="text-danger small">{{ $message }}</div> @enderror
              </div>

              <div class="col-md-6 mb-3">
                <div class="form-floating">
                  <input type="text" name="mobile" id="mobile" class="form-control shadow-sm" placeholder="Mobile" value="{{ old('mobile') }}">
                  <label for="mobile">Mobile Number</label>
                </div>
                @error('mobile') <div class="text-danger small">{{ $message }}</div> @enderror
              </div>
            </div>

            <div class="form-floating mb-3">
              <input type="email" name="email" id="email" class="form-control shadow-sm" placeholder="Email" value="{{ old('email') }}">
              <label for="email">Email Address</label>
              @error('email') <div class="text-danger small">{{ $message }}</div> @enderror
            </div>

            <div class="form-floating mb-3">
              <textarea name="address" id="address" class="form-control shadow-sm" style="height: 90px" placeholder="Full Address">{{ old('address') }}</textarea>
              <label for="address">Full Address</label>
              @error('address') <div class="text-danger small">{{ $message }}</div> @enderror
            </div>

            <div class="row">
              <div class="col-md-6 mb-3">
                <div class="form-floating">
                  <input type="text" name="city" id="city" class="form-control shadow-sm" placeholder="City" value="{{ old('city') }}">
                  <label for="city">City</label>
                </div>
                @error('city') <div class="text-danger small">{{ $message }}</div> @enderror
              </div>

              <div class="col-md-6 mb-3">
                <div class="form-floating">
                  <input type="text" name="pincode" id="pincode" class="form-control shadow-sm" placeholder="Pincode" value="{{ old('pincode') }}">
                  <label for="pincode">Pincode</label>
                </div>
                @error('pincode') <div class="text-danger small">{{ $message }}</div> @enderror
              </div>
            </div>

            <div class="mb-3">
              <label class="form-label fw-semibold d-block mb-2">Gender</label>
              <div class="d-flex gap-3">
                <div class="form-check">
                  <input class="form-check-input" type="radio" name="gender" value="male" id="male">
                  <label class="form-check-label" for="male">Male</label>
                </div>
                <div class="form-check">
                  <input class="form-check-input" type="radio" name="gender" value="male" id="male">
                  <input class="form-check-input" type="radio" name="gender" value="female" id="female" >
                  <label class="form-check-label" for="female">Female</label>
                </div>
                <div class="form-check">
                  <input class="form-check-input" type="radio" name="gender" value="male" id="male">
                  <input class="form-check-input" type="radio" name="gender" value="other" id="other" >
                  <label class="form-check-label" for="other">Other</label>
                </div>
              </div>
              @error('gender') <div class="text-danger small">{{ $message }}</div> @enderror
            </div>

            <div class="row">
              <div class="col-md-6 mb-3">
                <div class="form-floating">
                  <input type="password" name="password" id="password" class="form-control shadow-sm" placeholder="Password">
                  <label for="password">Password</label>
                </div>
                @error('password') <div class="text-danger small">{{ $message }}</div> @enderror
              </div>

              <div class="col-md-6 mb-3">
                <div class="form-floating">
                  <input type="password" name="cpassword" id="cpassword" class="form-control shadow-sm" placeholder="Confirm Password">
                  <label for="cpassword">Confirm Password</label>
                </div>
                @error('cpassword') <div class="text-danger small">{{ $message }}</div> @enderror
              </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mt-4">
              <button type="reset" class="btn btn-outline-secondary px-4 rounded-pill">Reset</button>
              <button type="submit" class="btn btn-gradient px-4 rounded-pill text-white fw-semibold">Register</button>
            </div>

            <p class="text-center mt-3 mb-0 small">
              Already have an account?
              <a href="/login" class="text-decoration-none fw-semibold text-gradient">Login here</a>
            </p>
          </form>
        </div>
      </div>
    </div>
  </div>

  
</section>


@endsection
