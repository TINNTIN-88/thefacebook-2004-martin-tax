<?php
if (!isset($_SESSION)) session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}
?>

<style>
.navbar {
    width: 90%;       
    margin: 0 auto;   
    padding: 12px 20px; 
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: #3b5998;
    color: white;
    border-radius: 8px; 
}
}


.nav-logo {
    font-size: 28px;
    color: white;
    font-weight: bold;
    letter-spacing: 1px;
    text-transform: lowercase;
}


.nav-options a {
    color: white;
    text-decoration: none;
    margin-left: 14px;
    font-weight: bold;
    font-size: 14px;
}

.nav-options a:hover {
    text-decoration: underline;
}


.user-info {
    display: flex;
    align-items: center;
    gap: 8px;
    color: white;
}

.user-info img {
    width: 35px;
    height: 35px;
    object-fit: cover;
    border-radius: 3px;
    border: 1px solid rgba(0,0,0,0.2);
}


.nav-username {
    max-width: 200px;        
    white-space: nowrap;      
    overflow: hidden;         
    text-overflow: ellipsis;  
    font-weight: bold;
    font-size: 14px;
}
</style>

<header>
  <div class="navbar">
    <div class="navbar-inner">

        <div class="nav-logo">TheFacebook</div>

        <div class="nav-options">
            <a href="dashboard.php">Home</a>
            <a href="profile.php">Profile</a>
            <a href="creators.php">Creators</a>
            <a href="logout.php">Logout</a>
        </div>

        <?php if (isset($_SESSION['avatar'])): ?>
        <div class="user-info">
            <img src="<?php echo $_SESSION['avatar']; ?>">
            <span><?php echo $_SESSION['nombre']; ?></span>
        </div>
        <?php endif; ?>

    </div>
</div>
</header>
