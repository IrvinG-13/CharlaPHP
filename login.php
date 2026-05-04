<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="estilos.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
    <div class="card">
        <h1>¡Bienvenidos!</h1>
        <p>Ingrese sus datos para continuar</p>

        <form method="POST" action="">
            <div class="form-group">
                <label for="usuario">Usuario</label>
                <input type="text" name="usuario" id="usuario" placeholder="Ingrese su usuario" 
                 value="<?php echo isset($_POST['usuario']) ? htmlspecialchars($_POST['usuario']) : ''; ?>">
            </div>

            <div class="form-group">
                <label for="contrasenia">Contraseña</label>
                <input type="password" name="contrasenia" id="contrasenia" placeholder="Ingrese su contraseña" autocomplete="off" maxlength="6">
                <button type="button" class="toggle-eye" id="toggleEye">
                <i class="fa-regular fa-eye" id="iconoOjo"></i>
                </button>
            </div>

            <input type="submit" class="btn-submit" value="Entrar">
        </form>

        <?php
        require_once 'Validaciones.php';

        $usuariosValidos = [
            "Irvin" => "123456",
            "Elisa" => "abcdef"
        ];

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $usuario    = trim($_POST["usuario"]    ?? '');
            $contrasenia = trim($_POST["contrasenia"] ?? '');

            try {
                ValidadorLogin::validarCamposVacios($usuario, $contrasenia);
                ValidadorLogin::validarLongitud($contrasenia);
                ValidadorLogin::validarUsuario($usuario, $usuariosValidos);
                ValidadorLogin::validarContrasenia($usuario, $contrasenia, $usuariosValidos);

                echo "<div class='mensaje exito'> ¡Hola, " . htmlspecialchars($usuario) . "! Acceso concedido.</div>";

            } catch (ErrorLogin $e) {
                echo "<div class='mensaje error'>" . $e->mostrarError() . "</div>";

            } 
        }
        ?>
    </div>

<script>
    document.getElementById('toggleEye').addEventListener('click', function () {
        const input = document.getElementById('contrasenia');
        if (input.type === 'password') {
            input.type = 'text';
            this.innerHTML = '<i class="fa-regular fa-eye-slash"></i>';
        } else {
            input.type = 'password';
            this.innerHTML = '<i class="fa-regular fa-eye"></i>';
        }
    });
    document.getElementById('usuario').addEventListener('input', function () {
    this.value = this.value.replace(/[^a-zA-ZáéíóúÁÉÍÓÚñÑ\s]/g, '');
});
</script>

</body>
</html>