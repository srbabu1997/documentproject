<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #0f172a;
            color: #e2e8f0;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            background: #111827;
            position: fixed;
            padding-top: 20px;
        }

        .sidebar a {
            color: #9ca3af;
            padding: 12px 20px;
            display: block;
            text-decoration: none;
            border-radius: 8px;
            margin: 5px 10px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #2563eb;
            color: white;
        }

        .content {
            margin-left: 250px;
            padding: 20px;
        }

        .header {
            background: #111827;
            padding: 15px 20px;
            border-bottom: 1px solid #1f2937;
            margin-bottom: 20px;
        }

        .card {
            background: #1e293b;
            border: none;
            border-radius: 15px;
        }
body {
    background-color: #0f172a;
    color: white;
}

       

        .btn-primary {
            background: #2563eb;
            border: none;
        }

        .btn-primary:hover {
            background: #1d4ed8;
        }

        
    </style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <h4 class="text-center text-white mb-4">Admin Panel</h4>

    <a href="{{ route('dashboard') }}">Dashboard</a>
    <a href="{{ route('documents.index') }}" class="active">Documents</a>
</div>

<!-- Content -->
<div class="content">

    <!-- Header -->
    <div class="header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">@yield('title')</h5>
        <div>
            <span class="me-3">Babu S R</span>
            <span class="badge bg-warning">🔔</span>
        </div>
    </div>

    @yield('content')
    @yield('scripts')
@if(session('success'))
    <div id="successToast" class="toast-success">
        ✔ {{ session('success') }}
    </div>
@endif

<style>
.toast-success {
    position: fixed;
    top: 20px;
    right: 20px;
    background: #16a34a;
    color: white;
    padding: 14px 20px;
    border-radius: 8px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.3);
    font-size: 14px;
    opacity: 0;
    transform: translateY(-20px);
    animation: slideIn 0.4s forwards;
    z-index: 9999;
}

@keyframes slideIn {
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>

<script>
window.onload = function() {
    let toast = document.getElementById('successToast');
    if (toast) {
        setTimeout(() => {
            toast.style.opacity = "0";
            toast.style.transform = "translateY(-20px)";
        }, 3000);

        setTimeout(() => {
            toast.remove();
        }, 3500);
    }
};
</script>



</div>

<!-- Bootstrap JS -->



</body>
</html>
