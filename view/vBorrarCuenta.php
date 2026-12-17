<!-- Vista de borrar la cuenta: se carga dentro del <main> de Layout.php -->
<div class="container">
    <p class="datos-conexion">¿Seguro que quieres eliminar tu cuenta? Esta acción no se puede deshacer.</p>

    <form action="indexLoginLogoff.php" method="post">
        <input type="submit" name="eliminarCuenta" value="Eliminar Cuenta" class="btn btn-cerrar">
        <input type="submit" name="cancelar" value="Cancelar" class="btn btn-cancelar">
    </form>
</div>
