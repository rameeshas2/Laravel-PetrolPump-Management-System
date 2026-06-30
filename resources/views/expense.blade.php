<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no"/>
  <title>Expense Management</title>
  <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet"/>
  <link href="{{ asset('assets/css/icons.css') }}" rel="stylesheet" type="text/css"/>
  <link href="{{ asset('assets/css/sidebar-menu.css') }}" rel="stylesheet"/>
  <link href="{{ asset('assets/css/app-style.css') }}" rel="stylesheet"/>
  <style>
    .main-content { margin-left: 240px; }
    .bg-theme6 { background-image: linear-gradient(45deg, #111, #333); color: white; }
    .table { background-color: rgba(29, 29, 29, 0.69); color: white; border: 1px solid #495057; }
    .modal-content { color: #333 !important; } 
    .modal-body .form-control { background-color: #fff !important; color: #000 !important; }
        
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

select.form-control option {
    background-color: #fff;
    color: #000;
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
                    <li class="active"><a href="/expenses"><i class="zmdi zmdi-receipt"></i> <span>Expense</span></a></li>
      <li><a href="/employees"><i class="zmdi zmdi-accounts"></i> <span>Employees</span></a></li>
      <li><a href="/vehicles"><i class="zmdi zmdi-car"></i> <span>Vehicles</span></a></li>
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
    <div class="container-fluid" style="margin-top: 80px; padding: 0 30px;">
      @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
      @endif

      <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Expense Records</h3>
        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addExpenseModal">+ Add Expense</button>
      </div>

      <div class="table-responsive">
        <table class="table table-hover">
          <thead>
            <tr>
              <th>ID</th>
              <th>Type</th>
              <th>Amount</th>
              <th>Date</th>
              <th>Employee_id</th>
              <th>Supplier_id</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            @foreach($expenses as $exp)
              <tr>
                <td>{{ $exp->Expense_id }}</td>
                <td>{{ $exp->Expense_Type }}</td>
                <td>{{ number_format($exp->Amount, 2) }}</td>
                <td>{{ $exp->Expense_Date }}</td>
                <td>{{ $exp->Employee_id }}</td>
                <td>{{ $exp->Supplier_id }}</td>
                <td>
                  <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#editExpenseModal"
                          data-id="{{ $exp->Expense_id }}"
                          data-type="{{ $exp->Expense_Type }}"
                          data-date="{{ $exp->Expense_Date }}"
                          data-amount="{{ $exp->Amount }}"
                          data-employee="{{ $exp->Employee_id }}"
                          data-supplier="{{ $exp->Supplier_id }}">
                    Edit
                  </button>

                  <a href="{{ route('expenses.delete', $exp->Expense_id) }}" class="btn btn-danger btn-sm" onclick="return confirm('Delete?')">Delete</a>
                </td>
              </tr>
              @endforeach

          </tbody>
        </table>
      </div>
      <a href="{{ route('dashboard') }}" class="btn btn-secondary mt-4">Back to Dashboard</a>
    </div>
  </main>
</div>

<div class="modal fade" id="addExpenseModal" tabindex="-1">
  <div class="modal-dialog">
    <form action="{{ route('expenses.store') }}" method="POST" class="modal-content">
      @csrf
      <div class="modal-header bg-success text-white"><h5>Add New Expense</h5></div>
      <div class="modal-body">
        <label>Expense ID</label><input type="text" name="Expense_id" class="form-control mb-2" required>
        <label>Type</label><input type="text" name="Expense_Type" class="form-control mb-2" required>
        <label>Amount</label><input type="number" step="0.01" name="Amount" class="form-control mb-2" required>
        <label>Date</label><input type="date" name="Expense_Date" class="form-control mb-2" required>
        <label>Employee</label>
        <select name="Employee_id" class="form-control">
          <option value="">Select Employee</option>
          @foreach($employees as $employee)
            <option value="{{ $employee->Employee_id }}">{{ $employee->Name }} ({{ $employee->Employee_id }})</option>
          @endforeach
        </select>       

<label>Supplier</label>
<select name="Supplier_id" class="form-control">
  <option value="">Select Supplier</option>
  @foreach($suppliers as $supplier)
    <option value="{{ $supplier->Supplier_id }}">{{ $supplier->Supplier_name }} ({{ $supplier->Supplier_id }})</option>
  @endforeach
</select>
      </div>
      <div class="modal-footer"><button type="submit" class="btn btn-success w-100">Add Expense</button></div>
    </form>
  </div>
</div>

<div class="modal fade" id="editExpenseModal" tabindex="-1">
  <div class="modal-dialog">
    <form action="{{ route('expenses.update') }}" method="POST" class="modal-content">
      @csrf
      <div class="modal-header bg-primary text-white"><h5>Edit Expense</h5></div>
      <div class="modal-body">
        <input type="hidden" name="edit_Expense_id" id="edit_id">
        <label>Type</label><input type="text" name="edit_Expense_type" id="edit_type" class="form-control mb-2">
        <label>Date</label><input type="date" name="edit_Expense_date" id="edit_date" class="form-control mb-2">
        <label>Amount</label><input type="number" step="0.01" name="edit_Amount" id="edit_amount" class="form-control mb-2">
        <!-- Employee Dropdown -->
<label>Employee</label>
<select name="Employee_id" id="edit_employee" class="form-control">
  <option value="">Select Employee</option>
  @foreach($employees as $employee)
    <option value="{{ $employee->Employee_id }}">{{ $employee->Name }} ({{ $employee->Employee_id }})</option>
  @endforeach
</select>

<!-- Supplier Dropdown -->
<label>Supplier</label>
<select name="Supplier_id" id="edit_supplier" class="form-control">
  <option value="">Select Supplier</option>
  @foreach($suppliers as $supplier)
    <option value="{{ $supplier->Supplier_id }}">{{ $supplier->Supplier_name }} ({{ $supplier->Supplier_id }})</option>
  @endforeach
</select>

      </div>
      <div class="modal-footer"><button type="submit" class="btn btn-primary w-100">Save Changes</button></div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
const editModal = document.getElementById('editExpenseModal');

editModal.addEventListener('show.bs.modal', function (event) {
    const button = event.relatedTarget;

    // Set basic inputs
    document.getElementById('edit_id').value = button.getAttribute('data-id');
    document.getElementById('edit_type').value = button.getAttribute('data-type');
    document.getElementById('edit_date').value = button.getAttribute('data-date');
    document.getElementById('edit_amount').value = button.getAttribute('data-amount');

    // Preselect Employee
    document.getElementById('edit_employee').value = button.getAttribute('data-employee');

    // Preselect Supplier
    document.getElementById('edit_supplier').value = button.getAttribute('data-supplier');
});


</script>
</body>
</html>