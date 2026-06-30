<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title>Three Star Filling - Sign In</title>

  <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet"/>
  <link href="{{ asset('assets/css/icons.css') }}" rel="stylesheet"/>
  <link href="{{ asset('assets/css/sidebar-menu.css') }}" rel="stylesheet"/>
  <link href="{{ asset('assets/css/app-style.css') }}" rel="stylesheet"/>

  <style>
    body {
      background-image: url('{{ asset("pso.jpg") }}');
      background-size: cover;
      background-position: center;
      min-height: 100vh;
    }

    /* Sidebar */
    #sidebar-wrapper {
      width: 240px;
      position: fixed;
      top: 0;
      bottom: 0;
      background-color: rgba(0, 0, 0, 0.6);
      border-right: 1px solid rgba(255,255,255,0.1);
      z-index: 1000;
      overflow-y: auto;
    }

    #sidebar-wrapper::-webkit-scrollbar { width: 5px; }
    #sidebar-wrapper::-webkit-scrollbar-thumb {
      background: rgba(255,255,255,0.2);
    }

    /* Main Area */
    .main-content {
      margin-left: 240px;
      display: flex;
      align-items: center;
      justify-content: center;
      min-height: 100vh;
    }

    /* Login Card */
    .auth-card {
      width: 100%;
      max-width: 400px;
      background: rgba(0,0,0,0.75);
      border-radius: 12px;
      box-shadow: 0 0 20px rgba(0,255,0,0.25);
    }

    .auth-card .form-control {
      background: rgba(255,255,255,0.1);
      border: none;
      color: #fff;
    }

    .auth-card .form-control::placeholder {
      color: #ccc;
    }

    .btn-pso {
      background-color: #00b300;
      color: white;
      font-weight: bold;
    }

    .btn-pso:hover {
      background-color: #009900;
    }

    .logo-icon {
      width: 90px;
      height: 90px;
      border-radius: 50%;
    }
  </style>
</head>

<body class="bg-theme bg-theme6">

<div id="wrapper">

  <!-- Sidebar -->
  <div id="sidebar-wrapper">
    <div class="brand-logo text-center py-4">
      <img src="{{ asset('assets/images/logo-icon.png') }}" class="logo-icon mb-2">
      <h5 class="text-white">Three Star Filling</h5>
    </div>

    <ul class="sidebar-menu">
      <li class="sidebar-header">ACCOUNT</li>
      <li class="active">
        <a href="{{ route('login') }}">
          <i class="zmdi zmdi-sign-in"></i> <span>Login</span>
        </a>
      </li>
      <li>
        <a href="{{ route('register') }}">
          <i class="zmdi zmdi-assignment"></i> <span>Register</span>
        </a>
      </li>
    </ul>
  </div>

  <!-- Main Content -->
  <main class="main-content">
    <div class="auth-card card p-4 text-white">

      <div class="text-center mb-3">
        <img src="{{ asset('assets/images/logo-icon.png') }}" class="logo-icon">
        <h4 class="mt-3">Sign In</h4>
      </div>

      @if ($errors->any())
        <div class="alert alert-danger p-2 small">
          @foreach ($errors->all() as $error)
            <div>{{ $error }}</div>
          @endforeach
        </div>
      @endif

      <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-3">
          <input type="email" name="email" class="form-control" placeholder="Email Address" required>
        </div>

        <div class="mb-3">
          <input type="password" name="password" class="form-control" placeholder="Password" required>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-3">
          <div class="form-check">
            <input type="checkbox" class="form-check-input" name="remember" checked>
            <label class="form-check-label">Remember me</label>
          </div>
          <a href="{{ route('password.request') }}" class="text-info small">Forgot Password?</a>
        </div>

        <button type="submit" class="btn btn-pso w-100">Login</button>
      </form>

      <div class="text-center mt-3 small">
        Don't have an account?
        <a href="{{ route('register') }}" class="text-warning">Register</a>
      </div>

    </div>
  </main>

</div>

<script src="{{ asset('assets/js/jquery.min.js') }}"></script>
<script src="{{ asset('assets/js/bootstrap.min.js') }}"></script>

</body>
</html>
