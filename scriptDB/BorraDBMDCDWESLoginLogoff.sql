-- Borrado de la base de datos y del usuario de aplicación
USE mysql;
DROP USER IF EXISTS 'userMDCDWESLoginLogoffTema'@'%';
DROP DATABASE IF EXISTS DBMDCDWESLoginLogoffTema;