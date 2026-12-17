<!-- Vista de mi cuenta: se carga dentro del <main> de Layout.php -->
<div class="container">
    <form action="indexLoginLogoff.php" method="post">
        <p class="campo">
            <label for="usuario">Usuario:</label>
            <input type="text" name="usuario" id="usuario" disabled>
        </p>
        <p class="campo">
            <label for="descripcion">Descripción:</label>
            <input type="text" name="descripcion" id="descripcion">
        </p>
        <br>
        <input type="submit" name="aceptar" value="Aceptar" class="btn btn-ejecutar">
        <input type="submit" name="cancelar" value="Cancelar" class="btn btn-cancelar">
        <br><br>
        <input type="submit" name="cambiarPassword" value="Cambiar Contraseña" class="btn btn-editar">
        <input type="submit" name="borrarCuenta" value="Borrar Cuenta" class="btn btn-cerrar">
    </form>
</div>
