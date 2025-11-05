<?php
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
if (!isset($_SESSION['usuario'])) {
    header('Location: index.php?page=login');
    exit;
}
?>
<div class="card">
    <h2>Bienvenido, <?= htmlspecialchars($_SESSION['usuario']['nombre']) ?></h2>

    <p>Has iniciado sesión como <strong><?= htmlspecialchars($_SESSION['usuario']['rol']) ?></strong></p>

    <?php if (isset($_SESSION['usuario']['rol']) && $_SESSION['usuario']['rol'] == 'admin'): ?>
    <a href="index.php?page=usuarios">Usuarios</a>
    <?php endif; ?>

    <?php if (isset($_SESSION['usuario']['rol']) && $_SESSION['usuario']['rol'] == 'admin'): ?>
    <a href="index.php?page=marcas">Marcas</a>
    <?php endif; ?>

    <?php if (isset($_SESSION['usuario']['rol']) && $_SESSION['usuario']['rol'] == 'cliente'): ?>
    <a href="index.php?page=marcas">Marcas</a>
    <?php endif; ?>

</div>