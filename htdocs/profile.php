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
    <title>Profile – TheFacebook</title>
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

<div class="layout">

  

    <div class="container">
        <h2>Tu Perfil</h2>

        <div class="profile-card">
            <img src="<?php echo $_SESSION['avatar']; ?>" class="avatar">
            <div class="profile-details">
                <ul class="info-list">
                    <li><strong>Nombre:</strong> <?php echo $_SESSION['nombre']; ?></li>
                    <li><strong>Email:</strong> <?php echo $_SESSION['email']; ?></li>
                    <li><strong>Biografía:</strong> <?php echo nl2br($_SESSION['bio']); ?></li>
                    <li><strong>Miembro desde:</strong> <?php echo $_SESSION['fecha_registro']; ?></li>
                </ul>
            </div>
        </div>
    </div>

</div>

</body>
</html>



