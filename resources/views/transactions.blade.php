<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no"/>
  <title>Transaction Management - PSO</title>
  
  <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet"/>
  <link href="{{ asset('assets/css/animate.css') }}" rel="stylesheet" type="text/css"/>
  <link href="{{ asset('assets/css/icons.css') }}" rel="stylesheet" type="text/css"/>
  <link href="{{ asset('assets/css/sidebar-menu.css') }}" rel="stylesheet"/>
  <link href="{{ asset('assets/css/app-style.css') }}" rel="stylesheet"/>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    /* PSO Dark Theme Styles */
    .modal-body .form-control { color: #212529 !important; background-color: #fff !important; border: 1px solid #ced4da !important; }
    #sidebar-wrapper { width: 240px; position: fixed; height: 100vh; background-color: rgba(29, 29, 29, 0.69); z-index: 1030; }
    .main-content { margin-left: 240px; padding: 80px 20px; min-height: 100vh; }
    .table { background-color: rgba(29, 29, 29, 0.69) !important; border: 1px solid rgba(50, 47, 47, 0.6); color: #f8f9fa; }
    .table tbody tr:hover { background-color: rgba(50, 47, 47, 0.6); }
    .bg-theme6 { background: url('{{ asset('pso.jpg') }}') no-repeat center center/cover fixed; }

        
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

/* Add/Edit Transaction modal dropdowns */
#addTransactionModal select.form-control,
#editTransactionModal select.form-control {
    background-color: #fff !important;
    color: #000 !important;
}

#addTransactionModal select.form-control option,
#editTransactionModal select.form-control option {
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
      <li><a href="/fuel"><i class="zmdi zmdi-gas-station"></i> <span>Fuel Orders</span></a></li>
      <li class="active"><a href="/transactions"><i class="zmdi zmdi-swap"></i> <span>Transactions</span></a></li>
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
        <h3 class="text-white">Transaction Records</h3>
        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addTransactionModal">+ Add Transaction</button>
      </div>

      <div class="table-responsive">
        <table class="table table-bordered">
          <thead>
            <tr>
              <th>ID</th>
              <th>Customer</th>
              <th>Fuel</th>
              <th>Qty (L)</th>
              <th>Total</th>
              <th>Method</th>
              <th>Date</th>
              <th>Employee</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            @foreach($transactions as $row)
            <tr>
              <td>{{ $row->Transaction_id }}</td>
              <td>{{ $row->Customer_id }}</td>
              <td>{{ $row->Fuel_id }}</td>
              <td>{{ $row->Quantities_per_Liter }}</td>
              <td>{{ $row->Total_Amount }}</td>
              <td>{{ strtoupper($row->Payment_Method) }}</td>
              <td>{{ $row->Transaction_Date }}</td>
              <td>{{ $row->Employee_id }}</td>
              <td>
                <button class="btn btn-primary btn-sm edit-btn" 
                  data-id="{{ $row->Transaction_id }}"
                  data-customer="{{ $row->Customer_id }}"
                  data-fuel="{{ $row->Fuel_id }}"
                  data-qty="{{ $row->Quantities_per_Liter }}"
                  data-total="{{ $row->Total_Amount }}"
                  data-payment="{{ $row->Payment_Method }}"
                  data-date="{{ $row->Transaction_Date }}"
                  data-employee="{{ $row->Employee_id }}"
                  data-bs-toggle="modal" data-bs-target="#editTransactionModal">Edit</button>

                <form action="{{ route('transactions.destroy', $row->Transaction_id) }}" method="POST" class="d-inline">
                  @csrf @method('DELETE')
                  <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Confirm Delete?')">Delete</button>
                </form>
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </main>

  <div class="modal fade" id="addTransactionModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
      <form action="{{ route('transactions.store') }}" method="POST" class="modal-content">
        @csrf
        <div class="modal-header bg-success text-white">
          <h5 class="modal-title">New Transaction</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <input type="text" name="Transaction_id" class="form-control mb-2" placeholder="ID" required>
                   <!-- Customer dropdown -->
          <div class="mb-3">
            <label>Customer ID</label>
            <select name="Customer_id" class="form-control">
              <option value="">Select Customer ID</option>
              @foreach($customers as $customer)
                <option value="{{ $customer->Customer_id }}">{{ $customer->Customer_id }} - {{ $customer->Customer_name }}</option>
              @endforeach
            </select>
          </div>

            <!-- Fuel dropdown -->
  <div class="mb-3">
    <label>Fuel ID</label>
    <select name="Fuel_id" class="form-control">
      <option value="">Select Fuel ID</option>
      @foreach($fuels as $fuel)
        <option value="{{ $fuel->Fuel_id }}">{{ $fuel->Fuel_id }} - {{ $fuel->Fuel_Type }}</option>
      @endforeach
    </select>
  </div>
          <input type="number" step="0.01" name="Quantities_per_Liter" class="form-control mb-2" placeholder="Liters" required>
          <input type="number" step="0.01" name="Total_Amount" class="form-control mb-2" placeholder="Total" required>
          <select name="Payment_Method" class="form-control mb-2">
            <option value="cash">Cash</option>
            <option value="card">Card</option>
            <option value="online">Online</option>
          </select>
          <input type="date" name="Transaction_Date" class="form-control mb-2" required>
<!-- Employee dropdown -->
        <div class="mb-3">
          <label>Employee</label>
          <select name="Employee_id" class="form-control" required>
            <option value="">Select Employee</option>
            @foreach($employees as $employee)
              <option value="{{ $employee->Employee_id }}">
                {{ $employee->Employee_id }} - {{ $employee->Name }}
              </option>
            @endforeach
          </select>
        </div>
              </div>
        <div class="modal-footer"><button type="submit" class="btn btn-success w-100">Save</button></div>
      </form>
    </div>
  </div>

  <div class="modal fade" id="editTransactionModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
      <form id="editForm" method="POST" class="modal-content">
        @csrf @method('PUT')
        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title">Edit Transaction</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body text-dark">
          <input type="text" id="edit_Transaction_id" class="form-control mb-2" readonly>

                <!-- Customer dropdown -->
        <div class="mb-3">
          <label>Customer</label>
          <select name="Customer_id" id="edit_Customer_id" class="form-control" required>
            <option value="">Select Customer</option>
            @foreach($customers as $customer)
              <option value="{{ $customer->Customer_id }}">
                {{ $customer->Customer_id }} - {{ $customer->Customer_name }}
              </option>
            @endforeach
          </select>
        </div>

        <!-- Fuel dropdown -->
        <div class="mb-3">
          <label>Fuel</label>
          <select name="Fuel_id" id="edit_Fuel_id" class="form-control" required>
            <option value="">Select Fuel</option>
            @foreach($fuels as $fuel)
              <option value="{{ $fuel->Fuel_id }}">
                {{ $fuel->Fuel_id }} - {{ $fuel->Fuel_Type }}
              </option>
            @endforeach
          </select>
        </div>
          <input type="number" step="0.01" name="Quantities_per_Liter" id="edit_qty" class="form-control mb-2" required>
          <input type="number" step="0.01" name="Total_Amount" id="edit_total" class="form-control mb-2" required>
          <select name="Payment_Method" id="edit_payment" class="form-control mb-2">
            <option value="cash">Cash</option><option value="card">Card</option><option value="online">Online</option>
          </select>
          <input type="date" name="Transaction_Date" id="edit_date" class="form-control mb-2" required>

        <!-- Employee dropdown -->
        <div class="mb-3">
          <label>Employee</label>
          <select name="Employee_id" id="edit_employee" class="form-control" required>
            <option value="">Select Employee</option>
            @foreach($employees as $employee)
              <option value="{{ $employee->Employee_id }}">
                {{ $employee->Employee_id }} - {{ $employee->Name }}
              </option>
            @endforeach
          </select>
        </div>

      </div>
        <div class="modal-footer"><button type="submit" class="btn btn-primary w-100">Update</button></div>
      </form>
    </div>
  </div>

</div><script src="{{ asset('assets/js/jquery.min.js') }}"></script>
<script src="{{ asset('assets/js/sidebar-menu.js') }}"></script>
<script src="{{ asset('assets/js/app-script.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
$(document).on('click', '.edit-btn', function() {
    let id = $(this).data('id');
    $('#editForm').attr('action', '/transactions/' + id);
    $('#edit_Transaction_id').val(id);

    // Set dropdowns
    $('#edit_Customer_id').val($(this).data('customer'));
    $('#edit_Fuel_id').val($(this).data('fuel'));
    $('#edit_employee').val($(this).data('employee'));

    // Other fields
    $('#edit_qty').val($(this).data('qty'));
    $('#edit_total').val($(this).data('total'));
    $('#edit_payment').val($(this).data('payment'));
    $('#edit_date').val($(this).data('date'));
});

</script>

</body>
</html>