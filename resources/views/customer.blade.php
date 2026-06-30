<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no"/>
  <title>PSO - Customer Management</title>
  
  <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet"/>
  <link href="{{ asset('assets/css/icons.css') }}" rel="stylesheet" type="text/css"/>
  <link href="{{ asset('assets/css/sidebar-menu.css') }}" rel="stylesheet"/>
  <link href="{{ asset('assets/css/app-style.css') }}" rel="stylesheet"/>

  <style>
    /* Layout & Sidebar */
    #sidebar-wrapper { width: 240px; position: fixed; height: 100vh; background-color: rgba(29, 29, 29, 0.9); z-index: 1030; box-shadow: 5px 0 15px rgba(0,0,0,0.5); }
    .main-content { margin-left: 240px; padding: 20px; min-height: 100vh; }
    
    /* Table Styling */
    .table { background-color: rgba(0, 0, 0, 0.2); color: white; }
    
    /* MODAL UI FIXES */
    .modal-content { border-radius: 8px; border: none; overflow: hidden; }
    .modal-header { display: flex; align-items: center; justify-content: space-between; }
    
    /* Force Black Text on White Background for ALL Modal Inputs */
    .modal-body label { color: #000 !important; font-weight: bold; font-size: 11px; text-transform: uppercase; display: block; margin-bottom: 5px; }
    .modal-body .form-control { 
        background-color: #ffffff !important; 
        color: #000000 !important; 
        border: 1px solid #ced4da !important; 
        margin-bottom: 15px;
    }
    .modal-body .form-control::placeholder { color: #888 !important; }
    .modal-body .form-control[readonly] { background-color: #e9ecef !important; }

    /* Action Buttons Glow */
    .btn-sm { border-radius: 4px; text-transform: uppercase; font-weight: bold; font-size: 10px; letter-spacing: 0.5px; }
    .btn-primary { box-shadow: 0 4px 15px rgba(0, 123, 255, 0.3); }
    .btn-danger { box-shadow: 0 4px 15px rgba(220, 53, 69, 0.3); }
    .btn-success { box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3); }

    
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
      <li><a href="/employees"><i class="zmdi zmdi-accounts"></i> <span>Employees</span></a></li>
      <li><a href="/vehicles"><i class="zmdi zmdi-car"></i> <span>Vehicles</span></a></li>
      <li class="active"><a href="/customers"><i class="zmdi zmdi-accounts-list"></i> <span>Customers</span></a></li>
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
      <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="text-white">Customer List</h3>
        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addCustomerModal">+ Add Customer</button>
      </div>

      @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
      @endif

      <div class="table-responsive">
        <table class="table table-hover border-light">
          <thead>
            <tr>
              <th>ID</th>
              <th>Name</th>
              <th>Vehicle Number</th>
              <th>Contact</th>
              <th>Transactions
                <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            @forelse($customers as $customer)
            <tr>
              <td>{{ $customer->Customer_id }}</td>
              <td>{{ $customer->Customer_name }}</td>
              <td>{{ $customer->Vehicle_number }}</td>
              <td>{{ $customer->contact }}</td>
              <td>{{ $customer->Transaction_id }}</td>
              <td>
                <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#editCustomerModal"
                    data-id="{{ $customer->Customer_id }}"
                    data-name="{{ $customer->Customer_name }}"
                    data-vehicle="{{ $customer->Vehicle_number }}"
                    data-contact="{{ $customer->contact }}"
                    data-transaction="{{ $customer->Transaction_id }}">Edit</button>


                <form action="{{ route('customers.destroy', $customer->Customer_id) }}" method="POST" class="d-inline">
                  @csrf @method('DELETE')
                  <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Delete this customer?')">Delete</button>
                </form>
              </td>
            </tr>
            @empty
            <tr><td colspan="5" class="text-center">No customers found.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </main>

  <div class="modal fade" id="addCustomerModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
      <form action="{{ route('customers.store') }}" method="POST" class="modal-content">
        @csrf
        <div class="modal-header bg-success text-white">
          <h5 class="modal-title">Add New Customer</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <label>Customer ID</label>
          <input type="text" name="Customer_id" class="form-control" placeholder="e.g. C001" required>
          
          <label>Full Name</label>
          <input type="text" name="Customer_name" class="form-control" placeholder="Enter name" required>
          
          <label>Vehicle Number</label>
          <input type="text" name="Vehicle_number" class="form-control" placeholder="ABC-123" required>
          
          <label>Contact Number</label>
          <input type="text" name="contact" class="form-control" placeholder="0300-XXXXXXX" required>

          <label>Transaction ID</label>
          <select name="Transaction_id" class="form-control" style="background-color:white; color:black;" required>
            <option value="">Select Transaction ID</option>
            @foreach($transactions as $transaction)
              <option value="{{ $transaction->Transaction_id }}">{{ $transaction->Transaction_id }}</option>
            @endforeach
          </select>


        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-success w-100">Save Customer Record</button>
        </div>
      </form>
    </div>
  </div>

  <div class="modal fade" id="editCustomerModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
      <form id="editCustomerForm" method="POST" class="modal-content">
        @csrf @method('PUT')
        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title">Edit Customer Details</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <label>Customer ID</label>
          <input type="text" id="edit_id" class="form-control" readonly>
          
          <label>Name</label>
          <input type="text" name="Customer_name" id="edit_name" class="form-control" required>
          
          <label>Vehicle Number</label>
          <input type="text" name="Vehicle_number" id="edit_vehicle" class="form-control" required>
          
          <label>Contact</label>
          <input type="text" name="contact" id="edit_contact" class="form-control" required>

          <label>Transaction ID</label>
          <select name="Transaction_id" class="form-control" style="background-color:white; color:black;" required>
            <option value="">Select Transaction ID</option>
            @foreach($transactions as $transaction)
              <option value="{{ $transaction->Transaction_id }}">{{ $transaction->Transaction_id }}</option>
            @endforeach
          </select>


        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary w-100">Update Changes</button>
        </div>
      </form>
    </div>
  </div>

</div>

<script src="{{ asset('assets/js/jquery.min.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
  const editModal = document.getElementById('editCustomerModal');
  if (editModal) {
      editModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        const id = button.getAttribute('data-id'); 
        document.getElementById('editCustomerForm').action = '/customers/' + id;
        document.getElementById('edit_id').value = id;
        document.getElementById('edit_name').value = button.getAttribute('data-name');
        document.getElementById('edit_vehicle').value = button.getAttribute('data-vehicle');
        document.getElementById('edit_contact').value = button.getAttribute('data-contact');

        const transactionSelect = document.getElementById('edit_transaction');
        const transactionId = button.getAttribute('data-transaction'); // add this attribute in your table row
        transactionSelect.value = transactionId;
    });

  }
</script>

</body>
</html>