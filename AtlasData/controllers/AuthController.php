<?php
// controllers/AuthController.php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../models/User.php';

class AuthController
{
    private $db;
    private $userModel;

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->connect();
        $this->userModel = new User($this->db);
    }

    /**
     * Muestra el formulario de login.
     */
    public function loginForm()
    {
        require __DIR__ . '/../views/auth/login.php';
    }

    /**
     * Procesa el login.
     */
    public function login()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            $user = $this->userModel->findByEmail($email);

            if ($user && password_verify($password, $user['password'])) {
                login_user($user);
                header("Location: " . BASE_URL . "views/home/dashboard.php");
                exit;
            } else {
                $error = "Credenciales inválidas.";
                require __DIR__ . '/../views/auth/login.php';
            }
        } else {
            $this->loginForm();
        }
    }

    /**
     * Cierra sesión y redirige.
     */
    public function logout()
    {
        logout_user();
    }
}
