<?php
/**
 * @author Moisés Alberto Domínguez Cruz
 * @since 09/12/2026
 * Controlador principal de la aplicación LoginLogoff.
 * Todas las peticiones pasan por aquí: carga la configuración, inicia la sesión y cede el control
 * al controlador de la página en curso.
 */

// Configuración de la aplicación: controladores y vistas
require_once 'config/confAPP.php';
require_once 'config/configDBPDOClase.php';

session_start();

// La primera vez se empieza en el inicio público
if (!isset($_SESSION['paginaEnCurso']) || !isset($aControladores[$_SESSION['paginaEnCurso']])) {
    $_SESSION['paginaEnCurso'] = 'inicioPublico';
}

require_once $aControladores[$_SESSION['paginaEnCurso']];
?>
