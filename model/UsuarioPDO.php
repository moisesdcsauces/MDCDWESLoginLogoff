<?php
class UsuarioPDO implements UsuarioDB{
    public static function validarUsuario(string $codUsuario, string $password): string {
        $consulta = DBPDO::ejecutarConsulta("SELECT * FROM T01_Usuario
                 WHERE T01_CodUsuario = :usuario
                 AND T01_Password = SHA2(CONCAT(:usuario, :password), 256)", array(':usuario' => $codUsuario, ':password' => $password));

        $usuario = $consulta->fetchObject();
        
        if ($usuario) {
            return "Usuario válido";
        } else {
            return "Usuario no válido";
        } 
    }

    public static function altaUsuario(){

    }

    public static function modificarUsuario(){

    }

    public static function borrarUsuario(){

    }

    public static function validarCodNoExiste(){

    }
}
?>