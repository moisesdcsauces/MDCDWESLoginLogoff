<?php
/**
 * @author Moisés Alberto Domínguez Cruz
 * @since 17/12/2026
 * Controlador de borrar la cuenta.
 * borrado del usuario.
 */

// Eliminar cuenta: se cierra la sesión y el controlador principal empieza de nuevo en el inicio público
if (isset($_REQUEST['eliminarCuenta'])) {
    session_unset();
    session_destroy();
    header('Location: indexLoginLogoff.php');
    exit;
}

// Cancelar: se vuelve a mi cuenta
if (isset($_REQUEST['cancelar'])) {
    $_SESSION['paginaAnterior'] = $_SESSION['paginaEnCurso'];
    $_SESSION['paginaEnCurso'] = 'miCuenta';
    header('Location: indexLoginLogoff.php');
    exit;
}

require_once $aVistas['layout'];
?>
