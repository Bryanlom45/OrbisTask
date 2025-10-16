<?php
session_start();

// Verificar si es usuario
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'usuario') {
    header("Location: login.php");
    exit;
}

// Capturar contenido dinámico
ob_start();
?>

<h2>📋 Hola, <?= htmlspecialchars($_SESSION['user_name']) ?></h2>
<p>Aquí puedes ver y gestionar tus tareas.</p>
<a href="logout.php" class="btn btn-danger">Cerrar sesión</a>

<?php
$content = ob_get_clean();
$title = "Mis Tareas – OrbisTask";
include_once '../app/views/layout.php';