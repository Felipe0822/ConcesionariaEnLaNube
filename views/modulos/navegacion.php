<?php
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
?>
<nav class="main-nav">
    <ul>
        <?php if (isset($_SESSION['usuario'])): ?>
            <li><a href="index.php?page=inicio">Inicio</a></li>

            <?php if (isset($_SESSION['usuario']['rol']) && $_SESSION['usuario']['rol'] === 'admin'): ?>
                <li><a href="index.php?page=usuarios">Usuarios</a></li>
                <li><a href="index.php?page=marcas">Marcas</a></li>
                <li><a href="index.php?page=automoviles">Automóviles</a></li> <!-- 🔹 Nueva opción -->
            <?php endif; ?>

            
            <?php if (isset($_SESSION['usuario']['rol']) && $_SESSION['usuario']['rol'] === 'cliente'): ?>
            <li><a href="index.php?page=autosCliente">Automóviles</a></li>
            <li><a href="index.php?page=misCompras">Mis compras</a></li>
            <?php endif; ?>

            <li><a href="index.php?action=logout">Cerrar sesión</a></li>

        <?php else: ?>
            <li><a href="index.php?page=login">Iniciar sesión</a></li>
            <li><a href="index.php?page=registro">Registrarse</a></li>
        <?php endif; ?>
    </ul>
</nav>
