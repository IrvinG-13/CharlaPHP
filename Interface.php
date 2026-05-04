<?php
// Toda excepcion debe mostrarError()
interface ErrorLogin{
    public function mostrarError();
}
//Campos vacios 
class CamposVaciosException extends Exception implements ErrorLogin {
    public function mostrarError(): string {
        return "Debe llenar todos los campos solicitados";
    }
}
//Contraseña de 6 digitos 
class ContraseniaCortaException extends Exception implements ErrorLogin{
    public function mostrarError(): string {
        return "La contraseña debe contar con 6 digitos minimo";
    }
}

//Usuario no existe 
class UsuarioNoException extends Exception implements ErrorLogin{
    public function mostrarError(): string {
        return "El usuario no existe";
    }
}
// Contraseña incorrecta 
class ContraseniaInvalidaException extends Exception implements ErrorLogin{
    public function mostrarError(): string {
        return "Contraseña incorrecta";
    }
}
?>