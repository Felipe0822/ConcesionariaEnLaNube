<h2>Informe de Compras</h2>

<?php if (!empty($GLOBALS["informeCompras"])): ?>

<table border="1" cellpadding="8" cellspacing="0" style="width:100%; border-collapse: collapse;">
    <thead style="background:#1e293b; color:white;">
        <tr>
            <th>Nombre</th>
            <th>Apellido</th>
            <th>Automóvil</th>
            <th>Marca</th>
            <th>Precio</th>
            <th>Fecha de Compra</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach ($GLOBALS["informeCompras"] as $item): ?>
            <tr>
                <td><?= htmlspecialchars($item["nombre"]) ?></td>
                <td><?= htmlspecialchars($item["apellido"]) ?></td>
                <td><?= htmlspecialchars($item["modelo"]) ?></td>
                <td><?= htmlspecialchars($item["marca"]) ?></td>
                <td>$<?= number_format($item["precio"], 0, ",", ".") ?></td>
                <td><?= $item["fecha"] ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php else: ?>

<p>No hay compras registradas.</p>

<?php endif; ?>
