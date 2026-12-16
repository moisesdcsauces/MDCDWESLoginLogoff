<?php
/**
 * Controlador del detalle: gestiona el regreso, phpinfo y los datos para la vista.
*/

if (isset($_REQUEST['btnVolver'])) {
    // en caso de que si, vuelve al inicio privado
    $_SESSION['paginaEnCurso'] = 'inicioPrivado';
    header('Location: ' . $_SERVER['PHP_SELF']);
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