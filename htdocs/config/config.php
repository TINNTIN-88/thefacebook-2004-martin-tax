<?php
$servername = "sql305.infinityfree.com";  
$username   = "if0_40401785";    
$password   = "facebookclone88";         
$dbname     = "if0_40401785_thefacebook";  

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Conexión fallida: " . mysqli_connect_error());
}
?>
