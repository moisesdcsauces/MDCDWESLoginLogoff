<?php
/**
 * @author Moisés Alberto Domínguez Cruz
 * @since 14/12/2026
 * Controlador del login (reutiliza el login del Tema 5).
 * Valida el usuario y la contraseña contra la base de datos y, si son correctos,
 * guarda el usuario en la sesión y pasa al inicio privado.
 */

// se vuelve al inicio pblico
if (isset($_REQUEST['cancelar'])) {
    $_SESSION['paginaAnterior'] = $_SESSION['paginaEnCurso'];
    $_SESSION['paginaEnCurso'] = 'inicioPublico';
    header('Location: indexLoginLogoff.php');
    exit;
}

// se pasa a la página de registro
if (isset($_REQUEST['registro'])) {
    $_SESSION['paginaAnterior'] = $_SESSION['paginaEnCurso'];
    $_SESSION['paginaEnCurso'] = 'registro';
    header('Location: indexLoginLogoff.php');
    exit;
}

$entradaOK = true;
$aErrores = ['usuario' => null, 'password' => null];
$aUsuario = null;

// Procesamiento del formulario cuando se pulsa iniciar sesión
if (isset($_REQUEST['login'])) {
    // Validación del formato de los campos mediante la librería
/*    $aErrores['usuario'] = validacionFormularios::comprobarAlfabetico($_REQUEST['usuario'], 8, 4, 1);
    $aErrores['password'] = validacionFormularios::comprobarAlfaNumerico($_REQUEST['password'], 16, 4, 1);

    // Validar espacios en el usuario
    if (preg_match('/\s/', $_REQUEST['usuario'] ?? '')) {
        $aErrores['usuario'] = "El usuario no puede contener espacios en blanco.";
    }

    // Validar espacios en el password
    if (preg_match('/\s/', $_REQUEST['password'] ?? '')) {
        $aErrores['password'] = "El password no puede contener espacios en blanco.";
    }

    // Si el formato es correcto, la validación continúa buscando el usuario en la BBDD
    if ($aErrores['usuario'] == null && $aErrores['password'] == null) {
        try {
            $miDB = new PDO(HOST, USER, PASS);

            // La contraseña se comprueba en el WHERE con SHA2(CONCAT(usuario, password), 256)
            $consulta = $miDB->prepare(
                "SELECT * FROM T01_Usuario
                 WHERE T01_CodUsuario = :usuario
                 AND T01_Password = SHA2(CONCAT(:usuario, :password), 256)"
            );
            $consulta->execute([
                ':usuario' => $_REQUEST['usuario'],
                ':password' => $_REQUEST['password']
            ]);
            $aUsuario = $consulta->fetch(PDO::FETCH_ASSOC);

            // Si el usuario no existe o la contraseña es incorrecta, es un error de validación más
            if (!$aUsuario) {
                $aErrores['password'] = "Usuario o contraseña incorrectos.";
            }
        } catch (PDOException $miExcepcionPDO) {
            $aErrores['password'] = "Error de conexión: " . $miExcepcionPDO->getMessage();
        } finally {
            unset($miDB);
        }
    }

    // Recorremos el array de errores para comprobar si hay alguno
    foreach ($aErrores as $error) {
        if ($error != null) {
            $entradaOK = false;
        }
    }
} else {
    // Si no se ha enviado el formulario, no se procesa
    $entradaOK = false;
}

// Si todo es correcto, actualizamos las conexiones, guardamos el usuario en la sesión y entramos
if ($entradaOK) {
    try {
        $miDB = new PDO(HOST, USER, PASS);

        // La última conexión pasa a ser la anterior y la última pasa a ser ahora
        $actualizar = $miDB->prepare(
            "UPDATE T01_Usuario
             SET T01_NumConexiones = T01_NumConexiones + 1,
                 T01_FechaHoraUltimaConexionAnterior = T01_FechaHoraUltimaConexion,
                 T01_FechaHoraUltimaConexion = NOW()
             WHERE T01_CodUsuario = :usuario"
        );
        $actualizar->execute([':usuario' => $aUsuario['T01_CodUsuario']]);

        // Volvemos a leer el usuario para que la sesión tenga los datos ya actualizados
        $consulta = $miDB->prepare("SELECT * FROM T01_Usuario WHERE T01_CodUsuario = :usuario");
        $consulta->execute([':usuario' => $aUsuario['T01_CodUsuario']]);
        $_SESSION['usuarioMDCDWESLoginLogoff'] = $consulta->fetch(PDO::FETCH_ASSOC);

        */ // se cambia la pagina en curso y se vuelve al controlador principal
        $_SESSION['paginaAnterior'] = $_SESSION['paginaEnCurso'];
        $_SESSION['paginaEnCurso'] = 'inicioPrivado';
        // unset($miDB);
        header('Location: indexLoginLogoff.php');
        exit;
        /*
    } catch (PDOException $miExcepcionPDO) {
        // Si falla la actualización no dejamos entrar y mostramos el error en el formulario
        $aErrores['password'] = "Error de conexión: " . $miExcepcionPDO->getMessage();
    } finally {
        unset($miDB);
    }*/
}

require_once $aVistas['layout']; 
?>
