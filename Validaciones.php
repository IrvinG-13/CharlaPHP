<?php
require_once 'Interface.php';

class ValidadorLogin{
    public static function validarCamposVacios(string $usuario, string $contrasenia): void {
        if (empty($usuario)|| empty($contrasenia)){
            throw new CamposVaciosException();
        }
    }

public static function validarLongitud (string $contrasenia): void {
    if(strlen($contrasenia)< 6){
        throw new ContraseniaCortaException();
    }
}

public static function validarUsuario(string $usuario, array $usuariosValidos): void {
    if (!array_key_exists($usuario, $usuariosValidos)){
        throw new UsuarioNoException();
    }
}
public static function validarContrasenia(string $usuario, string $contrasenia, array $usuariosValidos): void {
    if ($usuariosValidos[$usuario] !== $contrasenia){
        throw new ContraseniaInvalidaException();
    }
}
}
?>