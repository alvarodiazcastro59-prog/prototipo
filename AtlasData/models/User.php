<?php
// models/User.php

class User
{
    private $conn;
    private $table = "users";

    public function __construct($db)
    {
        $this->conn = $db;
    }

    /**
     * Busca usuario por email.
     */
    public function findByEmail($email)
    {
        $sql = "SELECT * FROM {$this->table} WHERE email = :email LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(":email", $email);
        $stmt->execute();
        return $stmt->fetch();
    }

    /**
     * Crea un nuevo usuario.
     */
    public function create($name, $email, $password, $role = 'user')
    {
        $sql = "INSERT INTO {$this->table} (name, email, password, role) 
                VALUES (:name, :email, :password, :role)";
        $stmt = $this->conn->prepare($sql);

        $hash = password_hash($password, PASSWORD_BCRYPT);

        $stmt->bindParam(":name", $name);
        $stmt->bindParam(":email", $email);
        $stmt->bindParam(":password", $hash);
        $stmt->bindParam(":role", $role);

        return $stmt->execute();
    }

    /**
     * Lista todos los usuarios.
     */
    public function getAll()
    {
        $sql = "SELECT id, name, email, role, active, created_at 
                FROM {$this->table}";
        $stmt = $this->conn->query($sql);
        return $stmt->fetchAll();
    }

    /**
     * Cambiar estado (activar/desactivar).
     */
    public function setActive($id, $active)
    {
        $sql = "UPDATE {$this->table} SET active = :active WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(":active", $active, PDO::PARAM_INT);
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        return $stmt->execute();
    }
}
