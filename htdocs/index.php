<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>TheFacebook - Inicio</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<?php include "components/navbar.php"; ?>


<div class="container">
    <h2>Perfil de <?php echo htmlspecialchars($_SESSION['nombre']); ?></h2>

    <div class="profile-box">
        <img src="<?php echo htmlspecialchars($_SESSION['avatar'] ?? 'assets/avatars/default.png'); ?>" alt="avatar">

        <div class="profile-details">
            <ul class="info-list">
                <li><strong>Nombre:</strong> <?php echo htmlspecialchars($_SESSION['nombre']); ?></li>
                <li><strong>Email:</strong> <?php echo htmlspecialchars($_SESSION['email']); ?></li>
                <li><strong>Fecha de registro:</strong> <?php echo htmlspecialchars($_SESSION['fecha_registro']); ?></li>
                <li><strong>Bio:</strong> <?php echo nl2br(htmlspecialchars($_SESSION['bio'])); ?></li>
            </ul>
        </div>
    </div>
</div>

<?php include 'views/footer.php'; ?>
</body>
</html>

