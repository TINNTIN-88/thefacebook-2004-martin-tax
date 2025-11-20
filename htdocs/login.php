<?php
require_once "config/config.php";
session_start();

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email    = trim($_POST["email"]);
    $password = trim($_POST["password"]);

    $query = "SELECT * FROM users WHERE email='$email' LIMIT 1";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) == 1) {

        $user = mysqli_fetch_assoc($result);

        if ($password === $user["password"]) {

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['nombre'] = $user['nombre'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['avatar'] = $user['avatar'] ?: 'assets/avatars/default.png';
            $_SESSION['bio'] = $user['bio'] ?: '';
            $_SESSION['fecha_registro'] = $user['fecha_registro'];

            session_regenerate_id(true);

            header("Location: dashboard.php");
            exit();

        } else {
            $mensaje = "Contraseña incorrecta.";
        }

    } else {
        $mensaje = "No existe una cuenta con ese correo.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login – TheFacebook</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<h2>Iniciar Sesión</h2>

<p><?php echo $mensaje; ?></p>

<form action="" method="POST">
    <input type="email" name="email" placeholder="Correo universitario" required><br>
    <input type="password" name="password" placeholder="Contraseña" required><br>
    <button type="submit">Entrar</button>
</form>

</body>
</html>

