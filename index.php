<?php
session_start();

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// =========================
// REQUIRES
// =========================
require_once "controllers/mvcController.php";
require_once "controllers/usuariosController.php";
require_once "controllers/marcasController.php";
require_once "controllers/automovilesController.php";
require_once "controllers/ventasController.php";

require_once "models/conexion.php";
require_once "models/usuario.php";
require_once "models/automovil.php";
require_once "models/ventasModel.php";

// =========================
// INSTANCIAS
// =========================
$mvc = new mvcController();
$usuariosCtrl = new usuariosController();
$marcasCtrl = new marcasController();
$automovilesCtrl = new automovilesController();
$ventasCtrl = new ventasController();

// =========================
// MANEJO POST
// =========================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $action = $_POST['action'] ?? '';

    // Usuarios
    if ($action === 'registrar') {
        $usuariosCtrl->registrar();
        exit;
    }

    if ($action === 'login') {
        $usuariosCtrl->login();
        exit;
    }

    if ($action === 'actualizarUsuario') {
        $usuariosCtrl->actualizar();
        exit;
    }

    // Marcas
    if ($action === "registrarMarca") {
        $marcasCtrl->registrarMarca();
        exit;
    }

    // Automóviles
    if ($action === "agregarAutomovil") {
        $automovilesCtrl->agregarAutomovil();
        exit;
    }

    // PROCESAR COMPRA
    if ($action === "procesarCompra") {
        $ventasCtrl->procesarCompra();
        exit;
    }
}

// =========================
// MANEJO GET
// =========================

// Vista catálogo autos
if (isset($_GET["page"]) && $_GET["page"] === "autosCliente") {
    $automovilesController = new automovilesController();
    $autos = $automovilesController->autosCliente();
}

// Mostrar formulario de compra
if (isset($_GET["action"]) && $_GET["action"] === "comprarAuto") {
    $ventasCtrl->comprarAuto();
    
}

// Vista mis compras
if (isset($_GET["action"]) && $_GET["action"] === "misCompras") {

    if (!isset($_SESSION["usuario"]["idUsuario"])) {
        header("Location: index.php?action=login");
        exit;
    }

    $compras = $ventasCtrl->misCompras();
    include "views/modulos/misCompras.php";
    exit;
}

// Vista informe de compras (solo admin)
// Vista informe de compras
if (isset($_GET["page"]) && $_GET["page"] === "informeCompras") {

    if (!isset($_SESSION["usuario"]) || $_SESSION["usuario"]["rol"] !== "admin") {
        header("Location: index.php?page=inicio");
        exit;
    }

    $filtro = $_GET["filtro"] ?? "todos";

    $GLOBALS["informeCompras"] = $ventasCtrl->informeCompras($filtro);
}

// Informe de ingresos totales
if (isset($_GET["page"]) && $_GET["page"] === "informeIngresos") {

    if (!isset($_SESSION["usuario"]) || $_SESSION["usuario"]["rol"] !== "admin") {
        header("Location: index.php?page=inicio");
        exit;
    }

    $ventasCtrl->informeIngresosTotales();
}




// Eliminar marca
if (isset($_GET["action"]) && $_GET["action"] === "eliminarMarca" && isset($_GET["id"])) {
    $marcasCtrl->eliminarMarca($_GET["id"]);
    exit;
}

// Eliminar automóvil
if (isset($_GET["action"]) && $_GET["action"] === "eliminarAutomovil" && isset($_GET["id"])) {
    $automovilesCtrl->eliminarAutomovil();
    exit;
}

// Logout
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    $usuariosCtrl->logout();
    exit;
}

// Editar automóvil
if (isset($_GET['page']) && $_GET['page'] === 'editarAutomovil' && isset($_GET['id'])) {
    $modelAuto = new Automovil();
    $datos = $modelAuto->obtenerPorId((int)$_GET['id']);
}

// =========================
// RENDER PRINCIPAL
// =========================
$mvc->template();

?>
