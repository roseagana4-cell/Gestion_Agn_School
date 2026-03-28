<?php
session_start();
if(!isset($_SESSION['admin_nom'])){
    header("Location: login.php"); // Si pas de session, on renvoie au login
    exit();
}
?>
<?php
$host = "127.0.0.1";
$port = 3307; // Ton port MySQL d'après tes réglages XAMPP
$dbname = "gestion_ecole_db";
$user = "root";
$pass = "";

try {
    // On crée la variable $pdo ici
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}
?>