<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no"/>
  <title>Vehicle Management - PSO</title>
  
  <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet"/>
  <link href="{{ asset('assets/css/icons.css') }}" rel="stylesheet" type="text/css"/>
  <link href="{{ asset('assets/css/sidebar-menu.css') }}" rel="stylesheet"/>
  <link href="{{ asset('assets/css/app-style.css') }}" rel="stylesheet"/>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    .modal-body .form-control { color: #212529 !important; background-color: #fff !important; border: 1px solid #ced4da !important; }
    #sidebar-wrapper { width: 240px; position: fixed; height: 100vh; background-color: rgba(29, 29, 29, 0.69); z-index: 1030; }
    .main-content { margin-left: 240px; padding: 80px 20px; min-height: 100vh; }
    .table { background-color: rgba(29, 29, 29, 0.69) !important; color: #f8f9fa; }
    .table tbody tr:hover { background-color: rgba(50, 47, 47, 0.6); }

        
    /* Modal Input Fixes */
    .modal-content { color: #333 !important; } 
    .modal-body label { color: #000 !important; font-weight: bold; }
    .modal-body .form-control { background-color: #fff !important; color: #000 !important; border: 1px solid #ced4da !important; }
    .modal-body .form-control[readonly] { background-color: #e9ecef !important; }

    /* Fix for Modal Header and Cross Button */
.modal-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
}

/* Ensure the X button doesn't have a weird border */
.btn-close:focus {
    box-shadow: none;
    outline: none;
}

/* Force modal text to be readable */
.modal-body label {
    color: #333 !important;
    font-weight: 600;
    text-transform: uppercase;
    font-size: 11px;
}

/* Make Action Buttons Pop */
.btn-sm {
    border-radius: 4px;
    text-transform: uppercase;
    font-weight: bold;
    font-size: 10px;
    letter-spacing: 0.5px;
}

.btn-primary { box-shadow: 0 4px 15px rgba(0, 123, 255, 0.3); }
.btn-danger { box-shadow: 0 4px 15px rgba(220, 53, 69, 0.3); }
.btn-success { box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3); }

/* Ensure Sidebar stays on top */
#sidebar-wrapper {
    box-shadow: 5px 0 15px rgba(0,0,0,0.5);
}

/* Optional: Make the scrollbar look cleaner in dark mode */
#sidebar-wrapper::-webkit-scrollbar {
    width: 5px;
}
#sidebar-wrapper::-webkit-scrollbar-thumb {
    background: rgba(255, 255, 255, 0.2);
}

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

/* Add/Edit Vehicle modal dropdowns */
#addVehicleModal select.form-control,
#editVehicleModal select.form-control {
    background-color: #fff !important;  /* white background */
    color: #000 !important;             /* black text */
}

/* Options inside dropdowns */
#addVehicleModal select.form-control option,
#editVehicleModal select.form-control option {
    background-color: #fff !important;
    color: #000 !important;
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
      <li><a href="/suppliers"><i class="zmdi zmdi-truck"></i> <span>Suppliers</span></a></li>
      <li><a href="/sales"><i class="zmdi zmdi-shopping-cart"></i> <span>Sales</span></a></li>
      <li><a href="/expenses"><i class="zmdi zmdi-receipt"></i> <span>Expense</span></a></li>

      <li><a href="/employees"><i class="zmdi zmdi-accounts"></i> <span>Employees</span></a></li>
      <li class="active"><a href="/vehicles"><i class="zmdi zmdi-car"></i> <span>Vehicles</span></a></li>
      <li ><a href="/customers"><i class="zmdi zmdi-accounts-list"></i> <span>Customers</span></a></li>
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


  <main class="main-content">
    <div class="container-fluid">
      @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
      @endif

      <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="text-white">Vehicle Information</h3>
        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addVehicleModal">+ Add Vehicle</button>
      </div>

      <div class="table-responsive">
        <table class="table table-bordered">
          <thead>
            <tr>
              <th>Vehicle ID</th>
              <th>Vehicle No</th>
              <th>Customer ID</th>
              <th>Company</th>
              <th>Type</th>
              <th>Fuel ID</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            @foreach($vehicles as $row)
            <tr>
              <td>{{ $row->Vehicle_id }}</td>
              <td>{{ $row->Vehicle_no }}</td>
              <td>{{ $row->Customer_id }}</td>
              <td>{{ $row->Company }}</td>
              <td>{{ $row->Vehicle_Type }}</td>
              <td>{{ $row->Fuel_id }}</td>
              <td>
                <button class="btn btn-primary btn-sm edit-btn" 
                  data-id="{{ $row->Vehicle_id }}"
                  data-no="{{ $row->Vehicle_no }}"
                  data-customer="{{ $row->Customer_id }}"
                  data-company="{{ $row->Company }}"
                  data-type="{{ $row->Vehicle_Type }}"
                  data-fuel="{{ $row->Fuel_id }}">Edit</button>

                <form action="{{ route('vehicles.destroy', $row->Vehicle_id) }}" method="POST" class="d-inline">
                  @csrf @method('DELETE')
                  <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Delete vehicle?')">Delete</button>
                </form>
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </main>

  <div class="modal fade" id="addVehicleModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
      <form action="{{ route('vehicles.store') }}" method="POST" class="modal-content">
        @csrf
        <div class="modal-header bg-success text-white">
    <h5 class="modal-title">Add New Vehicle</h5>
    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
</div>
        <div class="modal-body">
          <label>Vehicle ID</label><input type="text" name="Vehicle_id" class="form-control mb-2" required>
          <label>Vehicle No</label><input type="text" name="Vehicle_no" class="form-control mb-2" required>
        
          <label>Customer ID</label>
        <select name="Customer_id" class="form-control mb-2" required>
          <option value="">Select Customer</option>
          @foreach($customers as $customer)
            <option value="{{ $customer->Customer_id }}">{{ $customer->Customer_id }} - {{ $customer->Customer_name }}</option>
          @endforeach
        </select>
        
        <label>Company</label><input type="text" name="Company" class="form-control mb-2" required>
          <label>Vehicle Type</label><input type="text" name="Vehicle_Type" class="form-control mb-2" required>
        <label>Fuel ID</label>
                <select name="Fuel_id" class="form-control mb-2" required>
                  <option value="">Select Fuel</option>
                  @foreach($fuels as $fuel)
                    <option value="{{ $fuel->Fuel_id }}">{{ $fuel->Fuel_id }} - {{ $fuel->Fuel_Type }}</option>
                  @endforeach
                </select>
        </div>
        <div class="modal-footer"><button type="submit" class="btn btn-success w-100">Add Vehicle</button></div>
      </form>
    </div>
  </div>

  <div class="modal fade" id="editVehicleModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
      <form id="editForm" method="POST" class="modal-content">
        @csrf @method('PUT')
        <div class="modal-header bg-primary d-flex align-items-center justify-content-between">
            <h5 class="modal-title text-white">Edit Vehicle</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <label>Vehicle ID</label><input type="text" id="e_id" class="form-control mb-2" readonly>
          <label>Vehicle No</label><input type="text" name="Vehicle_no" id="e_no" class="form-control mb-2" required>
<label>Customer ID</label>
        <select name="Customer_id" id="e_customer" class="form-control mb-2" required>
          <option value="">Select Customer</option>
          @foreach($customers as $customer)
            <option value="{{ $customer->Customer_id }}">{{ $customer->Customer_id }} - {{ $customer->Customer_name }}</option>
          @endforeach
        </select>
          <label>Company</label><input type="text" name="Company" id="e_company" class="form-control mb-2" required>
          <label>Vehicle Type</label><input type="text" name="Vehicle_Type" id="e_type" class="form-control mb-2" required>

        <label>Fuel ID</label>
        <select name="Fuel_id" id="e_fuel" class="form-control mb-2" required>
          <option value="">Select Fuel</option>
          @foreach($fuels as $fuel)
            <option value="{{ $fuel->Fuel_id }}">{{ $fuel->Fuel_id }} - {{ $fuel->Fuel_Type }}</option>
          @endforeach
        </select>
              </div>
        <div class="modal-footer"><button type="submit" class="btn btn-primary w-100">Update Vehicle</button></div>
      </form>
    </div>
  </div>

</div>

<script src="{{ asset('assets/js/jquery.min.js') }}"></script>
<script src="{{ asset('assets/js/app-script.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
$(document).on('click', '.edit-btn', function() {
    let id = $(this).data('id');
    $('#editForm').attr('action', '/vehicles/' + id);
    $('#e_id').val(id);
    $('#e_no').val($(this).data('no'));
    $('#e_company').val($(this).data('company'));
    $('#e_type').val($(this).data('type'));

    // Pre-select customer
    $('#e_customer').val($(this).data('customer'));

    // Pre-select fuel
    $('#e_fuel').val($(this).data('fuel'));

    new bootstrap.Modal($('#editVehicleModal')).show();
  });
</script>

</body>
</html>