<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once "controllers/mvcController.php";
require_once "controllers/usuariosController.php";
require_once "controllers/marcasController.php";
require_once "models/conexion.php";
require_once "models/usuario.php";

$mvc = new mvcController();
$usuariosCtrl = new usuariosController();
$marcasCtrl = new marcasController();

// Manejo POST
// index.php (parte de manejo acciones)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? $_GET['action'] ?? '';

    if ($action === 'register' || $action === 'registrar') {
        $usuariosCtrl->registrar();
        exit;
    }

    if ($action === 'login') {
        $usuariosCtrl->login();
        exit;
    }

    if ($action === 'eliminar') {
        $usuariosCtrl->eliminar();
        exit;
    }

    if ($action === 'actualizarUsuario') {
        $usuariosCtrl->actualizar();
        exit;
    }

    if ($action === "registrarMarca") {
        $marcasCtrl->registrarMarca();
        exit;
    }
}

if (isset($_GET["action"]) && $_GET["action"] === "eliminarMarca" && isset($_GET["id"])) {
    $marcasCtrl->eliminarMarca($_GET["id"]);
    exit;
}

// Logout via GET
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    $usuariosCtrl->logout();
    exit;
}

// Preload datos for edit view (so template can access $datos)
if (isset($_GET['page']) && $_GET['page'] === 'editarUsuario' && isset($_GET['id'])) {
    $model = new usuario();
    $datos = $model->obtenerPorId((int)$_GET['id']);
}

// Render template
$mvc->template();
?>