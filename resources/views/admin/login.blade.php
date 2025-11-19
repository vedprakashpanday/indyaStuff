<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Login | IndyaStuff</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Cinzel:wght@600&family=Poppins:wght@300;400;500&display=swap');

    body {
      margin: 0;
      padding: 0;
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      background: radial-gradient(circle at top left, #1b0f2a, #2b1b38, #0a0612);
      overflow: hidden;
      font-family: 'Poppins', sans-serif;
    }

    /* Animated golden particles background */
    body::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background-image: url('{{asset('assets/images/logo.png')}}');
      background-repeat: repeat;
      background-size: 400px 400px;
      opacity: 0.2;
      animation: move 60s linear infinite;
      z-index: 0;
    }

    @keyframes move {
      from { background-position: 0 0; }
      to { background-position: 1000px 1000px; }
    }

    .login-card {
      position: relative;
      z-index: 1;
      background: rgba(255, 255, 255, 0.07);
      border: 1px solid rgba(255, 215, 0, 0.3);
      box-shadow: 0px 0px 30px rgba(255, 215, 0, 0.15);
      backdrop-filter: blur(15px);
      border-radius: 20px;
      padding: 40px 35px;
      width: 100%;
      max-width: 420px;
      text-align: center;
      color: #fff;
      animation: fadeInUp 1.2s ease-in-out;
    }

    @keyframes fadeInUp {
      0% { opacity: 0; transform: translateY(40px); }
      100% { opacity: 1; transform: translateY(0); }
    }

    .login-header h2 {
      font-family: 'Cinzel', serif;
      color: #ffd700;
      font-weight: 700;
      letter-spacing: 1px;
      font-size: 30px;
    }

    .login-header p {
      font-size: 14px;
      color: #d5c995;
      margin-bottom: 30px;
    }

    .form-control {
      background: rgba(255, 255, 255, 0.1);
      border: 1px solid rgba(255, 215, 0, 0.4);
      color: #fff;
      border-radius: 10px;
      transition: all 0.3s ease;
    }

    .form-control:focus {
      background: rgba(255, 215, 0, 0.15);
      border-color: #ffd700;
      box-shadow: 0 0 10px rgba(255, 215, 0, 0.4);
    }

    .form-label {
      color: #f5deb3;
      font-weight: 500;
      text-align: left;
      width: 100%;
      display: block;
    }

    .toggle-password {
      position: absolute;
      right: 15px;
      top: 43px;
      cursor: pointer;
      color: #f5deb3;
    }

    .btn-login {
      background: linear-gradient(90deg, #cda434, #f8e473, #d6a92b);
      border: none;
      color: #1e130c;
      font-weight: 600;
      padding: 10px 0;
      border-radius: 10px;
      width: 100%;
      transition: all 0.3s ease;
      box-shadow: 0px 0px 10px rgba(255, 215, 0, 0.3);
    }

    .btn-login:hover {
      background: linear-gradient(90deg, #f8e473, #cda434);
      transform: scale(1.03);
      box-shadow: 0px 0px 20px rgba(255, 215, 0, 0.6);
    }

    .login-footer {
      margin-top: 20px;
      font-size: 13px;
      color: #bfa56f;
    }

    .login-footer a {
      color: #ffda6a;
      text-decoration: none;
    }

    .login-footer a:hover {
      text-decoration: underline;
    }

    .glow-ring {
      position: absolute;
      top: -4px;
      left: -4px;
      right: -4px;
      bottom: -4px;
      border-radius: 25px;
      background: linear-gradient(45deg, #f8e473, #cda434, #ffda6a);
      filter: blur(20px);
      opacity: 0.2;
      z-index: -1;
    }
  </style>
</head>
<body>

  <div class="login-card">
    <div class="glow-ring"></div>
    <div class="login-header mb-4">
      <h2><i class="bi bi-shield-lock me-2"></i>Admin Login</h2>
      <p>Access your royal control panel</p>
    </div>  

    <form id="adminLoginForm" method="POST" action="/alogin">
      @csrf
      <div class="mb-3 position-relative">
        <label for="adminEmail" class="form-label">Email address</label>
        <input type="email" id="adminEmail" class="form-control" placeholder="admin@indyastuff.com" required>
      </div>

      <div class="mb-3 position-relative">
        <label for="adminPassword" class="form-label">Password</label>
        <input type="password" id="adminPassword" class="form-control" placeholder="Enter password" required>
        <span class="toggle-password" id="togglePassword"><i class="bi bi-eye-slash"></i></span>
      </div>

      <div class="form-check mb-3 text-start">
        <input class="form-check-input" type="checkbox" id="rememberMe">
        <label class="form-check-label" for="rememberMe">Remember me</label>
      </div>

      <button type="submit" class="btn btn-login">Login</button>
    </form>

    <div class="login-footer">
      <a href="#">Forgot Password?</a>
    </div>
  </div>

  <!-- JS -->
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script>
    $(document).ready(function(){
      // Password toggle
      $('#togglePassword').click(function(){
        const input = $('#adminPassword');
        const icon = $(this).find('i');
        if(input.attr('type') === 'password'){
          input.attr('type','text');
          icon.removeClass('bi-eye-slash').addClass('bi-eye');
        } else {
          input.attr('type','password');
          icon.removeClass('bi-eye').addClass('bi-eye-slash');
        }
      });

      // Fake login validation
      // $('#adminLoginForm').on('submit', function(e){
      //   e.preventDefault();
      //   let email = $('#adminEmail').val().trim();
      //   let password = $('#adminPassword').val().trim();
      //   if(email === '' || password === ''){
      //     alert('Please fill in all fields!');
      //     return;
      //   }

      //   if(email === 'admin@indyastuff.com' && password === 'royal123'){
      //     alert('Welcome, Royal Admin 👑');
      //     window.location.href = '/admin';
      //   } else {
      //     alert('Invalid credentials! Try again.');
      //   }
      // });
    });
  </script>
</body>
</html>
