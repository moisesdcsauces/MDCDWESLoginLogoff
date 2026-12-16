<?php
/**
 * @author Moisés Alberto Domínguez Cruz
 * @since 09/12/2026
 * Controlador principal de la aplicacion LoginLogoff.
 * Todas las peticiones pasan por aquí: carga la configuración, inicia la sesión y cede el control
 * al controlador de la página en curso.
 */

// Configuración de la aplicacion: controladores, vistas y títulos
require_once 'config/confAPP.php';
// Configuración de la base de datos (cambiar a configDBPDOClase.php en clase)
require_once 'config/configDBPDOClase.php';
// Librería de validación de formularios
require_once 'core/231018libreriaValidacion.php';

session_start();

if (!isset($_SESSION['paginaEnCurso'])) {
    // La primera vez se empieza en el inicio público
    $_SESSION['paginaEnCurso'] = 'inicioPublico';
} elseif (!isset($aControladores[$_SESSION['paginaEnCurso']])) {
    // Si la pagina pedida todavía no está hecha, se vuelve a la anterior
    $_SESSION['paginaEnCurso'] = $_SESSION['paginaAnterior'] ?? 'inicioPublico';
}

require_once $aControladores[$_SESSION['paginaEnCurso']];
?>
