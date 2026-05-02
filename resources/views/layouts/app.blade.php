<!DOCTYPE html>
<html>
<head>
    <title>Task Manager</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>

<div class="container mt-5">

    <!-- Navbar / Header -->
    <nav class="navbar navbar-expand-lg custom-navbar mb-4 px-3">
    <div class="container-fluid">

        <!-- Left: App Name -->
        <span class="navbar-brand fw-bold fs-4">
            📝Task Manager
        </span>

        <!-- Right: Actions -->
        <div class="d-flex align-items-center gap-2">

            <a href="/tasks" class="btn btn-outline-light btn-sm">
                Home
            </a>

        </div>

    </div>
    </nav>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert" id="successAlert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <!-- Page Content -->
    @yield('content')

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- Custom JS -->
<script src="{{ asset('js/script.js') }}"></script>

</body>
</html>