<?php
class DBPDO extends DB{
    public static function ejecutaConsulta(string $sentenciaSQL, array $parametros = []): Object{
        $miDB = new PDO(HOST, USER, PASS);
        
        $conexion = self::getConexion();
        $consulta = $conexion->prepare($sentenciaSQL);
        $consulta->execute($parametros);
        return $consulta;
    }
}
?>