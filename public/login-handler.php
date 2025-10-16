<?php
require_once '../app/controllers/AuthController.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    $auth = new AuthController();
    $auth->login($email, $password);
} else {
    header("Location: /OrbisTask/public/login.php");
    exit;
}