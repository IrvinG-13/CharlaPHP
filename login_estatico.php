<?php

class ValidationException extends Exception {}
class AuthException extends Exception {}

class Validator
{
    public static function email(string $email): void
    {
        if (empty($email)) {
            throw new ValidationException("Debe ingresar el correo.");
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new ValidationException("El email no tiene un formato válido.");
        }
    }

    public static function password(string $password): void
    {
        if (empty($password)) {
            throw new ValidationException("Debe ingresar la contraseña.");
        }

        if (strlen($password) < 8) {
            throw new ValidationException("La contraseña debe tener al menos 8 caracteres.");
        }
    }

    public static function sanitize(string $input): string
    {
        return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
    }
}

class Auth
{
    public static function login(string $email, string $password): string
    {
        Validator::email($email);
        Validator::password($password);

        $email = Validator::sanitize($email);

        $correoCorrecto = "admin@gmail.com";
        $passwordCorrecta = "12345678";

        if ($email === $correoCorrecto && $password === $passwordCorrecta) {
            return "Login exitoso. Bienvenido.";
        }

        throw new AuthException("Email o contraseña incorrectos.");
    }
}

$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

try {
    echo Auth::login($email, $password);

} catch (ValidationException $e) {
    echo $e->getMessage();

} catch (AuthException $e) {
    echo $e->getMessage();

} catch (Throwable $e) {
    echo "Ocurrió un error inesperado.";
}