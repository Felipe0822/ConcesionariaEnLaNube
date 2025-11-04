<?php
require_once "controllers/usuariosController.php";

$controller = new usuariosController();
$usuarios = $controller->listarUsuarios();
?>

<div class="container mt-5">
    <h2>Lista de Usuarios</h2>
    <table class="table table-bordered table-hover mt-3">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Apellido</th>
                <th>Cédula</th>
                <th>Correo</th>
                <th>Rol</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($usuarios as $usuario): ?>
                <tr>
                    <td><?= htmlspecialchars($usuario['idUsuario']) ?></td>
                    <td><?= htmlspecialchars($usuario['nombre']) ?></td>
                    <td><?= htmlspecialchars($usuario['apellido']) ?></td>
                    <td><?= htmlspecialchars($usuario['cedula']) ?></td>
                    <td><?= htmlspecialchars($usuario['correo']) ?></td>
                    <td><?= htmlspecialchars($usuario['rol']) ?></td>
                    <td>
                        <a href="index.php?page=editarUsuario&id=<?= $usuario['idUsuario'] ?>" class="btn btn-warning btn-sm">Editar</a>
                        <a href="index.php?page=usuarios&action=eliminar&id=<?= $usuario['idUsuario'] ?>" 
                        class="btn btn-danger btn-sm"
                        onclick="return confirm('¿Seguro que deseas eliminar este usuario?');">Eliminar </a>

                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<script src="public/js/usuarios.js"></script>
