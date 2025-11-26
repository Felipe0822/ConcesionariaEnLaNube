<?php
class conexion {
    private static $instance = null;
    private $pdo;

    private function __construct() {
        $host = "localhost";
        $dbname = "concesionaria";
        $username = "pipe";
        $password = "";

        try {
        $this->pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $this->pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
    } catch (PDOException $e) {
        die("Error de conexión: " . $e->getMessage());
    }
    }

    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new conexion();
        }
        return self::$instance;
    }

    public function getConnection() {
        return $this->pdo;
    }
}

?>
