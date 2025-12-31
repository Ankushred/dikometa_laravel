<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>DIKOMETA System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.4.1/css/responsive.bootstrap5.min.css">

    <style>
        :root { --primary-bg: #f4f6f9; }
        body { background-color: var(--primary-bg); font-family: 'Segoe UI', sans-serif; overflow-x: hidden; }
        
        /* Sidebar CSS */
        #wrapper { display: flex; width: 100%; overflow: hidden; }
        
        #sidebar-wrapper { 
            min-height: 100vh; 
            margin-left: -15rem; 
            transition: margin .25s ease-out; 
            background-color: #343a40; 
            color: #fff; 
            width: 15rem;
            flex-shrink: 0;
        }
        
        #sidebar-wrapper .sidebar-heading { 
            padding: 1rem 1.25rem; 
            font-size: 1.2rem; 
            font-weight: bold; 
            background: #17a2b8; 
            color: white; 
        }
        
        #page-content-wrapper { 
            flex-grow: 1; 
            min-width: 0; 
            width: 100%; 
            transition: margin .25s ease-out; 
        }
        
        /* Toggled State */
        body.sb-sidenav-toggled #sidebar-wrapper { margin-left: 0; }
        
        /* Responsive Behavior */
        @media (min-width: 768px) {
            #sidebar-wrapper { margin-left: 0; }
            #page-content-wrapper { width: 100%; }
            body.sb-sidenav-toggled #sidebar-wrapper { margin-left: -15rem; }
        }

        /* Sidebar Links */
        .list-group-item { border: none; padding: 15px 20px; background-color: #343a40; color: #cfd8dc; }
        .list-group-item:hover { background-color: #495057; color: #fff; }
        .list-group-item.active { background-color: #17a2b8; color: white; font-weight: bold; }
        .list-group-item i { width: 25px; text-align: center; margin-right: 10px; }
    </style>
</head>
<body>

    <div class="d-flex" id="wrapper">
        
        @include('layouts.sidebar')

        <div id="page-content-wrapper">
            
            <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom shadow-sm px-4">
                <button class="btn btn-light" id="sidebarToggle"><i class="fas fa-bars"></i></button>
                
                <div class="ms-auto font-weight-bold text-muted small">
                    <i class="far fa-clock me-1"></i> <span id="realtimeClock">Loading...</span>
                </div>
            </nav>

            <div class="container-fluid px-4 py-4">
                @yield('content')
            </div>

        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.4.1/js/dataTables.responsive.min.js"></script>

    <script>
        // Realtime Clock
        function updateClock() {
            const now = new Date();
            const options = { day: 'numeric', month: 'long', year: 'numeric', hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: false };
            document.getElementById('realtimeClock').innerText = now.toLocaleString('id-ID', options); 
        }
        updateClock();
        setInterval(updateClock, 1000);

        // Sidebar Toggle Logic
        window.addEventListener('DOMContentLoaded', event => {
            const sidebarToggle = document.body.querySelector('#sidebarToggle');
            if (sidebarToggle) {
                sidebarToggle.addEventListener('click', event => {
                    event.preventDefault();
                    document.body.classList.toggle('sb-sidenav-toggled');
                });
            }
        });
    </script>

    @stack('scripts')

</body>
</html>