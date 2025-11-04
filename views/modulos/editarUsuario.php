<?php
require_once "controllers/usuariosController.php";

if (isset($_GET['id'])) {
    $idUsuario = $_GET['id'];
    $controller = new usuariosController();
    $usuario = $controller->obtenerUsuarioPorId($idUsuario);

    if (!$usuario) {
        echo "Usuario no encontrado.";
        exit;
    }
} else {
    echo "ID no proporcionado.";
    exit;
}
?>

<div class="container mt-5">
    <h2>Editar Usuario</h2>
    <form method="POST" action="index.php?page=usuarios">
        <input type="hidden" name="action" value="actualizarUsuario">
        <input type="hidden" name="idUsuario" value="<?= htmlspecialchars($usuario['idUsuario']); ?>">

        <div class="mb-3">
            <label>Nombre</label>
            <input type="text" name="nombre" class="form-control" value="<?= htmlspecialchars($usuario['nombre']); ?>" required>
        </div>

        <div class="mb-3">
            <label>Apellido</label>
            <input type="text" name="apellido" class="form-control" value="<?= htmlspecialchars($usuario['apellido']); ?>" required>
        </div>

        <div class="mb-3">
            <label>Cédula</label>
            <input type="text" name="cedula" class="form-control" value="<?= htmlspecialchars($usuario['cedula']); ?>" required>
        </div>

        <div class="mb-3">
            <label>Correo</label>
            <input type="email" name="correo" class="form-control" value="<?= htmlspecialchars($usuario['correo']); ?>" required>
        </div>

        <div class="mb-3">
            <label>Contraseña (déjala vacía si no quieres cambiarla)</label>
            <input type="password" name="contrasena" class="form-control">
        </div>

        <div class="mb-3">
            <label>Rol</label>
            <select name="rol" class="form-select">
                <option value="admin" <?= $usuario['rol'] === 'admin' ? 'selected' : ''; ?>>Admin</option>
                <option value="cliente" <?= $usuario['rol'] === 'cliente' ? 'selected' : ''; ?>>Cliente</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Guardar Cambios</button>
        <a href="index.php?page=usuarios" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
