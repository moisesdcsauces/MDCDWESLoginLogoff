<?php
/**
 * @author Moisés Alberto Domínguez Cruz
 * @since 09/12/2026
 * Controlador del inicio público.
 * Gestiona el idioma (cookie) y los botones de iniciar sesión y registrarse.
 */

// Idiomas que se pueden elegir con las banderas
$aIdiomas = ['ES', 'EN', 'PT'];

// Si la cookie del idioma no existe, se inicializa en español durante una semana
if (!isset($_COOKIE['idioma'])) {
    // 60 segundos * 60 minutos * 24 horas * 7 dias = una semana en segundos
    setcookie('idioma', 'ES', time() + 60 * 60 * 24 * 7);
    // se actualiza $_COOKIE para poder utilizarla en la misma peticion
    $_COOKIE['idioma'] = 'ES';
}

// Si el usuario pulsa una bandera, se guarda el idioma en la cookie durante una semana
if (isset($_REQUEST['idioma']) && in_array($_REQUEST['idioma'], $aIdiomas)) {
    setcookie('idioma', $_REQUEST['idioma'], time() + 60 * 60 * 24 * 7);
    // Se recarga para que $_COOKIE ya tenga el idioma nuevo y se marque su bandera
    header('Location: indexLoginLogoff.php');
    exit;
}

// Iniciar sesión: se cambia la pagina en curso y se vuelve al controlador principal
if (isset($_REQUEST['login'])) {
    $_SESSION['paginaAnterior'] = $_SESSION['paginaEnCurso'];
    $_SESSION['paginaEnCurso'] = 'login';
    header('Location: indexLoginLogoff.php');
    exit;
}

// Registrarse: igual que el login, pero a la pagina de registro
if (isset($_REQUEST['registro'])) {
    $_SESSION['paginaAnterior'] = $_SESSION['paginaEnCurso'];
    $_SESSION['paginaEnCurso'] = 'registro';
    header('Location: indexLoginLogoff.php');
    exit;
}

require_once $aVistas['layout'];
?>
