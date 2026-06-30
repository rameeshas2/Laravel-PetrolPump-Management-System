<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta http-equiv="X-UA-Compatible" content="IE=edge"/>
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no"/>
  <title>Three Star Filling - Sign Up</title>
  
  <link href="{{ asset('assets/css/pace.min.css') }}" rel="stylesheet"/>
  <script src="{{ asset('assets/js/pace.min.js') }}"></script>
  <link rel="icon" href="{{ asset('assets/images/favicon.ico') }}" type="image/x-icon">
  <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet"/>
  <link href="{{ asset('assets/css/animate.css') }}" rel="stylesheet" type="text/css"/>
  <link href="{{ asset('assets/css/icons.css') }}" rel="stylesheet" type="text/css"/>
  <link href="{{ asset('assets/css/app-style.css') }}" rel="stylesheet"/>
  
</head>

<body class="bg-theme bg-theme6">

<div id="pageloader-overlay" class="visible incoming">
    <div class="loader-wrapper-outer">
        <div class="loader-wrapper-inner"><div class="loader"></div></div>
    </div>
</div>
<div id="wrapper">

  <div class="card card-authentication1 mx-auto my-4">
    <div class="card-body">
     <div class="card-content p-2">
      <div class="text-center">
        <img src="{{ asset('assets/images/logo-icon.png') }}" alt="logo icon">
      </div>
      <div class="card-title text-uppercase text-center py-3">Sign Up</div>

        @if ($errors->any())
            <div class="alert alert-danger p-2">
                <ul class="mb-0" style="list-style: none; padding: 0;">
                    @foreach ($errors->all() as $error)
                        <li><small>{{ $error }}</small></li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register.post') }}">
            @csrf
            
            <div class="form-group">
                <label for="exampleInputName" class="sr-only">Name</label>
                <div class="position-relative has-icon-right">
                    <input type="text" name="name" id="exampleInputName" class="form-control input-shadow" placeholder="Enter Your Name" value="{{ old('name') }}" required>
                    <div class="form-control-position">
                        <i class="icon-user"></i>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label for="exampleInputEmailId" class="sr-only">Email ID</label>
                <div class="position-relative has-icon-right">
                    <input type="email" name="email" id="exampleInputEmailId" class="form-control input-shadow" placeholder="Enter Your Email ID" value="{{ old('email') }}" required>
                    <div class="form-control-position">
                        <i class="icon-envelope-open"></i>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label for="exampleInputPassword" class="sr-only">Password</label>
                <div class="position-relative has-icon-right">
                    <input type="password" name="password" id="exampleInputPassword" class="form-control input-shadow" placeholder="Choose Password" required>
                    <div class="form-control-position">
                        <i class="icon-lock"></i>
                    </div>
                </div>
            </div>
            
            <div class="form-group">
               <div class="icheck-material-white">
                   <input type="checkbox" id="user-checkbox" checked="" required />
                   <label for="user-checkbox">I Agree With Terms & Conditions</label>
               </div>
            </div>
            
            <button type="submit" class="btn btn-light btn-block waves-effect waves-light">Sign Up</button>
            
            <div class="text-center mt-3">Sign Up With</div>
            
            <div class="form-row mt-4">
                <div class="form-group mb-0 col-6">
                    <button type="button" class="btn btn-light btn-block"><i class="fa fa-facebook-square"></i> Facebook</button>
                </div>
                <div class="form-group mb-0 col-6 text-right">
                    <button type="button" class="btn btn-light btn-block"><i class="fa fa-twitter-square"></i> Twitter</button>
                </div>
            </div>
        </form>
       </div>
      </div>
      <div class="card-footer text-center py-3">
        <p class="text-warning mb-0">Already have an account? <a href="{{ route('login') }}"> Sign In here</a></p>
      </div>
    </div>
    
    <a href="javaScript:void();" class="back-to-top"><i class="fa fa-angle-double-up"></i> </a>
  
  </div><script src="{{ asset('assets/js/jquery.min.js') }}"></script>
  <script src="{{ asset('assets/js/popper.min.js') }}"></script>
  <script src="{{ asset('assets/js/bootstrap.min.js') }}"></script>
  
  <script src="{{ asset('assets/js/sidebar-menu.js') }}"></script>
  
  <script src="{{ asset('assets/js/app-script.js') }}"></script>
  
</body>
</html>