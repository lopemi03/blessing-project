<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free/css/all.min.css">
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

    <!-- Navbar -->
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <ul class="navbar-nav ms-auto">
            <li class="nav-item">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="nav-link btn btn-link" style="display:inline; padding:0; border:none;">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </button>
                </form>
            </li>
        </ul>
    </nav>

    <!-- Sidebar -->
    <aside class="main-sidebar sidebar-dark-primary elevation-4">
        <a href="#" class="brand-link">
            <span class="brand-text font-weight-light">AdminDash</span>
        </a>
        <div class="sidebar">
            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column" role="menu">
                 <li class="nav-item">
                        <a href="{{ url('admin/dashboard') }}" class="nav-link active"><i class="nav-icon fas fa-tachometer-alt"></i><p>Dashboard</p></a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ url('admin/events') }}" class="nav-link"><i class="nav-icon fas fa-calendar"></i><p>Events</p></a>
                    </li>
                </ul>
            </nav>
        </div>
    </aside>

    <!-- Content Wrapper -->
    <div class="content-wrapper p-3">
        <section class="content-header">
            <h1>Dashboard</h1>
        </section>
        <div class="row g-3">
          <div class="col-md-4">
            <div class="p-3 text-white" style="background-color:#17a2b8; border-radius:8px;">
              <div style="font-size:2rem; font-weight:bold;">{{ $eventsCount }}</div>
              <div>Number of Events</div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="p-3 text-white" style="background-color:#28a745; border-radius:8px;">
              <div style="font-size:2rem; font-weight:bold;">{{ $bookedEventsCount }}</div>
              <div>Attendance for All Events</div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="p-3 text-white" style="background-color:#fd7e14; border-radius:8px;">
              <div style="font-size:2rem; font-weight:bold;">{{ $bookedEventsCount }}</div>
              <div>Booked Events</div>
            </div>
          </div>
        </div>

        <!-- Add Event Button -->
        <div class="mb-3 mt-4 text-end">
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addEventModal">
                <i class="fas fa-plus"></i> Add Event
            </button>
        </div>
    </div>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>

<!-- Print Function -->
<script>
    function printDiv(divId) {
        var content = document.getElementById(divId).innerHTML;
        var win = window.open('', '', 'height=700,width=900');
        win.document.write('<html><head><title>Print Bookings</title>');
        win.document.write('<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">');
        win.document.write('</head><body>');
        win.document.write(content);
        win.document.write('</body></html>');
        win.document.close();
        win.print();
    }
</script>

</body>
</html>
