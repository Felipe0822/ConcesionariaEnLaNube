<?php
require_once __DIR__ . '/../models/marca.php';

class marcasController {

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    // ==========================
    // 🔹 Listar todas las marcas
    // ==========================
    public function listarMarcas() {
        $this->verificarAdmin();
        $marca = new Marca();
        return $marca->obtenerMarcas();
    }

    // ==========================
    // 🔹 Registrar una marca
    // ==========================
    public function registrarMarca() {
        $this->verificarAdmin();

        if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["nombreMarca"])) {
            $nombreMarca = trim($_POST["nombreMarca"]);

            if (empty($nombreMarca)) {
                header("Location: index.php?page=marcas&error=1");
                exit;
            }

            $marca = new Marca();
            $resultado = $marca->registrarMarca($nombreMarca);

            if ($resultado) {
                header("Location: index.php?page=marcas&success=1");
            } else {
                header("Location: index.php?page=marcas&error=2");
            }
            exit;
        }
    }

    // ==========================
    // 🔹 Eliminar una marca
    // ==========================
    public function eliminarMarca($id) {
        $this->verificarAdmin();

        $marca = new Marca();
        if ($marca->eliminarMarca($id)) {
            header("Location: index.php?page=marcas&deleted=1");
        } else {
            header("Location: index.php?page=marcas&error=3");
        }
        exit;
    }

    // ==========================
    // 🔹 Verificación de rol admin
    // ==========================
    private function verificarAdmin() {
        if (!isset($_SESSION["usuario"]) || $_SESSION["usuario"]["rol"] !== "admin") {
            header("Location: index.php?page=login");
            exit;
        }
    }
}
