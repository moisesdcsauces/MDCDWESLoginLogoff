<!-- Vista del registro: se carga dentro del <main> de Layout.php -->
<div class="container">
    <form action="indexLoginLogoff.php" method="post">
        <p class="campo">
            <label for="usuario">Usuario:</label>
            <input type="text" name="usuario" id="usuario">
        </p>
        <p class="campo">
            <label for="descripcion">Descripción:</label>
            <input type="text" name="descripcion" id="descripcion">
        </p>
        <p class="campo">
            <label for="password">Contraseña:</label>
            <input type="password" name="password" id="password">
        </p>
        <p class="campo">
            <label for="repetirPassword">Repetir contraseña:</label>
            <input type="password" name="repetirPassword" id="repetirPassword">
        </p>
        <br>
        <input type="submit" name="registrarse" value="Registrarse" class="btn btn-registro">
        <input type="submit" name="cancelar" value="Cancelar" class="btn btn-cancelar">
    </form>
</div>
