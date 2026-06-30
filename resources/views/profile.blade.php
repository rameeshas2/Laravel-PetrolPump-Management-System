<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no"/>
    <title>Profile - Three Star Filling</title>
    <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet"/>
    <link href="{{ asset('assets/css/animate.css') }}" rel="stylesheet" type="text/css"/>
    <link href="{{ asset('assets/css/icons.css') }}" rel="stylesheet" type="text/css"/>
    <link href="{{ asset('assets/css/sidebar-menu.css') }}" rel="stylesheet"/>
    <link href="{{ asset('assets/css/app-style.css') }}" rel="stylesheet"/>
    <style>
        .bg-theme6 { background-image: url('{{ asset("assets/images/bg-themes/6.png") }}'); }

        #sidebar-wrapper {
    position: fixed;
    top: 0;
    left: 0;
    height: 100vh; /* Full viewport height */
    width: 240px;
    background: rgba(0, 0, 0, 0.5);
    overflow-y: auto; /* Enables scrolling */
    z-index: 1000;
}

/* Optional: Hide scrollbar track but keep functionality */
#sidebar-wrapper::-webkit-scrollbar {
    width: 4px;
}
#sidebar-wrapper::-webkit-scrollbar-thumb {
    background: rgba(255, 255, 255, 0.2);
}
        /* Add your custom modal/table styles here */
    </style>
</head>

<body class="bg-theme bg-theme6">
<div id="wrapper">

  <div id="sidebar-wrapper">
    <div class="brand-logo">
      <a href="/dashboard">
        <img src="{{ asset('assets/images/logo-icon.png') }}" class="logo-icon" alt="logo icon">
        <h5 class="logo-text">Three Star Filling</h5>
      </a>
    </div>
    <ul class="sidebar-menu">
      <li class="sidebar-header">MAIN NAVIGATION</li>
      <li><a href="/dashboard"><i class="zmdi zmdi-view-dashboard"></i> <span>Dashboard</span></a></li>
      <li><a href="/inventory"><i class="zmdi zmdi-format-list-bulleted"></i> <span>Inventory</span></a></li>
      <li><a href="/suppliers"><i class="zmdi zmdi-truck"></i> <span>Suppliers</span></a></li>
                    <li><a href="/sales"><i class="zmdi zmdi-shopping-cart"></i> <span>Sales</span></a></li>
                    <li><a href="/expenses"><i class="zmdi zmdi-receipt"></i> <span>Expense</span></a></li>

      <li><a href="/employees"><i class="zmdi zmdi-accounts"></i> <span>Employees</span></a></li>
      <li><a href="/vehicles"><i class="zmdi zmdi-car"></i> <span>Vehicles</span></a></li>
      <li><a href="/customers"><i class="zmdi zmdi-accounts-list"></i> <span>Customers</span></a></li>
      <li><a href="/fuel"><i class="zmdi zmdi-gas-station"></i> <span>Fuel</span></a></li>
      <li><a href="/transactions"><i class="zmdi zmdi-swap"></i> <span>Transactions</span></a></li>
      <li><a href="/reports"><i class="zmdi zmdi-chart"></i> <span>Sales Report</span></a></li>

      <li class="sidebar-header">ACCOUNT</li>
  @guest
    <li><a href="{{ route('login') }}"><i class="zmdi zmdi-sign-in"></i> <span>Login</span></a></li>
    <li><a href="{{ route('register') }}"><i class="zmdi zmdi-assignment"></i> <span>Register</span></a></li>
  @else
    <li><a href="/profile"><i class="zmdi zmdi-face"></i> <span>Profile</span></a></li>
<li>
  <a href="javascript:void(0);" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
    <i class="zmdi zmdi-power"></i> <span>Logout</span>
  </a>
</li>

<form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
    @csrf
</form>  @endguest
    </ul>
  </div>

    <div class="content-wrapper">
    <div class="container-fluid">
        <div class="row mt-3">
            <div class="col-lg-4">
                <div class="card profile-card-2" style="background-color: rgba(44, 44, 45, 0.6); border: 1px solid rgba(255, 255, 255, 0.1);">
                    <div class="card-img-block" style="background: rgba(0,0,0,0.2); padding: 20px;">
                        <img src="{{ asset('assets/images/logo-icon.png') }}" class="img-fluid" alt="Logo" style="max-height: 100px; display: block; margin: 0 auto;">
                    </div>
                    <div class="card-body pt-5 text-center">
                        <img src="{{ asset('assets/images/profile-image.jpg') }}" alt="profile-image" class="profile" style="border: 3px solid rgba(255,255,255,0.2);">
                        <h5 class="card-title text-white mt-3">{{ $user->name }}</h5>
                        <p class="card-text text-white-50">System Administrator</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="card" style="background-color: rgba(44, 44, 45, 0.6); border: 1px solid rgba(255, 255, 255, 0.1);">
                    <div class="card-body">
                        <ul class="nav nav-tabs nav-tabs-primary top-icon nav-justified" style="border-bottom: 1px solid rgba(255,255,255,0.1);">
                            <li class="nav-item">
                                <a href="javascript:void(0);" data-target="#profile" data-toggle="pill" class="nav-link active text-white"><i class="icon-user"></i> <span>Profile</span></a>
                            </li>
                            <li class="nav-item">
                                <a href="javascript:void(0);" data-target="#edit" data-toggle="pill" class="nav-link text-white"><i class="icon-note"></i> <span>Edit Settings</span></a>
                            </li>
                        </ul>

                        <div class="tab-content p-3">
                            <div class="tab-pane active" id="profile">
                                <h5 class="mb-3 text-white">Account Information</h5>
                                <div class="row">
                                    <div class="col-md-6"><h6 class="text-white">Email:</h6><p class="text-white-50">{{ $user->email }}</p></div>
                                    <div class="col-md-6"><h6 class="text-white">Joined:</h6><p class="text-white-50">{{ $user->created_at->format('M d, Y') }}</p></div>
                                    
                                    <div class="col-md-12 mt-4">
                                        <h5 class="text-white">Recent Login Activity</h5>
                                        <div class="table-responsive">
                                            <table class="table table-hover text-white">
                                                <tbody>
                                                    <tr>
                                                        <td><i class="zmdi zmdi-check-circle text-success"></i> <strong>{{ $user->name }}</strong> logged in from {{ request()->ip() }}</td>
                                                        <td class="text-right">{{ now()->format('H:i') }}</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="tab-pane" id="edit">
                                <form action="{{ route('profile.update') }}" method="POST">
                                    @csrf
                                    <div class="form-group row">
                                        <label class="col-lg-3 col-form-label text-white">Full Name</label>
                                        <div class="col-lg-9">
                                            <input class="form-control bg-transparent text-white border-light" name="name" type="text" value="{{ $user->name }}">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-3 col-form-label text-white">Email</label>
                                        <div class="col-lg-9">
                                            <input class="form-control bg-transparent text-white border-light" name="email" type="email" value="{{ $user->email }}">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-3 col-form-label text-white">New Password</label>
                                        <div class="col-lg-9">
                                            <input class="form-control bg-transparent text-white border-light" name="password" type="password" placeholder="Leave blank to keep current">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-lg-9 ml-auto">
                                            <button type="submit" class="btn btn-light px-5"><i class="icon-lock"></i> Save Changes</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="{{ asset('assets/js/jquery.min.js') }}"></script>
<script src="{{ asset('assets/js/bootstrap.min.js') }}"></script>
<script src="{{ asset('assets/js/app-script.js') }}"></script>
</body>
</html>