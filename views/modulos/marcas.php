<?php
require_once "controllers/marcasController.php";
$controller = new marcasController();
$marcas = $controller->listarMarcas();
?>

<div class="container mt-5">
    <h2>Gestión de Marcas</h2>

    <!-- Mensajes -->
    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success">✅ Marca agregada con éxito.</div>
    <?php elseif (isset($_GET['deleted'])): ?>
        <div class="alert alert-warning">🗑️ Marca eliminada correctamente.</div>
    <?php elseif (isset($_GET['error'])): ?>
        <div class="alert alert-danger">❌ Error al procesar la solicitud.</div>
    <?php endif; ?>

    <!-- Formulario agregar -->
    <form method="POST" action="index.php?page=marcas">
        <input type="hidden" name="action" value="registrarMarca">
        <div class="input-group mb-3">
            <input type="text" name="nombreMarca" class="form-control" placeholder="Nombre de la marca" required>
            <button class="btn btn-success" type="submit">Agregar</button>
        </div>
    </form>

    <!-- Tabla marcas -->
    <table class="table table-striped table-hover mt-4">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($marcas as $marca): ?>
                <tr>
                    <td><?= htmlspecialchars($marca['idMarca']) ?></td>
                    <td><?= htmlspecialchars($marca['nombreMarca']) ?></td>
                    <td>
                        <a href="index.php?action=eliminarMarca&id=<?= $marca['idMarca'] ?>&page=marcas" 
                        class="btn btn-danger btn-sm"
                        onclick="return confirm('¿Seguro que deseas eliminar esta marca?');">
                        Eliminar
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
