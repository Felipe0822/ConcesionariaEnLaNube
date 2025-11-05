<?php
require_once __DIR__ . '/../models/usuario.php';

class usuariosController {

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    // ============================
    // 🔹 REGISTRO DE USUARIO
    // ============================
    public function registrar() {
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $nombre = $_POST["nombre"];
        $apellido = $_POST["apellido"];
        $cedula = $_POST["cedula"];
        $correo = $_POST["correo"];
        $contrasena = $_POST["contrasena"]; // ← sin hash
        $rol = 'cliente';

        $usuario = new usuario();
        $resultado = $usuario->registrarUsuario($nombre, $apellido, $cedula, $correo, $contrasena);

        if ($resultado) {
            header("Location: index.php?page=login&success=1");
        } else {
            header("Location: index.php?page=registro&error=1");
        }
        exit();
    }
}



    // ============================
    // 🔹 LOGIN DE USUARIO
    // ============================
    public function login() {
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $correo = $_POST["correo"];
        $contrasena = $_POST["contrasena"];

        $usuario = new usuario();
        $datosUsuario = $usuario->obtenerUsuarioPorCorreo($correo);

        if ($datosUsuario) {
            $hashBD = $datosUsuario["contrasena"];

            // 🔐 Verificamos primero con password_verify (hash bcrypt)
            // y si no coincide, probamos comparación directa (texto plano)
            if (password_verify($contrasena, $hashBD) || $contrasena === $hashBD) {
                $_SESSION["usuario"] = $datosUsuario;

                // Redirección según rol
                if ($datosUsuario["rol"] === "admin") {
                    header("Location: index.php?page=usuarios");
                } else {
                    header("Location: index.php?page=inicio");
                }
                exit();
            }
        }

        // ❌ Si no pasa ninguna verificación
        header("Location: index.php?page=login&error=1");
        exit();
    }
}





    // ============================
    // 🔹 LISTAR USUARIOS (ADMIN)
    // ============================
    public function listarUsuarios() {
        $this->verificarAdmin();
        $usuario = new usuario();
        return $usuario->obtenerUsuarios();
    }

    public function obtenerUsuarioPorId($id) {
    require_once "models/usuario.php";
    $usuarioModel = new usuario();
    return $usuarioModel->obtenerPorId($id);
}


    // ============================
    // 🔹 ELIMINAR USUARIO
    // ============================
    public function eliminarUsuario($id) {
    require_once "models/usuario.php";
    $usuarioModel = new usuario();
    if ($usuarioModel->eliminar($id)) {
        echo "Usuario eliminado correctamente.";
    } else {
        echo "Error al eliminar usuario.";
    }
}



    // ============================
    // 🔹 VERIFICAR ROL ADMIN
    // ============================
    private function verificarAdmin() {
        if (!isset($_SESSION["usuario"]) || $_SESSION["usuario"]["rol"] !== "admin") {
            header("Location: index.php?page=login");
            exit();
        }
    }

    // ============================
    // 🔹 CERRAR SESIÓN
    // ============================
    public function logout() {
        session_destroy();
        header("Location: index.php?page=login");
        exit();
    }


    public function actualizar() {
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $idUsuario = $_POST["idUsuario"];
        $nombre = $_POST["nombre"];
        $apellido = $_POST["apellido"];
        $cedula = $_POST["cedula"];
        $correo = $_POST["correo"];
        $rol = $_POST["rol"];
        $contrasena = $_POST["contrasena"];

        $usuario = new usuario();

        if (!empty($contrasena)) {
            $contrasena = password_hash($contrasena, PASSWORD_DEFAULT);
        } else {
            $usuarioActual = $usuario->obtenerPorId($idUsuario);
            $contrasena = $usuarioActual["contrasena"];
        }

        $resultado = $usuario->actualizarUsuario($idUsuario, $nombre, $apellido, $cedula, $correo, $contrasena, $rol);

        if ($resultado) {
            header("Location: index.php?page=usuarios&actualizado=1");
            exit;
        } else {
            echo "Error al actualizar usuario.";
        }
    }
}



}
if (isset($_GET['action']) && $_GET['action'] == 'eliminar' && isset($_GET['id'])) {
    $controller = new usuariosController();
    $controller->eliminarUsuario($_GET['id']);
}
