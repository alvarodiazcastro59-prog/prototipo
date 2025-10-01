<?php
// config/database.php
// Clase simple de conexión a la base de datos usando PDO.
// Asume que config/config.php define: DB_HOST, DB_NAME, DB_USER, DB_PASS, DB_CHARSET

if (!defined('DB_HOST')) {
    // Si no se han cargado las constantes, intentar cargar config.php
    $config_path = __DIR__ . '/config.php';
    if (file_exists($config_path)) {
        require_once $config_path;
    }
}

class Database
{
    private $host;
    private $db_name;
    private $username;
    private $password;
    private $charset;
    private $conn = null;

    public function __construct()
    {
        // Leer constantes definidas en config/config.php
        $this->host     = defined('DB_HOST') ? DB_HOST : '127.0.0.1';
        $this->db_name  = defined('DB_NAME') ? DB_NAME : 'mi_base_de_datos';
        $this->username = defined('DB_USER') ? DB_USER : 'root';
        $this->password = defined('DB_PASS') ? DB_PASS : '';
        $this->charset  = defined('DB_CHARSET') ? DB_CHARSET : 'utf8mb4';
    }

    /**
     * Devuelve una instancia PDO conectada.
     *
     * @return PDO
     * @throws PDOException
     */
    public function connect()
    {
        if ($this->conn !== null) {
            return $this->conn;
        }

        $dsn = "mysql:host={$this->host};dbname={$this->db_name};charset={$this->charset}";

        try {
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];

            $this->conn = new PDO($dsn, $this->username, $this->password, $options);
            return $this->conn;
        } catch (PDOException $e) {
            // Manejo mínimo de error: terminar y mostrar mensaje (puedes personalizar más tarde)
            http_response_code(500);
            echo "Error de conexión a la base de datos: " . htmlspecialchars($e->getMessage());
            exit;
        }
    }

    /**
     * Cierra la conexión (opcional).
     */
    public function disconnect()
    {
        $this->conn = null;
    }
}
