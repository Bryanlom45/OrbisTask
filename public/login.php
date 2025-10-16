<?php
session_start();
ob_start();
include_once '../app/views/auth/login.php';
$content = ob_get_clean();
$title = "Login – OrbisTask";
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title><?= $title ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <?= $content ?>
</body>
</html>