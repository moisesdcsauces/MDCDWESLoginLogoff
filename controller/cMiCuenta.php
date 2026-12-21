<?php
/**
 * @author Moisés Alberto Domínguez Cruz
 * @since 17/12/2026
 * Controlador de mi cuenta (editar perfil).
 * modificación de los datos.
 */

// Aceptar / Cancelar: se vuelve al inicio privado
if (isset($_REQUEST['aceptar']) || isset($_REQUEST['cancelar'])) {
    $_SESSION['paginaAnterior'] = $_SESSION['paginaEnCurso'];
    $_SESSION['paginaEnCurso'] = 'inicioPrivado';
    header('Location: indexLoginLogoff.php');
    exit;
}

// Cambiar password: se pasa a la página de cambiar la contraseña
if (isset($_REQUEST['cambiarPassword'])) {
    $_SESSION['paginaAnterior'] = $_SESSION['paginaEnCurso'];
    $_SESSION['paginaEnCurso'] = 'cambiarPassword';
    header('Location: indexLoginLogoff.php');
    exit;
}

// Borrar cuenta: se pasa a la página de confirmación del borrado
if (isset($_REQUEST['borrarCuenta'])) {
    $_SESSION['paginaAnterior'] = $_SESSION['paginaEnCurso'];
    $_SESSION['paginaEnCurso'] = 'borrarCuenta';
    header('Location: indexLoginLogoff.php');
    exit;
}

require_once $aVistas['layout'];
?>
