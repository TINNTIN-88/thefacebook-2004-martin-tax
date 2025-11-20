<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>TheFacebook – Home</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="navbar">
    <div class="nav-left">TheFacebook</div>
    <div class="nav-center">
        <a href="dashboard.php">Home</a>
        <a href="profile.php">Profile</a>
        <a href="creators.php">Creators</a>
        <a href="logout.php">Logout</a>
    </div>
    <div class="nav-right">
        <img src="<?php echo $_SESSION['avatar']; ?>" class="nav-avatar">
        <span><?php echo $_SESSION['nombre']; ?></span>
    </div>
</div>

<div class="container">

    <div class="sidebar">
        <h3>Navigation</h3>
        <ul>
            <li>My Profile</li>
            <li>My Friends</li>
            <li>Groups</li>
            <li>Messages</li>
            <li>Search</li>
        </ul>
    </div>

    <div class="main-content">

        <div class="profile-card">
            <img src="<?php echo $_SESSION['avatar']; ?>" class="avatar">

            <div class="profile-details">
                <ul class="info-list">
                    <li><strong>Nombre:</strong> <?php echo $_SESSION['nombre']; ?></li>
                    <li><strong>Miembro desde:</strong> <?php echo $_SESSION['fecha_registro']; ?></li>
                </ul>
            </div>
        </div>

        <div class="feed-box">
            <h3>Información de Perfil</h3>

            <p><strong>Nombre:</strong> Martin Tax</p>
            <p><strong>Miembro desde:</strong> 2025-11-17</p>

            <h4>Información básica</h4>
            <p><strong>Email:</strong> davidtax57@gmail.com</p>
            <p><strong>Status:</strong> Alumno</p>
            <p><strong>Sexo:</strong> Masculino</p>
            <p><strong>Altura:</strong> 1.65</p>
            <p><strong>Lugar de origen:</strong> Totonicapán</p>
            <p><strong>Fecha de nacimiento:</strong> 16/11/2004</p>

            <h2>Gustos</h2>
            <p>Anime, mangas, tecnología</p>

            <h2>Materias favoritas</h2>
            <p>Matemáticas, Computación, Base de Datos</p>

            <h2>Contacto</h2>
            <p><strong>Teléfono:</strong> 40717449</p>

            <h2>Universidad</h2>
            <p>Universidad del Valle de Guatemala Altiplano</p>

            <h2>Intereses por:</h2>
            <p>Mujeres</p>
             <h2>Estado civil:</h2>
            <p>En busca</p>
             <h2>Intereses</h2>
            <p>Correr, basketball, fútbol, tennis, volleyball, natación</p>
        </div>

        <div class="feed-box">
            <h2>Profile Options</h2>
            <ul class="info-list">
                <li>Visualize my friends</li>
                <li>Edit my profile</li>
                <li>My account preferences</li>
                <li>My privacy preferences</li>
            </ul>
        </div>

        <div class="feed-box">
            <h3>Connection</h3>
            <p>This is you</p>
            <h3>Access</h3>
            <p>You are currently logged in from a non-residential location</p>
        </div>

    </div>

</div>

</body>
</html>



