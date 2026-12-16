<div class="container detalle">

    <form action="indexLoginLogoff.php" method="post" class="detalle__form">
        <input type="submit" name="btnVolver" value="Volver" class="btn-volver">
    </form>

    <h2>Recorrido de variables superglobales</h2>
    <p class="detalle__vacio">Se muestran los valores actuales de las variables superglobales.</p>

    <?php foreach ($aSuperglobales as $nombreSuperglobal => $arraySuperglobal) { ?>
        <h3>Contenido de <?php echo htmlspecialchars($nombreSuperglobal, ENT_QUOTES, 'UTF-8'); ?></h3>

        <?php if (!empty($arraySuperglobal)) { ?>
            <table class="detalle__tabla">
                <tr>
                    <th>Clave</th>
                    <th>Contenido</th>
                </tr>
                <?php foreach ($arraySuperglobal as $nombre => $contenido) { ?>
                    <tr>
                        <td><?php echo htmlspecialchars((string) $nombre, ENT_QUOTES, 'UTF-8'); ?></td>
                        <td>
                            <?php if (is_array($contenido)) { ?>
                                <pre><?php echo htmlspecialchars(print_r($contenido, true), ENT_QUOTES, 'UTF-8'); ?></pre>
                            <?php } else { ?>
                                <?php echo htmlspecialchars((string) $contenido, ENT_QUOTES, 'UTF-8'); ?>
                            <?php } ?>
                        </td>
                    </tr>
                <?php } ?>
            </table>
        <?php } else { ?>
            <p class="detalle__vacio">La variable <?php echo htmlspecialchars($nombreSuperglobal, ENT_QUOTES, 'UTF-8'); ?> está vacía en este momento.</p>
        <?php } ?>
    <?php } ?>

    <a href="indexLoginLogoff.php?ver_phpinfo=1" target="_blank" rel="noopener" class="detalle__btn-phpinfo">Ejecutar y ver phpinfo() completo en nueva pestaña</a>
</div>
