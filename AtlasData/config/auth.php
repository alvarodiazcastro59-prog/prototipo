<?php
// config/auth.php
// Manejo básico de autenticación y sesiones

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Inicia sesión para un usuario.
 */
function login_user($user)
{
    $_SESSION['user'] = [
        'id'    => $user['id'],
        'name'  => $user['name'],
        'email' => $user['email'],
        'role'  => $user['role']
    ];
}

/**
 * Cierra la sesión del usuario.
 */
function logout_user()
{
    session_unset();
    session_destroy();
    header("Location: " . BASE_URL . "views/auth/login.php");
    exit;
}

/**
 * Verifica si hay usuario logueado.
 */
function is_logged_in()
{
    return isset($_SESSION['user']);
}

/**
 * Devuelve el usuario actual logueado.
 */
function current_user()
{
    return $_SESSION['user'] ?? null;
}

/**
 * Requiere autenticación obligatoria.
 */
function require_login()
{
    if (!is_logged_in()) {
        header("Location: " . BASE_URL . "views/auth/login.php");
        exit;
    }
}
