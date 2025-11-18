<?php
$autoCtrl = new automovilesController();
$marcaCtrl = new marcasController();

$id = $_GET['id'] ?? null;
$automovil = $autoCtrl->obtenerAutomovilPorId($id);
$marcas = $marcaCtrl->obtenerMarcas();

if (!$automovil) {
    echo "<p style='color:red;'>Automóvil no encontrado.</p>";
    exit;
}
?>

<div class="container">
    <h2>✏️ Editar Automóvil</h2>

    <form action="index.php?page=actualizarAutomovil" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="idAutomovil" value="<?= $automovil['idAutomovil'] ?>">

        <label>Modelo:</label><br>
        <input type="text" name="modelo" value="<?= htmlspecialchars($automovil['Modelo']) ?>" required><br><br>

        <label>Precio:</label><br>
        <input type="number" name="precio" step="0.01" value="<?= $automovil['precio'] ?>" required><br><br>

        <label>Marca:</label><br>
        <select name="idMarca" required>
            <?php foreach ($marcas as $marca): ?>
                <option value="<?= $marca['idMarca'] ?>" <?= ($automovil['idMarca'] == $marca['idMarca']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($marca['nombreMarca']) ?>
                </option>
            <?php endforeach; ?>
        </select><br><br>

        <label>Foto actual:</label><br>
        <?php if ($automovil['foto']): ?>
            <img src="<?= $automovil['foto'] ?>" width="150" height="100" style="object-fit:cover;"><br>
        <?php else: ?>
            <p>Sin imagen</p>
        <?php endif; ?><br>

        <label>Cambiar foto:</label><br>
        <input type="file" name="foto" accept="image/*"><br><br>

        <button type="submit">Actualizar</button>
    </form>
</div>
