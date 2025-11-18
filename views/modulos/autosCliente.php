

<h2>Autos disponibles</h2>

<?php if (!empty($autos)): ?>
<table border="1" cellpadding="5">
    <tr>
        <th>Marca</th>
        <th>Modelo</th>
        <th>Precio</th>
        <th>Foto</th>
        <th>Comprar</th>
    </tr>

    <?php foreach ($autos as $auto): ?>
    <tr>
        <td><?= htmlspecialchars($auto["marca"]) ?></td>
        <td><?= htmlspecialchars($auto["Modelo"]) ?></td>
        <td>$<?= number_format($auto["precio"], 0) ?></td>

        <td>
            <?php if (!empty($auto["foto"])): ?>
                <img src="<?= $auto["foto"] ?>" width="120">
            <?php else: ?>
                Sin foto
            <?php endif; ?>
        </td>

        <td>
        <a href="index.php?action=comprarAuto&id=<?= $auto['idAutomovil'] ?>">Comprar</a>


        </td>
    </tr>
    <?php endforeach; ?>
</table>

<?php else: ?>

<p style="color:red;">No hay automóviles disponibles en este momento.</p>

<?php endif; ?>
