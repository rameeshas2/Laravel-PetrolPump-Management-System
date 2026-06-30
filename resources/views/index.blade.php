<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
  <title>Three Star Filling - Dashboard</title>
  
  <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet" />
  <link href="{{ asset('assets/css/icons.css') }}" rel="stylesheet" type="text/css" />
  <link href="{{ asset('assets/css/sidebar-menu.css') }}" rel="stylesheet" />
  <link href="{{ asset('assets/css/app-style.css') }}" rel="stylesheet" />

  <style>
    .card { background-color: rgba(44, 44, 45, 0.6) !important; border: 1px solid rgba(255, 255, 255, 0.1); }
    #sidebar-wrapper { background-color: rgba(0, 0, 0, 0.5); border-right: 1px solid rgba(255, 255, 255, 0.1); width: 240px; }
    .content-wrapper { margin-left: 240px; padding: 20px; transition: all 0.3s; min-height: 100vh; }
    .alert-success { background-color: #28a745 !important; border: none; color: white !important; font-weight: bold; }
    .footer { position: relative; width: 100%; background: rgba(0,0,0,0.2); padding: 15px 0; color: white; }
    .price-input { background: rgba(255, 255, 255, 0.1) !important; color: white !important; border: 1px solid rgba(255,255,255,0.2) !important; }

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
      <li class="active"><a href="/dashboard"><i class="zmdi zmdi-view-dashboard"></i> <span>Dashboard</span></a></li>
      <li><a href="/suppliers"><i class="zmdi zmdi-truck"></i> <span>Suppliers</span></a></li>
                    <li><a href="/sales"><i class="zmdi zmdi-shopping-cart"></i> <span>Sales</span></a></li>
                    <li><a href="/expenses"><i class="zmdi zmdi-receipt"></i> <span>Expense</span></a></li>

      <li><a href="/employees"><i class="zmdi zmdi-accounts"></i> <span>Employees</span></a></li>
      <li><a href="/vehicles"><i class="zmdi zmdi-car"></i> <span>Vehicles</span></a></li>
      <li><a href="/customers"><i class="zmdi zmdi-accounts-list"></i> <span>Customers</span></a></li>
      <li><a href="/fuel"><i class="zmdi zmdi-gas-station"></i> <span>Fuel Orders</span></a></li>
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

      @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
          <i class="zmdi zmdi-check-circle mr-2"></i> {{ session('success') }}
          <button type="button" class="close text-white" data-dismiss="alert">&times;</button>
        </div>
      @endif

      <div class="row mt-3">
        <div class="col-12 col-lg-6 col-xl-3">
          <div class="card shadow-none">
            <div class="card-body">
              <h5 class="text-white mb-0">{{ $total_sales }} <span class="float-right"><i class="zmdi zmdi-shopping-cart"></i></span></h5>
              <div class="progress my-3" style="height:3px;"><div class="progress-bar" style="width: 100%"></div></div>
              <p class="mb-0 text-white small-font">Total Sales Count</p>
            </div>
          </div>
        </div>

        @foreach(['petrol', 'diesel', 'hi-octane'] as $type)
        <div class="col-12 col-lg-6 col-xl-3">
          <div class="card shadow-none">
            <div class="card-body">
              <form action="{{ route('price.update') }}" method="POST">
                @csrf
                <input type="hidden" name="fuel_type" value="{{ $type }}">
                <h5 class="text-white mb-0">PKR {{ number_format($prices[$type] ?? 0, 2) }}</h5>
                <div class="input-group mt-2">
                  <input type="number" step="0.01" name="new_price" class="form-control form-control-sm price-input" value="{{ $prices[$type] ?? 0 }}" required>
                  <div class="input-group-append">
                    <button class="btn btn-light btn-sm" type="submit">UPDATE</button>
                  </div>
                </div>
                <div class="progress my-3" style="height:3px;"><div class="progress-bar" style="width: 70%"></div></div>
                <p class="mb-0 text-white small-font text-uppercase">{{ $type }} Price Today</p>
              </form>
            </div>
          </div>
        </div>
        @endforeach
      </div>

      <div class="row">
        <div class="col-12 col-lg-8">
          <div class="card">
            <div class="card-header text-white border-0">Fuel Stock Levels (Litres)</div>
            <div class="card-body">
              <div class="chart-container-1" style="height: 300px;">
                <canvas id="stockChart"></canvas>
              </div>
            </div>
          </div>
        </div>
        <div class="col-12 col-lg-4">
          <div class="card">
            <div class="card-header text-white border-0">Revenue Distribution</div>
            <div class="card-body">
              <div class="chart-container-2" style="height: 300px;">
                <canvas id="monthlyPieChart"></canvas>
              </div>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>

  <footer class="footer">
    <div class="container text-center">
      <small>Copyright © 2025 Meerab Kashif, Rameesha Shahid</small>
    </div>
  </footer>

</div>

<script src="{{ asset('assets/js/jquery.min.js') }}"></script>
<script src="{{ asset('assets/js/bootstrap.min.js') }}"></script>
<script src="{{ asset('assets/plugins/Chart.js/Chart.min.js') }}"></script>

<script>
  $(function() {
    // 1. Stock Bar Chart
    new Chart(document.getElementById('stockChart'), {
      type: 'bar',
      data: {
        labels: ['Petrol', 'Diesel', 'Hi-Octane'],
        datasets: [{
          label: 'Liters',
          data: [{{ $stockLevels['petrol'] }}, {{ $stockLevels['diesel'] }}, {{ $stockLevels['hiOctane'] }}],
          backgroundColor: ['#ffffff', 'rgba(255, 255, 255, 0.5)', 'rgba(255, 255, 255, 0.2)'],
          borderColor: '#fff', 
          borderWidth: 1
        }]
      },
      options: { 
        maintainAspectRatio: false, 
        legend: { display: false },
        scales: { 
          yAxes: [{ ticks: { fontColor: "#ddd", beginAtZero: true } }], 
          xAxes: [{ ticks: { fontColor: "#ddd" } }] 
        } 
      }
    });

    // 2. Revenue Pie Chart
    new Chart(document.getElementById('monthlyPieChart'), {
      type: 'pie',
      data: {
        labels: ['Petrol', 'Diesel', 'Hi-Octane'],
        datasets: [{
          data: [660000, 622000, 33000],
          backgroundColor: ['#ffffff', 'rgba(255, 255, 255, 0.7)', 'rgba(255, 255, 255, 0.4)'],
          borderWidth: 1
        }]
      },
      options: { 
        maintainAspectRatio: false, 
        legend: { position: 'bottom', labels: { fontColor: "#ddd" } } 
      }
    });
  });
</script>
</body>
</html>