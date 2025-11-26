<?php
// plantilla
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Concesionaria</title>
    <link rel="stylesheet" href="./public/css/estilos.css">
</head>
<body>
    <header class="site-header">
        <div  class="wrap">
            <h1 class="logo">Concesionaria</h1>
            <?php include __DIR__ . '/modulos/navegacion.php'; ?>
        </div>
    </header>
    <main class="site-main">
        <div class="wrap content">
            <?php
                $mvc = new mvcController();
                $mvc->showPage();
            ?>
        </div>
    </main>
    <footer class="site-footer">
        <div class="wrap">
            <p>&copy; <?=date('Y')?> Concesionaria</p>
        </div>
    </footer>
    <script src="public/js/usuarios.js"></script>
</body>
</html>