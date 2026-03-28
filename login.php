<?php
session_start();
// Connexion à ta base (Port 3307 comme sur tes photos)
$host = "127.0.0.1"; $port = 3307; $dbname = "gestion_ecole_db"; $user = "root"; $pass = "";
try { $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8", $user, $pass); } catch(Exception $e) { die("Erreur"); }

if(isset($_POST['connexion'])){
    $login = $_POST['identifiant'];
    $mdp = $_POST['mdp'];

    // Vérification dans la table administrateurs
    $stmt = $pdo->prepare("SELECT * FROM administrateurs WHERE identifiant = ? AND mot_de_passe = ?");
    $stmt->execute([$login, $mdp]);
    $admin = $stmt->fetch();

    if($admin){
        $_SESSION['admin_nom'] = $admin['nom_complet']; // On garde le nom en mémoire
        header("Location: index.php"); // Direction l'accueil
        exit();
    } else {
        $erreur = "Identifiant ou mot de passe incorrect !";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion Administrateur - Agn School</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #2c3e50; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .login-box { background: white; padding: 40px; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.3); width: 320px; text-align: center; }
        h2 { color: #2c3e50; margin-bottom: 25px; font-size: 20px; }
        input { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; }
        .btn { background: #2c3e50; color: white; border: none; padding: 12px; width: 100%; border-radius: 6px; cursor: pointer; font-weight: bold; }
        .error { color: #e74c3c; font-size: 14px; }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>AGN SCHOOL<br><small>Espace Administrateur</small></h2>
        <?php if(isset($erreur)) echo "<p class='error'>$erreur</p>"; ?>
        <form method="POST">
            <input type="text" name="identifiant" placeholder="Identifiant" required>
            <input type="password" name="mdp" placeholder="Mot de passe" required>
            <button type="submit" name="connexion" class="btn">SE CONNECTER</button>
        </form>
    </div>
</body>
</html>