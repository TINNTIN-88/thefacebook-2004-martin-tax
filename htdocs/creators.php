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
    <title>Creators – TheFacebook</title>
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
        <h2>Creador de TheFacebook</h2>

        <div class="profile-card">
            <img src="assets/img/martin.jpg" class="avatar">
            <div class="profile-details">
                <ul class="info-list">
                    <li><strong>Nombre:</strong> Martin Tax</li>
                    <li><strong>Rol:</strong> Estudiante / Desarrollador</li>
                    <li><strong>Bio:</strong> Joven estudiante de la Universidad del Valle apasionado por la tecnología.</li>
                    <li><strong>Fecha de creación:</strong> <?php echo date('Y-m-d', strtotime('-15 days')); ?></li>
                </ul>
            </div>
        </div>

    </div>
</div>

</body>
</html>
