<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Stock Coffee Shop</title>
    <link rel="shortcut icon" href="/assets/img/coffee-logo.ico" type="image/x-icon">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.2/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Raleway:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/admin.css">
</head>
<body class="admin">
<div class="login-wrap">
    <section class="login-side">
        <h1>Stok menu, terkendali sejak biji pertama.</h1>
        <p>Masuk untuk mengelola produk, harga, dan ketersediaan menu coffee shop.</p>
    </section>
    <section class="login-form-side">
        <div class="login-box">
            <h2 class="mb-1">Stock Coffee Shop</h2>
            <p class="text-muted mb-4">Masuk sebagai admin.</p>

            <form id="login-form" novalidate>
                <div class="mb-3">
                    <label for="username" class="form-label fw-semibold">Username</label>
                    <input type="text" id="username" class="form-control form-control-lg" autocomplete="username" required autofocus>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label fw-semibold">Password</label>
                    <input type="password" id="password" class="form-control form-control-lg" autocomplete="current-password" required>
                </div>
                <div id="login-error" class="alert alert-danger d-none" role="alert"></div>
                <button type="submit" class="btn btn-coffee btn-lg w-100">Masuk</button>
            </form>
            <a href="/" class="d-inline-block mt-4 text-decoration-none text-muted"><i class="bi bi-arrow-left me-1"></i>Kembali ke website</a>
        </div>
    </section>
</div>

<script src="/js/api.js"></script>
<script src="/js/login.js"></script>
</body>
</html>
