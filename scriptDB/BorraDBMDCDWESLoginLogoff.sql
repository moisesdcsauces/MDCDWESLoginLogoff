-- Borrado de la base de datos y del usuario de aplicación
USE mysql;
DROP USER IF EXISTS 'UserMDCDWESLoginLogoff'@'%';
DROP DATABASE IF EXISTS DBMDCDWESLoginLogoff;