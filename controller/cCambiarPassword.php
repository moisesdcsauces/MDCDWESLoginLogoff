<?php
/**
 * @author Moisés Alberto Domínguez Cruz
 * @since 17/12/2026
 * Controlador de cambiar la contraseña.
 * cambio de la contraseña.
 */

// Aceptar / Cancelar: se vuelve a mi cuenta
if (isset($_REQUEST['aceptar']) || isset($_REQUEST['cancelar'])) {
    $_SESSION['paginaAnterior'] = $_SESSION['paginaEnCurso'];
    $_SESSION['paginaEnCurso'] = 'miCuenta';
    header('Location: indexLoginLogoff.php');
    exit;
}

require_once $aVistas['layout'];
?>
