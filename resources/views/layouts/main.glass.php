<!DOCTYPE html>
<html lang="id">

<head>
    <title>Hexa Framework</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="/css/style.css">
    <script src="/js/app.js" defer></script>
</head>

<body class="bg-light">

    <?php
    $session = new \Hexa\Core\Session();
    $successMsg = $session->getFlash('success');
    if ($successMsg): ?>
        <div class="alert alert-success">
            <?= $successMsg ?>
        </div>
    <?php endif; ?>
    <nav>
        <a href="/">Home</a>

        @auth
        <a href="/dashboard">Dashboard</a>
        <a href="/logout">Logout</a>
        <span>Halo, {{ $username }}!</span>
        @endauth

        @guest
        <a href="/login">Login</a>
        <a href="/register">Daftar</a>
        @endguest
    </nav>

    <div class="container">
        {{content}}
    </div>

    <footer class="text-center mt-5 py-3">
        <p>&copy; 2026 Hexa Framework - Akmal Raditya</p>
    </footer>
</body>

</html>