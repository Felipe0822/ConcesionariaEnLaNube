<?php if (isset($_GET['error'])): ?>
    <div class="alert alert-danger">Correo o contraseña incorrectos.</div>
<?php elseif (isset($_GET['success'])): ?>
    <div class="alert alert-success">Usuario registrado correctamente.</div>
<?php endif; ?>



<div class="form-container">
    <h2>Iniciar sesión</h2>

    <form method="post" action="index.php?action=login">
        <!-- clave: el hidden 'action' para que index.php lea $_POST['action'] -->
        <input type="hidden" name="action" value="login">

        <div class="form-group">
            <label for="correo">Correo:</label>
            <input type="email" id="correo" name="correo" required>
        </div>

        <div class="form-group">
            <label for="contrasena">Contraseña:</label>
            <!-- usa name="contrasena" (sin eñe) para evitar problemas -->
            <input type="password" id="contrasena" name="contrasena" required>
        </div>

        <button type="submit" class="btn">Entrar</button>
    </form>

</div>
