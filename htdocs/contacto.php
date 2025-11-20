<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Creadores - TheFacebook</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<?php include "components/navbar.php"; ?>

<div class="container">
    <h2>Creadores</h2>

    <div class="profile-box">
        <img src="assets/img/martin.png" alt="Martin">
        <div class="profile-details">
            <ul class="info-list">
                <li><strong>Nombre:</strong> Martin Tax</li>
                <li><strong>Rol:</strong> Desarrollador Principal</li>
                <li><strong>Bio:</strong> Estudiante y autor del clon.</li>
            </ul>
        </div>
    </div>

    
</div>

<?php include 'views/footer.php'; ?>
</body>
</html>
