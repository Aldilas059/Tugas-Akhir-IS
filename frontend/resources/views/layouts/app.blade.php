<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Stock Coffee Shop')</title>
    <link rel="shortcut icon" href="/assets/img/coffee-logo.ico" type="image/x-icon">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.2/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Raleway:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/admin.css">
</head>
<body class="admin">
<div class="shell">
    <aside class="sidebar">
        <a href="/dashboard" class="brand">
            <img src="/assets/img/coffee-logo.svg" alt="Logo">
            <span class="brand-text">Stock<br>Coffee Shop</span>
        </a>
        <nav class="nav flex-column">
            <a class="nav-link {{ request()->is('dashboard') ? 'active' : '' }}" href="/dashboard"><i class="bi bi-grid-1x2"></i> Dashboard</a>
            <a class="nav-link {{ request()->is('form') ? 'active' : '' }}" href="/form"><i class="bi bi-pencil-square"></i> Form</a>
            <a class="nav-link" href="/"><i class="bi bi-globe2"></i> Website</a>
        </nav>
    </aside>

    <div class="main">
        <header class="topbar">
            <h1>@yield('heading')</h1>
            <div class="d-flex align-items-center gap-3">
                <span><i class="bi bi-person-circle me-1"></i><span id="user-name">...</span></span>
                <button id="btn-logout" class="btn btn-sm btn-outline-coffee"><i class="bi bi-box-arrow-right me-1"></i>Logout</button>
            </div>
        </header>
        <main class="content">
            @yield('content')
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="/js/api.js"></script>
<script>
    requireLogin();
    document.getElementById("btn-logout").addEventListener("click", logout);
</script>
@stack('scripts')
</body>
</html>
