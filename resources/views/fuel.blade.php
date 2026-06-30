<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta http-equiv="X-UA-Compatible" content="IE=edge"/>
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no"/>
  <title>Three Star Filling - Fuel Management</title>
  
  <link href="{{ asset('assets/css/pace.min.css') }}" rel="stylesheet"/>
  <script src="{{ asset('assets/js/pace.min.js') }}"></script>
  <link rel="icon" href="{{ asset('assets/images/favicon.ico') }}" type="image/x-icon">
  <link href="{{ asset('assets/plugins/simplebar/css/simplebar.css') }}" rel="stylesheet"/>
  <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet"/>
  <link href="{{ asset('assets/css/animate.css') }}" rel="stylesheet" type="text/css"/>
  <link href="{{ asset('assets/css/icons.css') }}" rel="stylesheet" type="text/css"/>
  <link href="{{ asset('assets/css/sidebar-menu.css') }}" rel="stylesheet"/>
  <link href="{{ asset('assets/css/app-style.css') }}" rel="stylesheet"/>

  <style>
    /* Custom Styling to match your theme */
    .card { background-color: rgba(44, 44, 45, 0.63); border: 1px solid rgba(255, 255, 255, 0.1); }
    #sidebar-wrapper { background-color: rgba(44, 44, 45, 0.47); }
    .table { color: #fff; }
    .table thead { background-color: rgba(255, 255, 255, 0.1); }
    .modal-content { background-color: #ffffff; color: #333; }
    .modal-body label { color: #333; font-weight: 600; }
    .btn-purple { background-color: #6f42c1; color: white; }
    .btn-purple:hover { background-color: #5a32a3; color: white; }
        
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

/* Make dropdowns white background with black text */
select.form-select, select.form-select option {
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
      <li><a href="/vehicles"><i class="zmdi zmdi-car"></i> <span>Vehicles</span></a></li>
      <li><a href="/customers"><i class="zmdi zmdi-accounts-list"></i> <span>Customers</span></a></li>
      <li class="active"><a href="/fuel"><i class="zmdi zmdi-gas-station"></i> <span>Fuel Orders</span></a></li>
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

      @if(session('success'))
        <div class="alert alert-success alert-dismissible mt-3" role="alert">
          <button type="button" class="close" data-dismiss="alert">&times;</button>
          <div class="alert-icon"><i class="icon-check"></i></div>
          <div class="alert-message"><span>{{ session('success') }}</span></div>
        </div>
      @endif

      <div class="row mt-3">
        <div class="col-lg-12">
          <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center text-white">
              <h5>Fuel Management</h5>
              <button class="btn btn-success btn-sm" data-toggle="modal" data-target="#addFuelModal">
                <i class="zmdi zmdi-plus"></i> Add New Fuel
              </button>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-hover">
                  <thead>
                    <tr>
                      <th>Fuel ID</th>
                      <th>Type</th>
                      <th>Price/Liter</th>
                      <th>Stock (L)</th>
                      <th>Supplier</th>
                    <th>Transaction</th>
                    <th>Vehicle</th
                      <th>Actions</th>
                    </tr>
                  </thead>
                  <tbody>
                    @forelse($fuels as $fuel)
                <tr>
                    <td>{{ $fuel->Fuel_id }}</td>
                    <td>{{ $fuel->Fuel_Type }}</td>
                    <td>PKR {{ number_format($fuel->Price_per_Liter, 2) }}</td>
                    <td>{{ number_format($fuel->Stock_Available) }} Liters</td>

                    {{-- Supplier name --}}
                    <td>{{ $fuel->supplier->Supplier_name ?? $fuel->Supplier_id }}</td>

                    {{-- Transaction info --}}
                    <td>
                        {{ $fuel->transaction->Transaction_id ?? $fuel->Transaction_id }}
                        @if($fuel->transaction)
                            - Customer: {{ $fuel->transaction->Customer_id }}
                        @endif
                    </td>

                    {{-- Vehicle info --}}
                    <td>
                        {{ $fuel->vehicle->Vehicle_id ?? $fuel->Vehicle_id }}
                        @if($fuel->vehicle)
                            - {{ $fuel->vehicle->Vehicle_no }} ({{ $fuel->vehicle->Vehicle_Type }})
                        @endif
                    </td>

                    <td>
                        <button class="btn btn-purple btn-sm" onclick="editFuel({{ $fuel }})">Edit</button>
                        
                        <form action="{{ route('fuel.destroy', $fuel->Fuel_id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center">No fuel data available.</td>
                </tr>
                @endforelse
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="modal fade" id="addFuelModal">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header bg-success text-white">
          <h5 class="modal-title">Add Fuel Entry</h5>
          <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
        </div>
        <form action="{{ route('fuel.store') }}" method="POST">
          @csrf
          <div class="modal-body">
            <div class="form-group">
              <label>Fuel ID</label>
              <input type="text" name="Fuel_id" class="form-control" required placeholder="F101">
            </div>
            <div class="form-group">
              <label>Fuel Type</label>
              <select name="Fuel_Type" id="add_type" class="form-control" onchange="updatePrice('add')" required>
                <option value="" disabled selected>Select Fuel Type</option>
                <option value="Petrol" data-price="253">Petrol</option>
                <option value="Diesel" data-price="263">Diesel</option>
                <option value="High Octane" data-price="329.88">High Octane</option>
              </select>
            </div>
            <div class="form-group">
              <label>Price/Liter</label>
              <input type="number" step="0.01" name="Price_per_Liter" id="add_price" class="form-control" readonly required>
            </div>
            <div class="form-group">
              <label>Stock Quantity</label>
              <input type="number" name="Stock_Available" class="form-control" required placeholder="1000">
            </div>
            <!-- Supplier Dropdown -->
    <div class="mb-3">
        <label for="Supplier_id" class="form-label">Supplier</label>
        <select name="Supplier_id" id="Supplier_id" class="form-select" required>
            <option value="">Select Supplier</option>
            @foreach($suppliers as $supplier)
                <option value="{{ $supplier->Supplier_id }}">{{ $supplier->Supplier_name }}</option>
            @endforeach
        </select>
    </div>

    <!-- Transaction Dropdown -->
    <div class="mb-3">
        <label for="Transaction_id" class="form-label">Transaction</label>
        <select name="Transaction_id" id="Transaction_id" class="form-select" required>
            <option value="">Select Transaction</option>
            @foreach($transactions as $transaction)
                <option value="{{ $transaction->Transaction_id }}">
                    {{ $transaction->Transaction_id }} - {{ $transaction->Customer_id }}
                </option>
            @endforeach
        </select>
    </div>

    <!-- Vehicle Dropdown -->
    <div class="mb-3">
        <label for="Vehicle_id" class="form-label">Vehicle</label>
        <select name="Vehicle_id" id="Vehicle_id" class="form-select" required>
            <option value="">Select Vehicle</option>
            @foreach($vehicles as $vehicle)
                <option value="{{ $vehicle->Vehicle_id }}">
                    {{ $vehicle->Vehicle_id }} - {{ $vehicle->Vehicle_no }} ({{ $vehicle->Vehicle_Type }})
                </option>
            @endforeach
        </select>
    </div>

          </div>
          <div class="modal-footer">
            <button type="submit" class="btn btn-success btn-block">Add Fuel Record</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <div class="modal fade" id="editFuelModal">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title">Edit Fuel Record</h5>
          <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
        </div>
        <form id="editFuelForm" method="POST">
          @csrf @method('PUT')
          <div class="modal-body">
            <div class="form-group">
              <label>Fuel ID</label>
              <input type="text" id="edit_id" name="Fuel_id" class="form-control" readonly>
            </div>
            <div class="form-group">
              <label>Fuel Type</label>
              <select name="Fuel_Type" id="edit_type" class="form-control" onchange="updatePrice('edit')" required>
                <option value="Petrol" data-price="253">Petrol</option>
                <option value="Diesel" data-price="263">Diesel</option>
                <option value="High Octane" data-price="329.88">High Octane</option>
              </select>
            </div>
            <div class="form-group">
              <label>Price/Liter</label>
              <input type="number" step="0.01" name="Price_per_Liter" id="edit_price" class="form-control" readonly required>
            </div>
            <div class="form-group">
              <label>Stock Quantity</label>
              <input type="number" id="edit_stock" name="Stock_Available" class="form-control" required>
            </div>
            <!-- Supplier Dropdown -->
    <div class="mb-3">
        <label for="Supplier_id" class="form-label">Supplier</label>
        <select name="Supplier_id" id="edit_supplier" class="form-select" required>
            <option value="">Select Supplier</option>
            @foreach($suppliers as $supplier)
                <option value="{{ $supplier->Supplier_id }}">{{ $supplier->Supplier_name }}</option>
            @endforeach
        </select>
    </div>

    <!-- Transaction Dropdown -->
    <div class="mb-3">
        <label for="Transaction_id" class="form-label">Transaction</label>
        <select name="Transaction_id" id="edit_transaction" class="form-select" required>
            <option value="">Select Transaction</option>
            @foreach($transactions as $transaction)
                <option value="{{ $transaction->Transaction_id }}">
                    {{ $transaction->Transaction_id }} - {{ $transaction->Customer_id }}
                </option>
            @endforeach
        </select>
    </div>

    <!-- Vehicle Dropdown -->
    <div class="mb-3">
        <label for="Vehicle_id" class="form-label">Vehicle</label>
        <select name="Vehicle_id" id="edit_vehicle" class="form-select" required>
            <option value="">Select Vehicle</option>
            @foreach($vehicles as $vehicle)
                <option value="{{ $vehicle->Vehicle_id }}">
                    {{ $vehicle->Vehicle_id }} - {{ $vehicle->Vehicle_no }} ({{ $vehicle->Vehicle_Type }})
                </option>
            @endforeach
        </select>
    </div>
            
          </div>
          <div class="modal-footer">
            <button type="submit" class="btn btn-primary btn-block">Update Fuel Record</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <footer class="footer">
    <div class="container"><div class="text-center text-white">Copyright © 2025 Three Star Filling</div></div>
  </footer>

</div><script src="{{ asset('assets/js/jquery.min.js') }}"></script>
<script src="{{ asset('assets/js/popper.min.js') }}"></script>
<script src="{{ asset('assets/js/bootstrap.min.js') }}"></script>
<script src="{{ asset('assets/plugins/simplebar/js/simplebar.js') }}"></script>
<script src="{{ asset('assets/js/sidebar-menu.js') }}"></script>
<script src="{{ asset('assets/js/app-script.js') }}"></script>

<script>
  function updatePrice(prefix) {
    const select = document.getElementById(prefix + '_type');
    const priceInput = document.getElementById(prefix + '_price');
    const price = select.options[select.selectedIndex].getAttribute('data-price');
    priceInput.value = price;
  }

  function editFuel(fuel) {
    $('#editFuelForm').attr('action', '/fuel/' + fuel.Fuel_id);

    $('#edit_id').val(fuel.Fuel_id);
    $('#edit_type').val(fuel.Fuel_Type);
    $('#edit_price').val(fuel.Price_per_Liter);
    $('#edit_stock').val(fuel.Stock_Available);

    // Pre-select Supplier
    $('#edit_supplier').val(fuel.Supplier_id);

    // Pre-select Transaction
    $('#edit_transaction').val(fuel.Transaction_id);

    // Pre-select Vehicle
    $('#edit_vehicle').val(fuel.Vehicle_id);

    $('#editFuelModal').modal('show');
}

</script>

</body>
</html>