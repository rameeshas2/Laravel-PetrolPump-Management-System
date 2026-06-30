<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Forgot Password - PSO</title>
  <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet">
  <style>
    body { background-color: #1b1e21; color: white; display: flex; align-items: center; justify-content: center; height: 100vh; }
    .card { background: rgba(255, 255, 255, 0.1); padding: 20px; border-radius: 10px; width: 350px; }
    .form-control { margin-bottom: 15px; }
  </style>
</head>
<body>

<div class="card text-center">
  <h3>Forgot Password</h3>
  <p class="text-muted">Enter your email to recover password</p>

  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  @if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
  @endif

  <form method="POST" action="{{ route('password.email') }}">
    @csrf
    <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
    <button type="submit" class="btn btn-primary w-100">Send Password</button>
  </form>
  
  <div class="mt-3">
    <a href="{{ route('login') }}" class="text-white-50">Back to Login</a>
  </div>
</div>

</body>
</html>