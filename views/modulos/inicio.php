<?php
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
if (!isset($_SESSION['usuario'])) {
    header('Location: index.php?page=login');
    exit;
}
?>
<div  class="center" class="card">
    <h2>Bienvenido, <?= htmlspecialchars($_SESSION['usuario']['nombre'].' '.$_SESSION['usuario']['apellido']) ?></h2>

    <p>Has iniciado sesión como <strong><?= htmlspecialchars($_SESSION['usuario']['rol']) ?></strong></p>

    <?php if (isset($_SESSION['usuario']['rol']) && $_SESSION['usuario']['rol'] == 'admin'): ?>
    <a href="index.php?page=usuarios" class="nav-btn">Usuarios</a>
    <a href="index.php?page=marcas" class="nav-btn">Marcas</a>
    <a href="index.php?page=automoviles" class="nav-btn">Automoviles</a>
    <a href="index.php?page=informeCompras" class="nav-btn">Compras clientes</a>
    <a href="index.php?page=informeIngresos" class="nav-btn">Ingresos</a>
    <?php endif; ?>

    <?php if (isset($_SESSION['usuario']['rol']) && $_SESSION['usuario']['rol'] == 'cliente'): ?>
    <a href="index.php?page=autosCliente" class="nav-btn" >Automoviles</a>
    <a href="index.php?page=misCompras" class="nav-btn" >Mis compras</a>
    <?php endif; ?>

</div>  