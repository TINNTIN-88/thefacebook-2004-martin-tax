<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once "config/config.php";
session_start();

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre_raw = trim($_POST["nombre"] ?? "");
    $email_raw  = trim($_POST["email"] ?? "");
    $password_raw = trim($_POST["password"] ?? "");
    $bio_raw    = trim($_POST["bio"] ?? "");

    $nombre = mysqli_real_escape_string($conn, $nombre_raw);
    $email  = mysqli_real_escape_string($conn, $email_raw);
    $password = mysqli_real_escape_string($conn, $password_raw); 
    $bio    = mysqli_real_escape_string($conn, $bio_raw);

    if ($nombre === "" || $email === "" || $password === "") {
        $mensaje = "Por favor completa nombre, correo y contraseña.";
    } else {
        $universidades_validas = [
            "uvg.edu.gt",
            "harvard.edu",
            "mit.edu",
            "stanford.edu"
        ];

        $parts = explode("@", $email);
        if (count($parts) !== 2) {
            $mensaje = "Correo no válido.";
        } else {
            $dominio = strtolower($parts[1]);
            if (!in_array($dominio, $universidades_validas) && !preg_match('/\.edu(\.[a-z]{2,3})?$/', $dominio)) {
                $mensaje = "Solo se permiten correos universitarios.";
            }
        }
    }

    if ($mensaje === "") {
        $check_sql = "SELECT id FROM users WHERE email = '$email' LIMIT 1";
        $check_res = mysqli_query($conn, $check_sql);
        if ($check_res && mysqli_num_rows($check_res) > 0) {
            $mensaje = "Ya existe una cuenta con ese correo.";
        } else {
            $avatar_path = "assets/avatars/default.png";
            if (!empty($_FILES["avatar"]["name"])) {
                $raw_name = basename($_FILES["avatar"]["name"]);
                $safe_name = time() . "_" . preg_replace('/[^a-zA-Z0-9_\.-]/', '_', $raw_name);
                $avatar_path = "assets/avatars/" . $safe_name;
                if (!move_uploaded_file($_FILES["avatar"]["tmp_name"], $avatar_path)) {
                    $avatar_path = "assets/avatars/default.png";
                }
            }

            $sql = "INSERT INTO users (nombre, email, password, avatar, bio)
                    VALUES ('$nombre', '$email', '$password', '$avatar_path', '$bio')";

            if (mysqli_query($conn, $sql)) {
                header("Location: login.php?registro=exitoso");
                exit();
            } else {
                $mensaje = "Error: " . mysqli_error($conn);
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>TheFacebook – Registro</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<h2>Registro – TheFacebook</h2>

<p><?php echo htmlspecialchars($mensaje); ?></p>

<form action="" method="POST" enctype="multipart/form-data">
    <input type="text" name="nombre" placeholder="Nombre completo" required><br>
    <input type="email" name="email" placeholder="Correo universitario" required><br>
    <input type="password" name="password" placeholder="Contraseña" required><br>

    <label>Avatar:</label>
    <input type="file" name="avatar" accept="image/*"><br>

    <textarea name="bio" placeholder="Biografía"></textarea><br>

    <button type="submit">Crear cuenta</button>
</form>

</body>
</html>
