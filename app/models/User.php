<?php
// /app/models/User.php

require_once __DIR__ . '/../../config/database.php';

class User {
    private $conn;
    private $table = "users";

    public function __construct() {
        $db = new Database();
        $this->conn = $db->connect();
    }

    // Buscar usuario por email
    public function findByEmail($email) {
        $query = "SELECT * FROM " . $this->table . " WHERE email = :email LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":email", $email);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Verificar contraseña
    public function verifyPassword($inputPassword, $storedHash) {
        // Si usas MD5 (como en tu SQL inicial):
        return md5($inputPassword) === $storedHash;

        // Si luego usas password_hash():
        // return password_verify($inputPassword, $storedHash);
    }
}