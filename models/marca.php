<?php
require_once "conexion.php";

class Marca {
    private $db;

    public function __construct() {
        $this->db = Conexion::getInstance()->getConnection();
    }

    public function registrarMarca($nombreMarca){
        try{
            $query = "INSERT INTO marcas(nombreMarca)VALUES(:nombreMarca)";
            $stmt = $this->db->prepare($query)

            $stmt->bindParam(":nombreMarca",$nombreMarca);
            $stmt->execute();

            return true;
        }catch (PDOException $e) {
            error_log("❌ Error al registrar marca: " . $e->getMessage());
            return false;
        }
    }
}
