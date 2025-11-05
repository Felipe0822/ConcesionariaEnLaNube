<?php
require_once "conexion.php";

class Marca {
    private $db;

    public function __construct() {
        $this->db = Conexion::getInstance()->getConnection();
    }

    public function registrarMarca($nombreMarca) {
        try {
            $query = "INSERT INTO Marcas (nombreMarca) VALUES (:nombreMarca)";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(":nombreMarca", $nombreMarca);
            $stmt->execute();
            return true;
        } catch (PDOException $e) {
            error_log("❌ Error al registrar marca: " . $e->getMessage());
            return false;
        }
    }

    public function obtenerMarcas() {
        $query = "SELECT * FROM Marcas";
        $stmt = $this->db->query($query);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function eliminarMarca($id) {
        try {
            $query = "DELETE FROM Marcas WHERE idMarca = :id";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(":id", $id, PDO::PARAM_INT);
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("❌ Error al eliminar marca: " . $e->getMessage());
            return false;
        }
    }
}
