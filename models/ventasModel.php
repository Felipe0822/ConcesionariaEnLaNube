<?php
require_once "conexion.php";

class ventasModel {

    private $db;

    public function __construct() {
        $this->db = conexion::getInstance()->getConnection();
    }

    public function registrarVenta($idUsuario, $idAutomovil, $total) {

        $sql = "INSERT INTO ventas (idUsuario, idAutomovil, total, fecha)
                VALUES (:usuario, :auto, :total, NOW())";

        $stmt = $this->db->prepare($sql);

        $stmt->bindParam(":usuario", $idUsuario, PDO::PARAM_INT);
        $stmt->bindParam(":auto", $idAutomovil, PDO::PARAM_INT);
        $stmt->bindParam(":total", $total);

        return $stmt->execute() ? "ok" : "error";
    }

    public function listarVentasUsuario($idUsuario) {

        $sql = "SELECT 
                    v.idVenta,
                    v.fecha,
                    v.total,

                    a.Modelo AS modelo,
                    a.foto,
                    m.nombreMarca AS marca

                FROM ventas v
                INNER JOIN automoviles a ON v.idAutomovil = a.idAutomovil
                INNER JOIN marcas m ON a.idMarca = m.idMarca
                WHERE v.idUsuario = :usuario
                ORDER BY v.idVenta DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([":usuario" => $idUsuario]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

