<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<header class="navbar">
    <div class="nav-logo">thefacebook</div>

    <div class="nav-options">
        <a href="dashboard.php">Home</a>
        <a href="profile.php">Profile</a>
        <a href="contacto.php">Creators</a>
        <a href="logout.php">Logout</a>
    </div>

    <?php if (isset($_SESSION['avatar'])): ?>
    <div class="user-info">
        <img src="<?php echo $_SESSION['avatar']; ?>" alt="avatar">
        <span><?php echo $_SESSION['nombre']; ?></span>
    </div>
    <?php endif; ?>
</header>
