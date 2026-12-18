<?php
class Usuario{
    private string $codUsuario;
    private string $password;
    private string $descUsuario;
    private int $numConexiones;
    private string $fechaHoraUltimaConexion;
    private string $fechaHoraUltimaConexionAnterior;
    private string $perfil;

    public function __construct(string $codUsuario, string $password, string $descUsuario, int $numConexiones, string $fechaHoraUltimaConexion, string $fechaHoraUltimaConexionAnterior, string $perfil){
        $this->codUsuario = $codUsuario;
        $this->password = $password;
        $this->descUsuario = $descUsuario;
        $this->numConexiones = $numConexiones;
        $this->fechaHoraUltimaConexion = $fechaHoraUltimaConexion;
        $this->fechaHoraUltimaConexionAnterior = $fechaHoraUltimaConexionAnterior;
        $this->perfil = $perfil;
    }

    public function getCodUsuario(): string{
        return $this->codUsuario;
    }

    public function getPassword(): string{
        return $this->password;
    }

    public function getDescUsuario(): string{
        return $this->descUsuario;
    }

    public function getNumConexiones(): int{
        return $this->numConexiones;
    }

    public function getFechaHoraUltimaConexion(): string{
        return $this->fechaHoraUltimaConexion;
    }

    public function getFechaHoraUltimaConexionAnterior(): string{
        return $this->fechaHoraUltimaConexionAnterior;
    }

    public function getPerfil(): string{
        return $this->perfil;
    }
}
?>