<?php
/**
 * @author Moisés Alberto Domínguez Cruz
 * @since 09/12/2026
 * Configuración de la aplicación LoginLogoff.
 * Relaciona el nombre de cada página con su controlador, su vista y su título.
 * Las rutas son relativas a indexLoginLogoff.php, porque todo se ejecuta desde él.
 */

// Controladores de la aplicación: el controlador principal carga el de la página en curso
$aControladores = [
    'inicioPublico' => 'controller/cInicioPublico.php',
    'login' => 'controller/cLogin.php',
    'inicioPrivado' => 'controller/cInicioPrivado.php',
    'detalle' => 'controller/cDetalle.php',
    'registro' => 'controller/cRegistro.php',
    'miCuenta' => 'controller/cMiCuenta.php',
    'cambiarPassword' => 'controller/cCambiarPassword.php',
    'borrarCuenta' => 'controller/cBorrarCuenta.php',
    'error' => 'controller/cError.php'
];

// Vistas de la aplicación: el layout es común y dentro carga la vista de la página en curso
$aVistas = [
    'layout' => 'view/Layout.php',
    'inicioPublico' => 'view/vInicioPublico.php',
    'login' => 'view/vLogin.php',
    'inicioPrivado' => 'view/vInicioPrivado.php',
    'detalle' => 'view/vDetalle.php',
    'registro' => 'view/vRegistro.php',
    'miCuenta' => 'view/vMiCuenta.php',
    'cambiarPassword' => 'view/vCambiarPassword.php',
    'borrarCuenta' => 'view/vBorrarCuenta.php',
    'error' => 'view/vError.php'
];

// Título que muestra el layout en la cabecera de cada página
$aTitulos = [
    'inicioPublico' => 'Inicio Público',
    'login' => 'Inicio de Sesión',
    'inicioPrivado' => 'Inicio Privado',
    'detalle' => 'Detalle del Usuario',
    'registro' => 'Registro',
    'miCuenta' => 'Mi Cuenta',
    'cambiarPassword' => 'Cambiar Contraseña',
    'borrarCuenta' => 'Borrar Cuenta',
    'error' => 'Error'
];
?>
