
<?php
session_start();
if(!isset($_SESSION['admin_nom'])){
    header("Location: login.php"); // Si pas de session, on renvoie au login
    exit();
}
?><?php 
// Connexion (ton port 3307)
$host = "127.0.0.1"; $port = 3307; $dbname = "gestion_ecole_db"; $user = "root"; $pass = "";
try { $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8", $user, $pass); } catch(Exception $e) { die("Erreur"); }

// Si on reçoit l'ID, on supprime
if(isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $pdo->prepare("DELETE FROM eleves WHERE id_eleve = ?");
    $stmt->execute([$id]);
}

// On retourne à la liste
header("Location: liste_eleve.php");
exit();
?>