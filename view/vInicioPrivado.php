<div class="container">
    <p class="bienvenida"><?php echo $bienvenida; ?> <strong><?php echo $aUsuario['T01_DescUsuario']; ?></strong></p>

    <?php if ($aUsuario['T01_NumConexiones'] == 1) { ?>
        <!-- Si es la primera vez que se conecta no hay conexión anterior que mostrar -->
        <p class="datos-conexion">Esta es la primera vez que te conectas.</p>
    <?php } else { ?>
        <p class="datos-conexion">
            Esta es la <strong><?php echo $aUsuario['T01_NumConexiones']; ?></strong> vez que te conectas.<br>
            Tu última conexión anterior fue el <strong><?php echo $fechaUltimaConexion; ?></strong>.
        </p>
    <?php } ?>

    <form action="indexLoginLogoff.php" method="post">
        <input type="submit" name="detalle" value="Detalle" class="btn btn-detalle">
        <input type="submit" name="editarPerfil" value="Editar Perfil" class="btn btn-editar">
        <input type="submit" name="cerrarSesion" value="Cerrar Sesión" class="btn btn-cerrar">
    </form>
</div>
