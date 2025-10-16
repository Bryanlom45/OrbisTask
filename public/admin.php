<?php
session_start();

// Verificar si es admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Panel de Administración – OrbisTask</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container mt-5">
    <h2>👑 Bienvenido, <?= htmlspecialchars($_SESSION['user_name']) ?> (Admin)</h2>
    <p>Desde aquí puedes gestionar usuarios y tareas.</p>
    <a href="logout.php" class="btn btn-danger">Cerrar sesión</a>
  </div>
</body>
</html>