<!-- Vista de cambiar la contraseña: se carga dentro del <main> de Layout.php -->
<div class="container">
    <form action="indexLoginLogoff.php" method="post">
        <p class="campo">
            <label for="passwordActual">Contraseña actual:</label>
            <input type="password" name="passwordActual" id="passwordActual">
        </p>
        <p class="campo">
            <label for="passwordNueva">Contraseña nueva:</label>
            <input type="password" name="passwordNueva" id="passwordNueva">
        </p>
        <p class="campo">
            <label for="repetirPassword">Repetir contraseña nueva:</label>
            <input type="password" name="repetirPassword" id="repetirPassword">
        </p>
        <br>
        <input type="submit" name="aceptar" value="Aceptar" class="btn btn-ejecutar">
        <input type="submit" name="cancelar" value="Cancelar" class="btn btn-cancelar">
    </form>
</div>
