<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <title>Supplier Management</title>
  <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet"/>
  <link href="{{ asset('assets/css/app-style.css') }}" rel="stylesheet"/>
  <link href="{{ asset('assets/css/sidebar-menu.css') }}" rel="stylesheet"/>
  <link href="{{ asset('assets/css/icons.css') }}" rel="stylesheet"/>
  <style>
    .main-container { margin-left: 240px; padding: 2rem; min-height: 100vh; }
    .table { background-color: rgba(29, 29, 29, 0.69) !important; color: #f8f9fa; }
    #sidebar-wrapper { background-color: rgba(63, 67, 71, 0.75); width: 240px; position: fixed; height: 100vh; }

        
         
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
/* Fix for the Close (X) button */
.btn-close:focus {
    box-shadow: none;
    outline: none;
}

/* Modal Title Font Smoothing */
.modal-title {
    font-weight: 600;
    letter-spacing: 0.5px;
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

#addSupplierModal select.form-select,
#editSupplierModal select.form-select {
    background-color: #fff !important;
    color: #000 !important;
}

#addSupplierModal select.form-select option,
#editSupplierModal select.form-select option {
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
      <li class="active"><a href="/suppliers"><i class="zmdi zmdi-truck"></i> <span>Suppliers</span></a></li>
        <li ><a href="/sales"><i class="zmdi zmdi-shopping-cart"></i> <span>Sales</span></a></li>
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

  <div class="main-container">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h3 class="text-white">Supplier List</h3>
      <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addSupplierModal">+ Add Supplier</button>
    </div>

    <table class="table table-bordered">
      <thead>
        <tr>
          <th>ID</th>
          <th>Name</th>
          <th>Contact</th>
          <th>Expense ID</th>
          <th>Fuel ID</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        @foreach($suppliers as $s)
        <tr>
          <td>{{ $s->Supplier_id }}</td>
          <td>{{ $s->Supplier_name }}</td>
          <td>{{ $s->Contact_No }}</td>
          <td>{{ $s->Expense_id }}</td>
          <td>{{ $s->Fuel_id }}</td>
          <td>
            <button class="btn btn-primary btn-sm" 
                    data-bs-toggle="modal" 
                    data-bs-target="#editSupplierModal"
                    data-id="{{ $s->Supplier_id }}"
                    data-name="{{ $s->Supplier_name }}"
                    data-contact="{{ $s->Contact_No }}"
                    data-expense="{{ $s->Expense_id }}"
                    data-fuel="{{ $s->Fuel_id }}">Edit</button>
            
            <form action="{{ route('suppliers.destroy', $s->Supplier_id) }}" method="POST" style="display:inline;">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Delete?')">Delete</button>
            </form>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
<div class="modal fade" id="addSupplierModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <form action="{{ route('suppliers.store') }}" method="POST" class="modal-content">
      @csrf
      <div class="modal-header bg-success d-flex justify-content-between align-items-center">
        <h5 class="modal-title text-white">Add New Supplier</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      
      <div class="modal-body">
        <label>Supplier ID</label>
        <input type="text" name="Supplier_id" class="form-control" placeholder="e.g. S001" required>
        
        <label>Supplier Name</label>
        <input type="text" name="Supplier_name" class="form-control" placeholder="Enter company name" required>
        
        <label>Contact Number</label>
        <input type="text" name="Contact_No" class="form-control" placeholder="03XXXXXXXXX" required>
        
        <label>Expense ID</label>
        <select name="Expense_id" class="form-select">
          <option value="">Select Expense ID</option>
          @foreach($expenses as $expense)
            <option value="{{ $expense->Expense_id }}">{{ $expense->Expense_id }}</option>
          @endforeach
        </select>

        <label>Fuel ID</label>
        <select name="Fuel_id" class="form-select">
          <option value="">Select Fuel ID</option>
          @foreach($fuels as $fuel)
            <option value="{{ $fuel->Fuel_id }}">{{ $fuel->Fuel_id }}</option>
          @endforeach
        </select>

      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-success w-100">Save Supplier</button>
      </div>
    </form>
  </div>
</div>

<div class="modal fade" id="editSupplierModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <form id="editForm" method="POST" class="modal-content">
      @csrf @method('PUT')
      <div class="modal-header bg-primary d-flex justify-content-between align-items-center">
        <h5 class="modal-title text-white">Edit Supplier Details</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      
      <div class="modal-body text-dark">
        <label>Supplier Name</label>
        <input type="text" name="Supplier_name" id="edit_name" class="form-control" required>
        
        <label>Contact Number</label>
        <input type="text" name="Contact_No" id="edit_contact" class="form-control" required>
        
        <label>Expense ID</label>
        <select name="Expense_id" id="edit_expense" class="form-select">
          <option value="">Select Expense ID</option>
          @foreach($expenses as $expense)
            <option value="{{ $expense->Expense_id }}">{{ $expense->Expense_id }}</option>
          @endforeach
        </select>

        <label>Fuel ID</label>
        <select name="Fuel_id" id="edit_fuel" class="form-select">
          <option value="">Select Fuel ID</option>
          @foreach($fuels as $fuel)
            <option value="{{ $fuel->Fuel_id }}">{{ $fuel->Fuel_id }}</option>
          @endforeach
        </select>


      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary w-100">Update Changes</button>
      </div>
    </form>
  </div>
</div>
<script src="{{ asset('assets/js/jquery.min.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
  $('#editSupplierModal').on('show.bs.modal', function (event) {
    var button = $(event.relatedTarget);
    var id = button.data('id');
    var modal = $(this);
    // Update Form Action URL for Laravel
    modal.find('#editForm').attr('action', '/suppliers/' + id);
    modal.find('#edit_name').val(button.data('name'));
    modal.find('#edit_contact').val(button.data('contact'));
    modal.find('#edit_expense').val(button.data('expense'));
    modal.find('#edit_fuel').val(button.data('fuel'));
  });
</script>
</body>
</html>