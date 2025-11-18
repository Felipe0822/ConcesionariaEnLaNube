<?php
require_once "models/automovil.php";
require_once "models/marca.php";

class automovilesController {

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function obtenerAutomoviles() {
        $automovil = new Automovil();
        return $automovil->obtenerAutomoviles();
    }

    
    
    public function agregarAutomovil() {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") return;

        $marca = $_POST["idMarca"];
        $modelo = $_POST["modelo"];
        $precio = $_POST["precio"];
        $foto = null;

        // Manejo de imagen
        if (!empty($_FILES["foto"]["name"])) {
            $directorio = "public/uploads/autos/";

            if (!is_dir($directorio)) {
                mkdir($directorio, 0755, true);
            }

            $nombreArchivo = uniqid() . "_" . basename($_FILES["foto"]["name"]);
            $rutaDestino = $directorio . $nombreArchivo;

            if (move_uploaded_file($_FILES["foto"]["tmp_name"], $rutaDestino)) {
                $foto = $rutaDestino;
            }
        }

        $automovil = new Automovil();
        $ok = $automovil->agregarAutomovil($marca, $modelo, $precio, $foto);

        if ($ok) {
            header("Location: index.php?page=automoviles&success=1");
        } else {
            header("Location: index.php?page=automoviles&error=1");
        }
        exit;
    }

    public function eliminarAutomovil() {
        if (!isset($_GET["id"])) return;

        $id = intval($_GET["id"]);
        $automovil = new Automovil();

        if ($automovil->eliminarAutomovil($id)) {
            echo "Usuario eliminado correctamente.";
            header("Location: index.php?page=automoviles&deleted=1");
        } else {
            echo "Error al eliminar usuario.";
            header("Location: index.php?page=automoviles&error=1");
        }
        exit;
    }


    public function autosCliente() {
    $automovil = new Automovil();
    return $automovil->obtenerDisponibles();
}




}
?>
