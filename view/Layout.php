<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Aplicación LoginLogoff</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Bodoni+Moda:ital,opsz,wght@0,6..96,400..900;1,6..96,400..900&family=Inter:wght@400;500;600;700;800&family=UnifrakturMaguntia&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="webroot/css/styles.css">
        <link rel="stylesheet" href="webroot/css/estilos.css">
    </head>
    <body class="pagina-ajustada">
        <!-- Bloque: Cabecera -->
        <header id="site-header" class="cabecera">
            <div class="cabecera__contenedor">
                <a href="indexLoginLogoff.php"><img class="cabecera__logo" src="webroot/images/logoLoginLogoff.webp" alt="Aplicación Login Logoff"></a>
                <h2 class="cabecera__titulo"><?php echo $aTitulos[$_SESSION['paginaEnCurso']]; ?></h2>

                <?php if ($_SESSION['paginaEnCurso'] === 'inicioPublico') { ?>
                <!-- Selector de idioma: cada bandera es un botón submit con name="idioma" -->
                <form class="idioma" action="indexLoginLogoff.php" method="post">
                    <button type="submit" name="idioma" value="ES" title="Español" class="bandera <?php echo ($_COOKIE['idioma'] == 'ES') ? 'bandera--activa' : ''; ?>">
                        <img src="webroot/images/ES.png" alt="Español">
                    </button>
                    <button type="submit" name="idioma" value="EN" title="English" class="bandera <?php echo ($_COOKIE['idioma'] == 'EN') ? 'bandera--activa' : ''; ?>">
                        <img src="webroot/images/GB.png" alt="English">
                    </button>
                    <button type="submit" name="idioma" value="PT" title="Português" class="bandera <?php echo ($_COOKIE['idioma'] == 'PT') ? 'bandera--activa' : ''; ?>">
                        <img src="webroot/images/PT.png" alt="Português">
                    </button>
                </form>
                <?php } ?>
            </div>
        </header>

        <main>
            <?php require_once $aVistas[$_SESSION['paginaEnCurso']]; // Vista de la pagina en curso ?>
        </main>

        <!-- Bloque: Pie -->
        <footer class="pie">
            <div class="pie__redes">
                <a class="pie__red" href="https://github.com/moisesdcsauces/MDCDWESLoginLogoff" target="_blank" rel="noopener" aria-label="GitHub">
                    <img src="webroot/images/icons/github.png" alt="">
                </a>
                <a class="pie__red" href="https://www.linkedin.com/in/mois%C3%A9s-alberto-dom%C3%ADnguez-cruz/" target="_blank" rel="noopener" aria-label="LinkedIn">
                    <img src="webroot/images/icons/linkedin.png" alt="">
                </a>
            </div>
            <p class="pie__texto">© <a class="titulo-enlace" href="https://moisesadomcru.ieslossauces.es/"> Moisés Alberto Domínguez Cruz</a> - IES Los Sauces<span id="year"></span></p>
        </footer>

        <script src="webroot/js/main.js" defer></script>
    </body>
</html>
