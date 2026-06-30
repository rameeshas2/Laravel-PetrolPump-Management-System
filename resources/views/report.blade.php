<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <title>Three Star - Sales Report</title>
  <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet"/>
  <link href="{{ asset('assets/css/icons.css') }}" rel="stylesheet" type="text/css"/>
  <link href="{{ asset('assets/css/app-style.css') }}" rel="stylesheet"/>
  <link href="{{ asset('assets/css/sidebar-menu.css') }}" rel="stylesheet"/>
  
  <style>
    .table { background-color: rgba(58, 59, 60, 0.6) !important; color: #f8f9fa; backdrop-filter: blur(4px); }
    .table thead { background-color: rgba(74, 75, 77, 0.7) !important; }
    #sidebar-wrapper { background-color: rgba(63, 67, 71, 0.75); }
    .container-main { margin-left: 240px; padding: 20px; }

        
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

/* Dropdown (select) background white & text black */
select.form-select {
    background-color: #ffffff !important;
    color: #000000 !important;
}

/* Dropdown options */
select.form-select option {
    background-color: #ffffff !important;
    color: #000000 !important;
}

/* When dropdown is focused */
select.form-select:focus {
    background-color: #ffffff !important;
    color: #000000 !important;
    border-color: #86b7fe;
    box-shadow: none;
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
      <li ><a href="/dashboard"><i class="zmdi zmdi-view-dashboard"></i> <span>Dashboard</span></a></li>
      <li><a href="/inventory"><i class="zmdi zmdi-format-list-bulleted"></i> <span>Inventory</span></a></li>
      <li><a href="/suppliers"><i class="zmdi zmdi-truck"></i> <span>Suppliers</span></a></li>
                    <li><a href="/sales"><i class="zmdi zmdi-shopping-cart"></i> <span>Sales</span></a></li>
                    <li><a href="/expenses"><i class="zmdi zmdi-receipt"></i> <span>Expense</span></a></li>

      <li><a href="/employees"><i class="zmdi zmdi-accounts"></i> <span>Employees</span></a></li>
      <li><a href="/vehicles"><i class="zmdi zmdi-car"></i> <span>Vehicles</span></a></li>
      <li><a href="/customers"><i class="zmdi zmdi-accounts-list"></i> <span>Customers</span></a></li>
      <li><a href="/fuel"><i class="zmdi zmdi-gas-station"></i> <span>Fuel</span></a></li>
      <li><a href="/transactions"><i class="zmdi zmdi-swap"></i> <span>Transactions</span></a></li>
      <li class="active"><a href="/reports"><i class="zmdi zmdi-chart"></i> <span>Sales Report</span></a></li>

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


    <div class="container-main">
        <h2 class="text-center mb-4 text-white">Fuel Station Sales Reports</h2>

        <form action="{{ route('reports.index') }}" method="GET" class="text-center mb-4">
            <div class="btn-group mb-2">
                <button type="submit" name="report_type" value="weekly" class="btn btn-primary">Weekly Report</button>
                <button type="submit" name="report_type" value="monthly" class="btn btn-dark">Monthly Report</button>
                <button type="submit" name="report_type" value="custom" class="btn btn-success">Custom Report</button>
            </div>

            <input type="date" name="custom_date" class="form-control mt-2 mx-auto" style="max-width: 250px;" value="{{ $customDate }}">

            <select name="fuel_type" class="form-select mt-2 mx-auto" style="max-width: 250px;">
                <option value="">All Fuel Types</option>
                <option value="Petrol" {{ $fuelType == 'Petrol' ? 'selected' : '' }}>Petrol</option>
                <option value="Diesel" {{ $fuelType == 'Diesel' ? 'selected' : '' }}>Diesel</option>
                <option value="Hi-octane" {{ $fuelType == 'Hi-octane' ? 'selected' : '' }}>Hi-octane</option>
            </select>
        </form>

        @if($results && $results->count() > 0)
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        @if($reportType === 'weekly')
                            <tr><th>Week</th><th>Start</th><th>End</th><th>Sales</th><th>Amount (PKR)</th></tr>
                        @elseif($reportType === 'monthly')
                            <tr><th>Month</th><th>Total Sales</th><th>Total Amount (PKR)</th></tr>
                        @else
                            <tr><th>Date</th><th>Type</th><th>Liters</th><th>Total (PKR)</th></tr>
                        @endif
                    </thead>
                    <tbody>
                        @foreach($results as $row)
                            <tr>
                                @if($reportType === 'weekly')
                                    <td>{{ $row->week_number }}</td>
                                    <td>{{ $row->week_start }}</td>
                                    <td>{{ $row->week_end }}</td>
                                    <td>{{ $row->total_sales }}</td>
                                    <td>{{ number_format($row->total_amount, 2) }}</td>
                                @elseif($reportType === 'monthly')
                                    <td>{{ $row->month }}</td>
                                    <td>{{ $row->total_sales }}</td>
                                    <td>{{ number_format($row->total_amount, 2) }}</td>
                                @else
                                    <td>{{ $row->sale_date }}</td>
                                    <td>{{ $row->fuel_type }}</td>
                                    <td>{{ $row->liters }}</td>
                                    <td>{{ number_format($row->total_amount, 2) }}</td>
                                @endif
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @elseif($reportType)
            <div class="alert alert-warning text-center">No records found for this selection.</div>
        @endif
    </div>
</div>

<script src="{{ asset('assets/js/jquery.min.js') }}"></script>
<script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>