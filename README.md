# Aplicación LoginLogoff Multicapa POO

| CFGS DESARROLLO DE APLICACIONES WEB |
|:-----------:|
| DESARROLLO WEB EN ENTORNO SERVIDOR |

Aplicación de control de acceso desarrollada por capas (modelo-vista-controlador) y con programación orientada a objetos en PHP: inicio de sesión contra la base de datos, registro de usuarios, área privada, edición del perfil, cambio de contraseña y eliminación de la cuenta.

## Estándares

| Dato | Valor |
|------|-------|
| Código del alumno | `MDC` |
| Código del módulo | `DWES` |
| Nombre de la aplicación | `MDCDWESLoginLogoff` |
| Repositorio | `MDCDWESLoginLogoff` |
| Base de datos | `DBMDCDWESLoginLogoff` |
| Usuario de la base de datos | `UserMDCDWESLoginLogoff` |

## Estructura

- `indexLoginLogoff.php`: punto de entrada de la aplicación.
- `.htaccess`: índice del proyecto y páginas de error.
- `config/`: configuración de la aplicación y de la conexión a la base de datos (casa, clase y explotación).
- `core/`: librerías comunes (validación de formularios).
- `api/`: servicios web de la aplicación.
- `controller/`: controladores de cada ventana.
- `model/`: clases del modelo y de acceso a datos (PDO).
- `view/`: vistas de cada ventana y layout común.
- `doc/`: documentación de la aplicación.
- `errors/`: páginas de error 404 y 403 del proyecto.
- `webroot/`: hojas de estilo, scripts e imágenes.
- `scriptDB/`: scripts para crear, cargar y borrar la base de datos.
- `tmp/`: ficheros temporales.

## Tecnologías

PHP 8 (POO, PDO y sesiones), MariaDB, HTML5 y CSS3, servidor Apache.

## Ramas

- `master`: versión entregada.
- `developerMDC`: rama de trabajo.

> **Moisés Alberto Domínguez Cruz**
> Curso: 2026/2027
> 2º Curso CFGS Desarrollo de Aplicaciones Web — IES Los Sauces
