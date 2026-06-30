<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
  <title>Three Star Filling - Sales Records</title>
  
  <link href="{{ asset('assets/css/pace.min.css') }}" rel="stylesheet" />
  <script src="{{ asset('assets/js/pace.min.js') }}"></script>
  <link rel="icon" href="{{ asset('assets/images/favicon.ico') }}" type="image/x-icon" />
  <link href="{{ asset('assets/plugins/simplebar/css/simplebar.css') }}" rel="stylesheet" />
  <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet" />
  <link href="{{ asset('assets/css/animate.css') }}" rel="stylesheet" type="text/css" />
  <link href="{{ asset('assets/css/icons.css') }}" rel="stylesheet" type="text/css" />
  <link href="{{ asset('assets/css/sidebar-menu.css') }}" rel="stylesheet" />
  <link href="{{ asset('assets/css/app-style.css') }}" rel="stylesheet" />

  <style>
    .card { background-color: #2c2c2da1; }
    #sidebar-wrapper { background-color: #2c2c2d78; }
    .sidebar-menu li a { color: #ecf0f1; }
    .sidebar-menu li a:hover { background-color: #2c2c2d; color: #ffffff; }
    /* Table Styling to match your theme */
    .table thead th { border-top: none; color: #fff; }
    .table td { color: #ddd; vertical-align: middle; }
    .badge-diesel { background-color: #ffffff; color: #333; }
    .badge-petrol { background-color: rgba(255, 255, 255, 0.5); color: #fff; }

        
    /* Modal Input Fixes */
    .modal-content { color: #333 !important; } 
    .modal-body label { color: #000 !important; font-weight: bold; }
    .modal-body .form-control { background-color: #fff !important; color: #000 !important; border: 1px solid #ced4da !important; }
    .modal-body .form-control[readonly] { background-color: #e9ecef !important; }
    
    #sidebar-wrapper {
    background-color: rgba(0, 0, 0, 0.5);
    border-right: 1px solid rgba(255, 255, 255, 0.1);
    width: 240px;
    position: fixed;
    top: 0;
    bottom: 0;
    left: 0;
    overflow-y: auto; /* This enables scrolling inside the sidebar */
    z-index: 1000;
}

/* Optional: Make the scrollbar look cleaner in dark mode */
#sidebar-wrapper::-webkit-scrollbar {
    width: 5px;
}
#sidebar-wrapper::-webkit-scrollbar-thumb {
    background: rgba(255, 255, 255, 0.2);
}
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
      <li class="active"><a href="/sales"><i class="zmdi zmdi-shop"></i> <span>Sales</span></a></li>
                          <li><a href="/expenses"><i class="zmdi zmdi-receipt"></i> <span>Expense</span></a></li>

      <li><a href="/employees"><i class="zmdi zmdi-accounts"></i> <span>Employees</span></a></li>
      <li><a href="/vehicles"><i class="zmdi zmdi-car"></i> <span>Vehicles</span></a></li>
      <li><a href="/customers"><i class="zmdi zmdi-accounts-list"></i> <span>Customers</span></a></li>
      <li><a href="/fuel"><i class="zmdi zmdi-gas-station"></i> <span>Fuel</span></a></li>
      <li><a href="/transactions"><i class="zmdi zmdi-swap"></i> <span>Transactions</span></a></li>
      <li ><a href="/reports"><i class="zmdi zmdi-chart"></i> <span>Sales Report</span></a></li>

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


    <header class="topbar-nav">
      <nav class="navbar navbar-expand fixed-top">
        <ul class="navbar-nav mr-auto align-items-center">
          <li class="nav-item">
            <a class="nav-link toggle-menu" href="javascript:void();"><i class="icon-menu menu-icon"></i></a>
          </li>
        </ul>
      </nav>
    </header>

    <div class="clearfix"></div>

    <div class="content-wrapper">
      <div class="container-fluid">
        <div class="row mt-3">
          <div class="col-lg-12">
            <div class="card">
              <div class="card-header text-uppercase">Recent Fuel Sales</div>
              <div class="card-body">
                <div class="table-responsive">
                  <table class="table table-hover">
                    <thead>
                      <tr>
                        <th>ID</th>
                        <th>Customer</th>
                        <th>Fuel Type</th>
                        <th>Liters</th>
                        <th>Price/L</th>
                        <th>Total Amount</th>
                        <th>Date</th>
                      </tr>
                    </thead>
                    <tbody>
                      @foreach($sales as $sale)
                      <tr>
                        <td>#{{ $sale->sale_id }}</td>
                        <td>{{ $sale->Customer_id }}</td>
                        <td>
                           <span class="badge {{ strtolower($sale->fuel_type) == 'diesel' ? 'badge-diesel' : 'badge-petrol' }}">
                             {{ $sale->fuel_type }}
                           </span>
                        </td>
                        <td>{{ $sale->liters }} L</td>
                        <td>{{ $sale->price_per_liter }}</td>
                        <td><strong>PKR {{ number_format($sale->total_amount, 2) }}</strong></td>
                        <td>{{ $sale->sale_date }}</td>
                      </tr>
                      @endforeach
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div></div>
    </div>

    <footer class="footer">
      <div class="container"><div class="text-center">Copyright © 2025 Three Star Filling</div></div>
    </footer>
  </div>

  <script src="{{ asset('assets/js/jquery.min.js') }}"></script>
  <script src="{{ asset('assets/js/popper.min.js') }}"></script>
  <script src="{{ asset('assets/js/bootstrap.min.js') }}"></script>
  <script src="{{ asset('assets/js/sidebar-menu.js') }}"></script>
  <script src="{{ asset('assets/js/app-script.js') }}"></script>
</body>
</html>