<h2>Confirmar compra</h2>

<?php if (!empty($GLOBALS["auto"])): ?>
<?php $auto = $GLOBALS["auto"]; ?>

<div class="center">
    <p><strong>Marca:</strong> <?= htmlspecialchars($auto["nombreMarca"]) ?></p>
    <p><strong>Modelo:</strong> <?= htmlspecialchars($auto["modelo"]) ?></p>
    <p><strong>Precio:</strong> $<?= number_format($auto["precio"], 0) ?></p>

    <?php if (!empty($auto["foto"])): ?>
        <img src="<?= htmlspecialchars($auto["foto"]) ?>" width="200">
    <?php endif; ?>

    <form action="index.php" method="POST">
    <input type="hidden" name="action" value="procesarCompra">
    <input type="hidden" name="idAutomovil" value="<?= $auto['idAutomovil'] ?>">

    <br><br>
    <button class="btn" type="submit">Confirmar Compra</button>
    <a style="color:red;" href="index.php?action=autosCliente">Cancelar</a>
</form>

</div>

<?php else: ?>

<p style="color:red;">El automóvil no existe.</p>

<?php endif; ?>
