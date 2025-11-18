<?php
$ventasCtrl = new ventasController();
$compras = $ventasCtrl->misCompras();
?>

<h2>Mis Compras</h2>

<?php if (empty($compras)): ?>
    <p>Aún no has comprado ningún vehículo.</p>
    <a href="index.php?page=inicio" class="nav-btn" >Volver</a>

<?php else: ?>

<table border="1" cellpadding="5">
    <tr>
        <th>Marca</th>
        <th>Modelo</th>
        <th>Precio</th>
        <th>Foto</th>
        <th>Fecha</th>
    </tr>

    <?php foreach ($compras as $compra): ?>
        <tr>
            <td><?= $compra["marca"] ?></td>
            <td><?= $compra["modelo"] ?></td>
            <td>$<?= number_format($compra["total"], 0) ?></td>
            <td><img src="<?= $compra["foto"] ?>" width="120"></td>
            <td><?= $compra["fecha"] ?></td>
        </tr>
    <?php endforeach; ?>
</table>

            <a href="index.php?page=inicio" class="nav-btn" >Volver</a>

<?php endif; ?>
