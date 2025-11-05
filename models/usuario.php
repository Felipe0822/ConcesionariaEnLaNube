<?php
require_once "conexion.php";

class Usuario {
    private $db;

    public function __construct() {
        $this->db = Conexion::getInstance()->getConnection();
    }

    // ==========================
    // 🔹 Registrar nuevo usuario
    // ==========================
    public function registrarUsuario($nombre, $apellido, $cedula, $correo, $contrasena) {
        try {
            $rol = "cliente"; // Siempre cliente
            $hash = password_hash($contrasena, PASSWORD_BCRYPT);

            $query = "INSERT INTO usuarios (nombre, apellido, cedula, correo, contrasena, rol) 
                    VALUES (:nombre, :apellido, :cedula, :correo, :contrasena, :rol)";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(":nombre", $nombre);
            $stmt->bindParam(":apellido", $apellido);
            $stmt->bindParam(":cedula", $cedula);
            $stmt->bindParam(":correo", $correo);
            $stmt->bindParam(":contrasena", $hash);
            $stmt->bindParam(":rol", $rol);
            $stmt->execute();

            return true;
        } catch (PDOException $e) {
            error_log("❌ Error al registrar usuario: " . $e->getMessage());
            return false;
        }
    }

    // ==========================
    // 🔹 Obtener usuario por correo
    // ==========================
    public function obtenerUsuarioPorCorreo($correo) {
    try {
        $sql = "SELECT idUsuario, nombre, apellido, cedula, correo, contrasena, rol
                FROM usuarios
                WHERE correo = :correo
                LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':correo', $correo);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error obtenerUsuarioPorCorreo: " . $e->getMessage());
        return false;
    }
}


    // ==========================
    // 🔹 Obtener todos los usuarios
    // ==========================
    public function obtenerUsuarios() {
        try {
            $stmt = $this->db->prepare("SELECT * FROM usuarios");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("❌ Error al obtener usuarios: " . $e->getMessage());
            return [];
        }
    }

    // ==========================
    // 🔹 Obtener usuario por ID
    // ==========================
    public function obtenerPorId($id) {
        try {
            $stmt = $this->db->prepare("SELECT * FROM usuarios WHERE idUsuario = :id");
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("❌ Error al obtener usuario por ID: " . $e->getMessage());
            return null;
        }
    }

    // ==========================
    // 🔹 Actualizar usuario
    // ==========================
    public function actualizarUsuario($idUsuario, $nombre, $apellido, $cedula, $correo, $contrasena, $rol) {
    try {
        $query = "UPDATE usuarios 
                SET nombre = :nombre, apellido = :apellido, cedula = :cedula, 
                    correo = :correo, contrasena = :contrasena, rol = :rol 
                WHERE idUsuario = :idUsuario";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':nombre', $nombre);
        $stmt->bindParam(':apellido', $apellido);
        $stmt->bindParam(':cedula', $cedula);
        $stmt->bindParam(':correo', $correo);
        $stmt->bindParam(':contrasena', $contrasena);
        $stmt->bindParam(':rol', $rol);
        $stmt->bindParam(':idUsuario', $idUsuario);
        return $stmt->execute();
    } catch (PDOException $e) {
        error_log("Error al actualizar usuario: " . $e->getMessage());
        return false;
    }
}


    // ==========================
    // 🔹 Eliminar usuario
    // ==========================
    public function eliminar($id) {
        try {
            $stmt = $this->db->prepare("DELETE FROM usuarios WHERE idUsuario = :id");
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("❌ Error al eliminar usuario: " . $e->getMessage());
            return false;
        }
    }
}
?>
