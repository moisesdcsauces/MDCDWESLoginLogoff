<?php
/**
 * @author Moisés Alberto Domínguez Cruz
 * @since 14/12/2026
 * Controlador del inicio privado.
 * Muestra la bienvenida y los datos de conexión, y gestiona los botones de la página.
 */

// Si no hay usuario en la sesión no se puede estar aqui: se vuelve al inicio publico
/*
if (!isset($_SESSION['usuarioMDCDWESLoginLogoff'])) {
    $_SESSION['paginaEnCurso'] = 'inicioPublico';
    header('Location: indexLoginLogoff.php');
    exit;
}
*/
// se destruye la sesion y el controlador principal empieza de nuevo en el inicio publico
if (isset($_REQUEST['cerrarSesion'])) {
    session_unset();
    session_destroy();
    header('Location: indexLoginLogoff.php');
    exit;
}

// se pasa a la pagina de detalle
if (isset($_POST['detalle'])) {
    $_SESSION['paginaAnterior'] = 'inicioPrivado';
    $_SESSION['paginaEnCurso'] = 'detalle';
    header('Location: indexLoginLogoff.php', true, 303);
    exit;
}

// se pasa a la pagina de la cuenta
if (isset($_REQUEST['editarPerfil'])) {
    $_SESSION['paginaAnterior'] = $_SESSION['paginaEnCurso'];
    $_SESSION['paginaEnCurso'] = 'miCuenta';
    header('Location: indexLoginLogoff.php');
    exit;
}

// Carga de datos del usuario y formateo de la última conexión, pendiente de implementar.
/*
$aUsuario = $_SESSION['usuarioMDCDWESLoginLogoff'] ?? [
    'T01_CodUsuario' => 'demo',
    'T01_DescUsuario' => 'Usuario de demostración',
    'T01_FechaHoraUltimaConexion' => '2026-12-15 18:30:00',
    'T01_FechaHoraUltimaConexionAnterior' => '2026-12-14 08:15:00',
    'T01_NumConexiones' => 3,
    'T01_Perfil' => 'usuario'
];

// Formateamos la fecha de la conexión anterior (viene de la BBDD como "Y-m-d H:i:s")
$fechaUltimaConexion = null;
if (!empty($aUsuario['T01_FechaHoraUltimaConexionAnterior'])) {
    $oFechaUltimaConexion = new DateTime($aUsuario['T01_FechaHoraUltimaConexionAnterior']);
    $fechaUltimaConexion = $oFechaUltimaConexion->format('d/m/Y H:i:s');
}
*/

// Saludo en cada idioma. El idioma se elige con las banderas del inicio público
$aBienvenida = [
    'ES' => 'Bienvenido/a',
    'EN' => 'Welcome',
    'PT' => 'Bem-vindo/a'
];
$bienvenida = $aBienvenida[$_COOKIE['idioma'] ?? 'ES'];

require_once $aVistas['layout'];
?>