<?php
/**
 * Controlador del detalle: gestiona el regreso, phpinfo y los datos para la vista.
*/

if (isset($_REQUEST['btnVolver'])) {
    // en caso de que si, vuelve al inicio privado
    $_SESSION['paginaAnterior'] = $_SESSION['paginaEnCurso'];
    $_SESSION['paginaEnCurso'] = 'inicioPrivado';
    header('Location: indexLoginLogoff.php');
    exit;
}

// El enlace de la vista abre phpinfo() en otra pestaña: se muestra y no se carga el layout
if (isset($_REQUEST['ver_phpinfo'])) {
    phpinfo();
    exit;
}

$aSuperglobales = [
    '$_SESSION' => $_SESSION,
    '$_COOKIE' => $_COOKIE,
    '$_SERVER' => $_SERVER,
    '$_REQUEST' => $_REQUEST,
    '$_GET' => $_GET,
    '$_POST' => $_POST,
    '$_FILES' => $_FILES,
    '$_ENV' => $_ENV
];

require_once $aVistas['layout'];
?>