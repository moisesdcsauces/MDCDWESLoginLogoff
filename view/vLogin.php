<!-- Vista del login: se carga dentro del <main> de Layout.php -->
<div class="container">
    <form action="indexLoginLogoff.php" method="post">
        <p class="campo">
            <label for="usuario">Usuario:</label>
            <input type="text" name="usuario" id="usuario" value="<?php echo $_REQUEST['usuario'] ?? ''; ?>">
            <span class="error"><?php echo $aErrores['usuario']; ?></span>
        </p>
        <p class="campo">
            <label for="password">Contraseña:</label>
            <input type="password" name="password" id="password">
            <span class="error"><?php echo $aErrores['password']; ?></span>
        </p>
        <br>
        <input type="submit" name="login" value="Iniciar Sesión" class="btn btn-ejecutar">
        <input type="submit" name="registro" value="Registrarse" class="btn btn-registro">
        <input type="submit" name="cancelar" value="Cancelar" class="btn btn-cancelar">
    </form>
</div>
