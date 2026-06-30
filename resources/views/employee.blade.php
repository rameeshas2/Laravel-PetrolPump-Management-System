<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no"/>
  <title>Employee Management - Three Star Filling</title>
  
  <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet"/>
  <link href="{{ asset('assets/css/icons.css') }}" rel="stylesheet" type="text/css"/>
  <link href="{{ asset('assets/css/sidebar-menu.css') }}" rel="stylesheet"/>
  <link href="{{ asset('assets/css/app-style.css') }}" rel="stylesheet"/>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    .main-content { margin-left: 240px; }
    .bg-theme6 { background-image: linear-gradient(45deg, #111, #333); color: white; }
    .table { background-color: rgba(29, 29, 29, 0.69); color: white; border: 1px solid #495057; }
    #sidebar-wrapper { width: 240px; background-color: rgba(29, 29, 29, 0.9); }
    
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
                    <li><a href="/expenses"><i class="zmdi zmdi-receipt"></i> <span>Expense</span></a></li>
      <li class="active"><a href="/employees"><i class="zmdi zmdi-accounts"></i> <span>Employees</span></a></li>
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
        <h3>Employee List</h3>
        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addEmployeeModal">+ Add Employee</button>
      </div>

      <div class="table-responsive">
        <table class="table table-hover">
          <thead>
            <tr>
              <th>ID</th>
              <th>Name</th>
              <th>Role</th>
              <th>Shift</th>
              <th>Salary</th>
              <th>Transaction_ID</th>
              <th>Expense_ID</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            @forelse($employees as $emp)
            <tr>
              <td>{{ $emp->Employee_id }}</td>
              <td>{{ $emp->Name }}</td>
              <td>{{ $emp->Role }}</td>
              <td>{{ $emp->Shift_Time }}</td>
              <td>{{ $emp->Salary }}</td>
              <td>{{ $emp->Expense_id }}</td>
              <td>{{ $emp->Transaction_id }}</td>
              <td>
                <button class="btn btn-primary btn-sm edit-btn" 
                  data-bs-toggle="modal" data-bs-target="#editEmployeeModal"
                  data-id="{{ $emp->Employee_id }}"
                  data-name="{{ $emp->Name }}"
                  data-role="{{ $emp->Role }}"
                  data-shift="{{ $emp->Shift_Time }}"
                  data-salary="{{ $emp->Salary }}"
                  data-trans="{{ $emp->Transaction_id }}"
                  data-exp="{{ $emp->Expense_id }}">Edit</button>
                <a href="{{ route('employees.delete', $emp->Employee_id) }}" class="btn btn-danger btn-sm" onclick="return confirm('Delete?')">Delete</a>
              </td>
            </tr>
            @empty
            <tr><td colspan="8" class="text-center">No data found.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </main>
</div>

<div class="modal fade" id="addEmployeeModal" tabindex="-1">
  <div class="modal-dialog">
    <form action="{{ route('employees.store') }}" method="POST" class="modal-content">
      @csrf
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title">Add Employee</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <label>ID</label><input type="text" name="Employee_id" class="form-control mb-2" required>
        <label>Name</label><input type="text" name="Name" class="form-control mb-2" required>
        <label>Role</label><input type="text" name="Role" class="form-control mb-2" required>
        <label>Shift</label><input type="text" name="Shift_Time" class="form-control mb-2" required>
        <label>Salary</label><input type="number" name="Salary" class="form-control mb-2" required>
       <label>Transaction ID</label>
<select name="Transaction_id" class="form-control">
  <option value="">Select Transaction ID</option>
  @foreach($transactions as $transaction)
    <option value="{{ $transaction->Transaction_id }}">{{ $transaction->Transaction_id }}</option>
  @endforeach
</select>

        <label>Expense ID</label>
<select name="Expense_id" id="add_exp" class="form-control mb-2">
  <option value="">Select Expense ID</option>
  @foreach($expenses as $expense)
    <option value="{{ $expense->Expense_id }}">{{ $expense->Expense_id }}</option>
  @endforeach
</select>

      </div>
      <div class="modal-footer"><button type="submit" class="btn btn-success w-100">Save</button></div>
    </form>
  </div>
</div>

<div class="modal fade" id="editEmployeeModal" tabindex="-1">
  <div class="modal-dialog">
    <form action="{{ route('employees.update') }}" method="POST" class="modal-content">
      @csrf
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title">Edit Employee</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <label>Employee ID (ReadOnly)</label>
        <input type="text" name="edit_Employee_id" id="edit_id" class="form-control mb-2" readonly>
        <label>Name</label>
        <input type="text" name="edit_Name" id="edit_name" class="form-control mb-2" required>
        <label>Role</label>
        <input type="text" name="edit_Role" id="edit_role" class="form-control mb-2" required>
        <label>Shift</label>
        <input type="text" name="edit_Shift_Time" id="edit_shift" class="form-control mb-2" required>
        <label>Salary</label>
        <input type="number" name="edit_Salary" id="edit_salary" class="form-control mb-2" required>
                <label>Transaction ID</label>
        <select name="edit_Transaction_id" id="edit_trans" class="form-control mb-2">
          <option value="">Select Transaction ID</option>
          @foreach($transactions as $transaction)
            <option value="{{ $transaction->Transaction_id }}">{{ $transaction->Transaction_id }}</option>
          @endforeach
        </select>

        <label>Expense ID</label>
<select name="edit_Expense_id" id="edit_exp" class="form-control mb-2">
  <option value="">Select Expense ID</option>
  @foreach($expenses as $expense)
    <option value="{{ $expense->Expense_id }}">{{ $expense->Expense_id }}</option>
  @endforeach
</select>
      </div>
      <div class="modal-footer"><button type="submit" class="btn btn-primary w-100">Update</button></div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
 document.querySelectorAll('.edit-btn').forEach(button => {
    button.addEventListener('click', function () {
        const id = this.getAttribute('data-id');
        const name = this.getAttribute('data-name');
        const role = this.getAttribute('data-role');
        const shift = this.getAttribute('data-shift');
        const salary = this.getAttribute('data-salary');
        const trans = this.getAttribute('data-trans');
        const exp = this.getAttribute('data-exp');

        document.getElementById('edit_id').value = id;
        document.getElementById('edit_name').value = name;
        document.getElementById('edit_role').value = role;
        document.getElementById('edit_shift').value = shift;
        document.getElementById('edit_salary').value = salary;

        // Preselect Transaction ID in dropdown
        const transactionSelect = document.getElementById('edit_trans');
        transactionSelect.value = trans;

        document.getElementById('edit_exp').value = exp;
    });
});

</script>
</body>
</html>