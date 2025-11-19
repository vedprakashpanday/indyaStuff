@extends('common.masterlayout')

@push('link')
<style>
.login-section {
  position: relative;
  background: linear-gradient(145deg, #faf6f0, #fffaf2);
  min-height: 75vh;
  display: flex;
  align-items: center;
  justify-content: center;
  overflow: hidden;
  font-family: 'Poppins', sans-serif;
}

/* Decorative border pattern */
.login-section::before {
  content: "";
  position: absolute;
  inset: 0;
  background: url('{{ asset("assets/images/bg-3.jpg") }}') no-repeat center center;
  background-size: cover;
  opacity: 0.45;
  z-index: 0;
}

/* Decorative golden corner motifs */
.mithila-corner {
  position: absolute;
  width: 120px;
  height: 120px;
  background: url('{{ asset("assets/images/bg-1.jpg") }}') no-repeat center;
  background-size: contain;
  opacity: 0.95;
}
.mithila-corner.top-left { top: 0; left: 0; }
.mithila-corner.bottom-right { bottom: 0; right: 0; transform: rotate(180deg); }

/* Login Card */
.login-card {
  position: relative;
  z-index: 2;
  background: #fffaf2;
  border: 1.5px solid #d4c3a3;
  border-radius: 20px;
  box-shadow: 0 8px 25px rgba(0,0,0,0.08);
  padding: 3rem 2rem;
  width: 100%;
  max-width: 420px;
  text-align: center;
  transition: all 0.4s ease;
  opacity: 0.8;
}
.login-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 10px 30px rgba(0,0,0,0.12);
}

/* Title */
.login-card h2 {
  font-family: 'Playfair Display', serif;
  font-weight: 700;
  color: #b38b59;
  margin-bottom: 1rem;
}

/* Inputs */
.login-card .form-control {
  border-radius: 10px;
  border: 1.5px solid #d9c7a8;
  background-color: #fffaf2;
  transition: all 0.3s ease;
}
.login-card .form-control:focus {
  border-color: #b38b59;
  box-shadow: 0 0 8px rgba(179,139,89,0.3);
}

/* Button */
.login-card button {
  background: linear-gradient(90deg, #c3a572, #b38b59);
  color: #fff;
  border: none;
  border-radius: 12px;
  padding: 0.6rem;
  font-weight: 600;
  transition: all 0.3s ease;
}
.login-card button:hover {
  background: linear-gradient(90deg, #b38b59, #9f7c4f);
}

/* Links */
.login-card a {
  color: #b38b59;
  font-weight: 500;
}
</style>
@endpush

@section('main')
<section class="login-section">
  
  <div class="mithila-corner top-left"></div>
  <div class="mithila-corner bottom-right"></div>

  <div class="login-card">
    <h2>Welcome Back</h2>
    <p style="color:#7a6b58; font-size:0.9rem;">Reconnect with your creative journey</p>
    <form class="mt-4" method="POST" action="/ulogin">
      @csrf
      <div class="mb-3 text-start">
        <label for="email" class="form-label fw-semibold">Email</label>
        <input type="email" class="form-control" id="email" placeholder="Enter your email" name="email">
         @error('email')
                    <div class="text-danger">{{ $message }}</div>
                    @enderror
      </div>
      <div class="mb-3 text-start">
        <label for="password" class="form-label fw-semibold">Password</label>
        <input type="password" class="form-control" id="password" placeholder="Enter your password" name="password">
         @error('password')
                    <div class="text-danger">{{ $message }}</div>
                    @enderror
      </div>
      <div class="d-flex justify-content-between align-items-center mb-3">
        <div class="form-check">
          <input class="form-check-input" type="checkbox" id="rememberMe">
          <label class="form-check-label" for="rememberMe">Remember Me</label>
        </div>
        <a href="#">Forgot?</a>
      </div>
      <button type="submit" class="btn w-100">Login</button>
    </form>
    <p class="mt-3 mb-0" style="font-size:0.9rem;">Don’t have an account? <a href="/sign">Sign Up</a></p>
  </div>
</section>
@endsection
