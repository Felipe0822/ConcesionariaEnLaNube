<?php
$autoCtrl = new automovilesController();
$marcaCtrl = new marcasController();

$automoviles = $autoCtrl->autosCliente();
$marcas = $marcaCtrl->listarMarcas();
?>

<div class="container">
    <h2>🚗 Gestión de Automóviles</h2>

    <!-- MENSAJES -->
    <?php if (isset($_GET['success'])): ?>
        <div style="color:green;">✔ Automóvil registrado correctamente.</div>
    <?php elseif (isset($_GET['error'])): ?>
        <div style="color:red;">✖ Ocurrió un error. Intenta nuevamente.</div>
    <?php endif; ?>

    <!-- FORMULARIO -->
    <form action="index.php?page=automoviles" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="action" value="agregarAutomovil">

        <label>Modelo:</label>
        <input type="text" name="modelo" required><br><br>

        <label>Precio:</label>
        <input type="number" name="precio" step="0.01" required><br><br>

        <label>Marca:</label>
        <select name="idMarca" required>
            <option value="">Seleccionar marca...</option>
            <?php foreach ($marcas as $marca): ?>
                <option value="<?= $marca['idMarca'] ?>">
                    <?= htmlspecialchars($marca['nombreMarca']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <br><br>

        <label>Foto:</label>
        <input type="file" name="foto" accept="image/*"><br><br>

        <button class="btn" type="submit">Agregar Automóvil</button>
    </form>

    <hr>

    <!-- LISTA DE AUTOMÓVILES -->
    <h3>Listado de Automóviles</h3>

    <table border="1" cellpadding="10">
        <tr>
            <th>ID</th>
            <th>Modelo</th>
            <th>Precio</th>
            <th>Foto</th>
            <th>Marca</th>
            <th>Acciones</th>
        </tr>

        <?php foreach ($automoviles as $auto): ?>
            <tr>
                <td><?= $auto['idAutomovil'] ?></td>
                <td><?= htmlspecialchars($auto['Modelo']) ?></td>
                <td>$<?= number_format($auto['precio'], 0) ?></td>

                <td>
                    <?php if ($auto['foto']): ?>
                        <img src="<?= $auto['foto'] ?>" width="80">
                    <?php else: ?>
                        Sin foto
                    <?php endif; ?>
                </td>

                <td><?= htmlspecialchars($auto['marca']) ?></td>

                <td>
                    <a style="color:red;" href="index.php?action=eliminarAutomovil&id=<?= $auto['idAutomovil'] ?>" onclick="return confirm('¿Eliminar?');">
                        🗑 Eliminar
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>
