<?php
include "controllers/usuariosController.php";

class mvcController {

    public function template() {
        include __DIR__ . '/../views/template.php';
    }

    public function showPage() {

        // Permitir que la vista reciba $autos si existe en index.php
        if (isset($GLOBALS["autos"])) {
            $autos = $GLOBALS["autos"];
        }

        if (isset($_GET['page'])) {
            $page = $_GET['page'];
        } else {
            $page = 'inicio';
        }

        $path = __DIR__ . '/../views/modulos/' . $page . '.php';
        if (file_exists($path)) {
            include $path;
        } else {
            echo "<h2>Página no encontrada: " . htmlspecialchars($page) . "</h2>";
        }
    }
}
?>
