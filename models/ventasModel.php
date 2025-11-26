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

public function listarInformeCompras() {

    $sql = "SELECT 
                v.idVenta,
                u.nombre,
                u.apellido,
                a.Modelo AS modelo,
                m.nombreMarca AS marca,
                v.total AS precio,
                v.fecha
            FROM ventas v
            INNER JOIN usuarios u ON v.idUsuario = u.idUsuario
            INNER JOIN automoviles a ON v.idAutomovil = a.idAutomovil
            INNER JOIN marcas m ON a.idMarca = m.idMarca
            ORDER BY v.fecha DESC";

    $stmt = $this->db->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

public function obtenerResumenIngresos() {

    $resumen = [];

    // 1. Ingresos acumulados
    $sql = "SELECT SUM(total) AS ingresos FROM ventas";
    $stmt = $this->db->prepare($sql);
    $stmt->execute();
    $resumen["ingresos"] = $stmt->fetch(PDO::FETCH_ASSOC)["ingresos"] ?? 0;

    // 2. Autos vendidos
    $sql = "SELECT COUNT(*) AS vendidos FROM ventas";
    $stmt = $this->db->prepare($sql);
    $stmt->execute();
    $resumen["autosVendidos"] = $stmt->fetch(PDO::FETCH_ASSOC)["vendidos"];

    // 3. Compras realizadas este mes
    $sql = "SELECT COUNT(*) AS comprasMes 
            FROM ventas 
            WHERE MONTH(fecha) = MONTH(CURRENT_DATE())
            AND YEAR(fecha) = YEAR(CURRENT_DATE())";
    $stmt = $this->db->prepare($sql);
    $stmt->execute();
    $resumen["comprasMes"] = $stmt->fetch(PDO::FETCH_ASSOC)["comprasMes"];

    // 4. Autos sin vender
    $sql = "SELECT COUNT(*) AS sinVender 
            FROM automoviles 
            WHERE vendido = 0";
    $stmt = $this->db->prepare($sql);
    $stmt->execute();
    $resumen["sinVender"] = $stmt->fetch(PDO::FETCH_ASSOC)["sinVender"];

    return $resumen;
}


}

