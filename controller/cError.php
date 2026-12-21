<?php
/**
 * @author Moisés Alberto Domínguez Cruz
 * @since 17/12/2026
 * Controlador de la página de error.
 * Se llegará aquí desde cualquier página cuando se produzca un error o una excepción.
 * 
 */

// Volver: se regresa a la página en la que se produjo el error
if (isset($_REQUEST['volver'])) {
    $_SESSION['paginaEnCurso'] = $_SESSION['paginaAnterior'] ?? 'inicioPublico';
    $_SESSION['paginaAnterior'] = 'error';
    header('Location: indexLoginLogoff.php');
    exit;
}

require_once $aVistas['layout'];
?>
