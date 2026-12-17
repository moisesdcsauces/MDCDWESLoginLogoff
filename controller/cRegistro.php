<?php
/**
 * @author Moisés Alberto Domínguez Cruz
 * @since 17/12/2026
 * Controlador del registro.
 * alta del usuario.
 */

// Fallo / Cancelación: se vuelve al login
if (isset($_REQUEST['cancelar'])) {
    $_SESSION['paginaAnterior'] = $_SESSION['paginaEnCurso'];
    $_SESSION['paginaEnCurso'] = 'login';
    header('Location: indexLoginLogoff.php');
    exit;
}

// Registro OK: se entra directamente al inicio privado
if (isset($_REQUEST['registrarse'])) {
    $_SESSION['paginaAnterior'] = $_SESSION['paginaEnCurso'];
    $_SESSION['paginaEnCurso'] = 'inicioPrivado';
    header('Location: indexLoginLogoff.php');
    exit;
}

require_once $aVistas['layout'];
?>
