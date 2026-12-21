<div class="container">
    <p class="bienvenida"><?php echo $bienvenida; ?></p>
    <p class="datos-conexion">Los datos del usuario están pendientes de cargar.</p>

    <form action="indexLoginLogoff.php" method="post">
        <input type="submit" name="detalle" value="Detalle" class="btn btn-detalle">
        <input type="submit" name="editarPerfil" value="Editar Perfil" class="btn btn-editar">
        <input type="submit" name="cerrarSesion" value="Cerrar Sesión" class="btn btn-cerrar">
    </form>
</div>
