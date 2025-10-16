<?php
// /app/controllers/AuthController.php

require_once __DIR__ . '/../models/User.php';
session_start();

class AuthController {
    private $userModel;

    public function __construct() {
        $this->userModel = new User();
    }

    public function login($email, $password) {
        $user = $this->userModel->findByEmail($email);

        if ($user && $this->userModel->verifyPassword($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id_user'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_role'] = $user['role'];

            // Redirigir según el rol
            if ($user['role'] === 'admin') {
                header("Location: /OrbisTask/public/admin.php");
            } else {
                header("Location: /OrbisTask/public/dashboard.php");
            }
            exit;
        } else {
            // Error de login
            $_SESSION['error'] = "Credenciales inválidas.";
            header("Location: /OrbisTask/public/login.php");
            exit;
        }
    }

    public function logout() {
        session_destroy();
        header("Location: /OrbisTask/public/login.php");
        exit;
    }
}