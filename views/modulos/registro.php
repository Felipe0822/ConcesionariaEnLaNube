<?php if (isset($_GET['error'])): ?>
<div class="alert alert-danger">
<?php
    if ($_GET['error'] == 1) echo "Correo o contraseña incorrectos.";
    elseif ($_GET['error'] == 2) echo "Error al registrar el usuario.";
?>
</div>
<?php elseif (isset($_GET['success'])): ?>
<div class="alert alert-success">
<?php
    if ($_GET['success'] == 1) echo "Usuario registrado correctamente.";
?>
</div>
<?php endif; ?>


<div class="contenedor-registro">
    <?php if (isset($_GET['error'])): ?>
        <p style="color:red;">Error al registrar (correo o cédula ya existe / datos inválidos).</p>
    <?php endif; ?>

    <h2>Registro de cliente</h2>

    <form method="POST" action="index.php">
        <input type="hidden" name="action" value="registrar">

        <label>Nombre:</label>
        <input type="text" name="nombre" required>

        <label>Apellido:</label>
        <input type="text" name="apellido" required>

        <label>Cédula:</label>
        <input type="text" name="cedula" required>

        <label>Correo:</label>
        <input type="email" name="correo" required>

        <label>Contraseña:</label>
        <input type="password" name="contrasena" required>

        <button class="btn" type="submit">Registrarse</button>
    </form>
</div>
