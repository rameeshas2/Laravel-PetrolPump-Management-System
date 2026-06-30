<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no"/>
  <title>Three Star Filling - Inventory Management</title>
  
  <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet"/>
  <link href="{{ asset('assets/css/icons.css') }}" rel="stylesheet" type="text/css"/>
  <link href="{{ asset('assets/css/sidebar-menu.css') }}" rel="stylesheet"/>
  <link href="{{ asset('assets/css/app-style.css') }}" rel="stylesheet"/>

  <style>
    /* Dark Theme Styles matching your screenshots */
    body { background-color: #1b1b1c; }
    #sidebar-wrapper { background-color: rgba(0, 0, 0, 0.5); border-right: 1px solid rgba(255, 255, 255, 0.1); width: 240px; }
    .content-wrapper { margin-left: 240px; padding: 20px; }
    .card { background-color: rgba(44, 44, 45, 0.6); border: 1px solid rgba(255, 255, 255, 0.1); color: white; }
    .table { color: #fff; background-color: transparent; }
    .table thead th { border-bottom: 1px solid rgba(255, 255, 255, 0.2); text-transform: uppercase; font-size: 12px; }
    .modal-content { background-color: #ffffff; color: #333; }
    .btn-purple { background-color: #6f42c1; color: white; border: none; }
    .btn-purple:hover { background-color: #5a32a3; color: white; }

        
    /* Modal Input Fixes */
    .modal-content { color: #333 !important; } 
    .modal-body label { color: #000 !important; font-weight: bold; }
    .modal-body .form-control { background-color: #fff !important; color: #000 !important; border: 1px solid #ced4da !important; }
    .modal-body .form-control[readonly] { background-color: #e9ecef !important; }

    /* Improve Modal Label Scannability */
.modal-body label {
    color: #333 !important;
    font-weight: 600;
    text-transform: uppercase;
    font-size: 11px;
    letter-spacing: 0.5px;
    margin-top: 10px;
    display: block;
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

/* Make dropdowns white background with black text */
select.form-select, select.form-select option {
    background-color: #fff !important;
    color: #000 !important;
}
/* Force modal background white and text black */
.modal-content {
    background-color: #ffffff !important; /* White background */
    color: #000000 !important;           /* Black text */
}

/* Labels inside modals */
.modal-body label {
    color: #000000 !important;           /* Black labels */
    font-weight: 600;
    text-transform: uppercase;
    font-size: 12px;
}

/* Form inputs inside modals */
.modal-body .form-control {
    background-color: #ffffff !important; /* White input background */
    color: #000000 !important;           /* Black input text */
    border: 1px solid #ced4da !important;
}

/* Readonly fields */
.modal-body .form-control[readonly] {
    background-color: #e9ecef !important;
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
      <li><a href="/fuel"><i class="zmdi zmdi-gas-station"></i> <span>Fuel  Orders</span></a></li>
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
        <div class="alert alert-success alert-dismissible mt-3" role="alert">
          <button type="button" class="close" data-dismiss="alert">&times;</button>
          <span>{{ session('success') }}</span>
        </div>
      @endif

      <div class="row mt-3">
        <div class="col-lg-12">
          <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
              <h5 class="text-white mb-0">Fuel Inventory Status</h5>
              <button class="btn btn-success btn-sm" data-toggle="modal" data-target="#addFuelModal">
                <i class="zmdi zmdi-plus"></i> ADD NEW FUEL
              </button>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-hover">
                  <thead>
                    <tr>
                      <th>ID</th>
                      <th>Fuel Type</th>
                      <th>Price/Liter</th>
                      <th>Available Stock</th>
                      <th>Supplier</th>
                      <th>Actions</th>
                    </tr>
                  </thead>
                  <tbody>
                    @forelse($inventory as $item)
                    <tr>
                      <td>{{ $item->Fuel_id }}</td>
                      <td>{{ $item->Fuel_Type }}</td>
                      <td>PKR {{ number_format($item->Price_per_Liter, 2) }}</td>
                      <td>{{ number_format($item->Stock_Available) }} Liters</td>
                      <td>{{ $item->Supplier_id }}</td>
                      <td>
                        <button class="btn btn-purple btn-sm" 
                                data-toggle="modal" 
                                data-target="#editFuelModal"
                                data-id="{{ $item->Fuel_id }}"
                                data-type="{{ $item->Fuel_Type }}"
                                data-price="{{ $item->Price_per_Liter }}"
                                data-stock="{{ $item->Stock_Available }}"
                                data-supplier="{{ $item->Supplier_id }}">
                          EDIT
                        </button>
                        
                        <form action="{{ route('fuel.destroy', $item->Fuel_id) }}" method="POST" class="d-inline">
                          @csrf @method('DELETE')
                          <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Delete this fuel record?')">DELETE</button>
                        </form>
                      </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center">No inventory records found.</td></tr>
                    @endforelse
                  </tbody>
                </table>
              </div>
              <a href="/dashboard" class="btn btn-light mt-3">BACK TO DASHBOARD</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
<div class="modal fade" id="addFuelModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <form action="{{ route('fuel.store') }}" method="POST" class="modal-content">
      @csrf
      <div class="modal-header bg-success d-flex justify-content-between align-items-center">
        <h5 class="modal-title text-white">Add New Fuel Entry</h5>
          <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
      </div>
      
      <div class="modal-body">
        <label>Fuel ID</label>
        <input type="text" name="Fuel_id" class="form-control" placeholder="e.g., F01" required>

        <label>Fuel Type</label>
        <select name="Fuel_Type" class="form-control" required>
          <option value="Petrol">Petrol</option>
          <option value="Diesel">Diesel</option>
          <option value="Hi-octane">Hi-octane</option>
        </select>

        <label>Price per Liter (PKR)</label>
        <input type="number" step="0.01" name="Price_per_Liter" class="form-control" required>

        <label>Stock Available (Liters)</label>
        <input type="number" name="Stock_Available" class="form-control" required>

        <label>Supplier ID</label>
        <input type="text" name="Supplier_id" class="form-control" required>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-success w-100">Save Fuel Record</button>
      </div>
    </form>
  </div>
</div>

<div class="modal fade" id="editFuelModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <form id="editFuelForm" method="POST" class="modal-content">
      @csrf @method('PUT')
      <div class="modal-header bg-purple d-flex justify-content-between align-items-center" style="background-color: #6f42c1;">
        <h5 class="modal-title text-white">Update Fuel Record</h5>
          <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
      </div>
      
      <div class="modal-body">
        <input type="hidden" id="edit_fuel_id_val">
        
        <label>Fuel Type</label>
        <select name="Fuel_Type" id="edit_fuel_type" class="form-control">
          <option value="Petrol">Petrol</option>
          <option value="Diesel">Diesel</option>
          <option value="Hi-octane">Hi-octane</option>
        </select>

        <label>Price per Liter</label>
        <input type="number" step="0.01" name="Price_per_Liter" id="edit_price" class="form-control">

        <label>Stock Available</label>
        <input type="number" name="Stock_Available" id="edit_stock" class="form-control">
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-purple w-100 text-white">Update Changes</button>
      </div>
    </form>
  </div>
</div>
</div>

<script src="{{ asset('assets/js/jquery.min.js') }}"></script>
<script src="{{ asset('assets/js/bootstrap.min.js') }}"></script>

<script>
  $(document).ready(function() {
    // Logic to populate the Edit Modal
    $('#editFuelModal').on('show.bs.modal', function (event) {
      var button = $(event.relatedTarget); 
      var id = button.data('id');
      
      var modal = $(this);
      modal.find('#editFuelForm').attr('action', '/fuel/' + id);
      modal.find('#edit_fuel_type').val(button.data('type'));
      modal.find('#edit_price').val(button.data('price'));
      modal.find('#edit_stock').val(button.data('stock'));
    });
  });
</script>

</body>
</html>