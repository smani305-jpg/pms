    <style> 
        /* Navbar */
        .welcome-box {
            background-color: #198754;
            padding: 8px 16px;
            border-radius: 6px;
            color: #fff;
            font-weight: 600;
        }
        .nav-pill {
            padding: 8px 14px;
            border-radius: 6px;
            color: #fff !important;
            text-decoration: none;
            transition: all 0.3s ease;
            font-weight: 500;
        }
        .bg-dashboard { background-color: #0d6efd; }
        .bg-Add_employee { background-color: #198754; }
        .bg-Employee_List { background-color: #ffc107; }
        .bg-reports   { background-color: #6f42c1; }
        .bg-logout    { background-color: #dc3545; }  
        /* Dashboard  */
        .stat-group-header {
            background-color: #0056b3;
            padding: 10px;
            border-radius: 4px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .card-stat {
            border: none;
            border-radius: 8px;
            padding: 1.5rem;
            display: flex;
            align-items: center;
            transition: transform 0.2s;
        }
        .card-total { background-color: #1a4a8e; }
        .card-available { background-color: #1e7e34; }
        .card-occupied { background-color: #2c5ba1; }
        /* Buttons */
        .btn-action {
            background-color: #162a47;
            border: 2px solid #3366cc;
            border-radius: 12px;
            color: white;
            padding: 2.5rem 1rem;
            text-decoration: none;
            transition: all 0.3s;
            height: 100%;
        }
        .btn-action:hover {
            background-color: #1e3a63;
            border-color: #4da3ff;
            color: white;
            transform: translateY(-5px);
        }
    </style>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark px-3 position-relative">
  <div class="container-fluid">
    
    <!-- Mobile Brand (Visible only on small screens) -->
    <a class="navbar-brand d-lg-none fw-bold" href="#">
        PARK<span style="color: #4da3ff;">IFY</span>
    </a>

    <!-- Toggler -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNavbar">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Collapsible Content -->
    <div class="collapse navbar-collapse justify-content-between" id="adminNavbar">
        
        <!-- Left: Welcome (Desktop) / Top (Mobile) -->
        <div class="welcome-box mb-2 mb-lg-0">
             Welcome, <span id="username"> {{ Auth::user()->name }}</span>
        </div>

        <!-- Center: Desktop Brand (Absolute) -->
        <div class="d-none d-lg-flex position-absolute top-50 start-50 translate-middle align-items-center gap-1">
            <span class="text-uppercase fw-bold" style="font-size: 2.2rem; letter-spacing: -1px; font-weight: 800;">
                Park<span style="color: #4da3ff;">ify</span>
            </span>
            <div class="rounded-circle mt-3" style="width: 8px; height: 8px; background-color: #4da3ff;"></div>
        </div>

        <!-- Right: Navigation -->
        <ul class="navbar-nav gap-2">
            <li class="nav-item">
              <a class="nav-pill bg-dashboard d-block text-center" href={{ Route('admin.dashboard') }}>Dashboard</a>
            </li>
            <li class="nav-item">
              <a class="nav-pill bg-Add_employee d-block text-center" href={{ Route('AddEmployee') }}>Add Employee</a>
            </li>
            <li class="nav-item">
              <a class="nav-pill bg-Employee_List d-block text-center" href={{ Route('UserList') }}>Employee List</a>
            </li>
            <li class="nav-item">
              <a class="nav-pill bg-reports d-block text-center" href={{ Route('report.index') }}>Reports</a>
            </li>
            <li class="nav-item">
              <a class="nav-pill bg-logout d-block text-center" href={{ route('logout.process') }}>Logout</a>
            </li>
        </ul>
    </div>
  </div>
</nav>

<script>
    // Close navbar when clicking outside
    document.addEventListener('click', function (event) {
        var clickover = event.target;
        var _opened = document.querySelector(".navbar-collapse").classList.contains("show");
        if (_opened === true && !clickover.closest('.navbar')) {
            document.querySelector(".navbar-toggler").click();
        }
    });
</script>
