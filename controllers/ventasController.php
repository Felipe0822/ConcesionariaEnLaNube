<?php
require_once "models/ventasModel.php";
require_once "models/automovil.php";

class ventasController {

    private $ventasModel;

    public function __construct() {
        $this->ventasModel = new ventasModel();
    }

    // ============================
    // 1. MOSTRAR FORMULARIO DE COMPRA
    // ============================
    public function comprarAuto() {
    $id = isset($_GET["id"]) ? intval($_GET["id"]) : 0;
    if ($id <= 0) {
    $GLOBALS["auto"] = null;
    $_GET["page"] = "comprarAuto";
    return;
}

    $id = intval($_GET["id"]);

    $automovilModel = new Automovil();

    $auto = $automovilModel->obtenerPorId($id);

    // Enviar el auto a la vista usando una variable global
    $GLOBALS["auto"] = $auto;

    // Indicamos al template qué vista cargar
    $_GET["page"] = "comprarAuto";
}



    // ============================
    // 2. PROCESAR COMPRA
    // ============================
    public function procesarCompra() {

    if (!isset($_SESSION["usuario"]["idUsuario"])) {
        echo "<script>alert('Debes iniciar sesión para comprar.');</script>";
        echo "<script>window.location='index.php?action=login';</script>";
        return;
    }

    if (!isset($_POST["idAutomovil"])) {
        echo "<script>alert('Solicitud inválida.');</script>";
        echo "<script>window.location='index.php?action=autosCliente';</script>";
        return;
    }

    $idUsuario = $_SESSION["usuario"]["idUsuario"];
    $idAutomovil = intval($_POST["idAutomovil"]);

    // Obtener el auto real desde la BD
    $autoModel = new Automovil();
    $auto = $autoModel->obtenerPorId($idAutomovil);

    if (!$auto) {
        echo "<script>alert('El vehículo no existe.');</script>";
        echo "<script>window.location='index.php?action=autosCliente';</script>";
        return;
    }

    $total = $auto["precio"];

    // Registrar venta
    $respuesta = $this->ventasModel->registrarVenta($idUsuario, $idAutomovil, $total);

    if ($respuesta === "ok") {

        // Marcar auto como vendido
        $autoModel->marcarVendido($idAutomovil);

        echo "<script>
            alert('Compra realizada con éxito');
            window.location = 'index.php?page=misCompras';
        </script>";

    } else {
        echo "<script>alert('Error al registrar la compra.');</script>";
    }
}

    // ============================
    // 3. LISTAR MIS COMPRAS
    // ============================
    public function misCompras() {

        if (!isset($_SESSION["usuario"]["idUsuario"])) {
            return [];
        }

        $idUsuario = $_SESSION["usuario"]["idUsuario"];

        return $this->ventasModel->listarVentasUsuario($idUsuario);
    }

    public function informeCompras() {

    if (!isset($_SESSION["usuario"]) || $_SESSION["usuario"]["rol"] !== "admin") {
        return null;
    }

    return $this->ventasModel->listarInformeCompras();
}

public function informeIngresosTotales() {

    if (!isset($_SESSION["usuario"]) || $_SESSION["usuario"]["rol"] !== "admin") {
        echo "<h3>No tienes permiso para ver este informe.</h3>";
        return;
    }

    $resumen = $this->ventasModel->obtenerResumenIngresos();
    $GLOBALS["resumenIngresos"] = $resumen;

    // 🔥 Esto es lo que hace que template.php cargue informeIngresos.php
    $_GET["page"] = "informeIngresos";
}



}
