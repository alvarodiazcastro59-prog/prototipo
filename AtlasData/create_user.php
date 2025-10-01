<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/models/User.php';

$db = new Database();
$conn = $db->connect();
$user = new User($conn);

$basePassword = "123456"; // contraseña base para todos
$usuariosCreados = 0;

for ($i = 1; $i <= 30; $i++) {
    $name = "Usuario $i";
    $email = "usuario$i@example.com";
    $password = password_hash($basePassword, PASSWORD_BCRYPT);
    $role = ($i % 10 === 0) ? "admin" : "user"; // cada 10º usuario será admin

    $sql = "INSERT INTO users (name, email, password, role, active) 
            VALUES (:name, :email, :password, :role, 1)";
    $stmt = $conn->prepare($sql);

    $stmt->bindParam(":name", $name);
    $stmt->bindParam(":email", $email);
    $stmt->bindParam(":password", $password);
    $stmt->bindParam(":role", $role);

    if ($stmt->execute()) {
        $usuariosCreados++;
        echo "✅ Usuario $i creado: $email ($role)\n";
    } else {
        echo "❌ Error al crear Usuario $i\n";
    }
}

echo "\nTotal usuarios creados: $usuariosCreados\n";
