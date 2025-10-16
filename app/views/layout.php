<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title><?= $title ?? 'OrbisTask' ?></title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

  <!-- 🔝 Navegación -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container-fluid">
      <a class="navbar-brand" href="#">OrbisTask</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <?php if (isset($_SESSION['user_role'])): ?>
            <?php if ($_SESSION['user_role'] === 'admin'): ?>
              <li class="nav-item"><a class="nav-link" href="/OrbisTask/public/admin.php">Panel Admin</a></li>
            <?php else: ?>
              <li class="nav-item"><a class="nav-link" href="/OrbisTask/public/dashboard.php">Mis Tareas</a></li>
            <?php endif; ?>
            <li class="nav-item"><a class="nav-link" href="/OrbisTask/public/logout.php">Cerrar sesión</a></li>
          <?php else: ?>
            <li class="nav-item"><a class="nav-link" href="/OrbisTask/public/login.php">Login</a></li>
          <?php endif; ?>
        </ul>
      </div>
    </div>
  </nav>

  <!-- 📦 Contenido principal -->
  <main class="container py-4">
    <?= $content ?? '' ?>
  </main>

  <!-- 👣 Pie de página -->
  <footer class="bg-light text-center py-3 border-top">
    <small>© <?= date('Y') ?> OrbisTask. Proyecto de Bryan.</small>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>