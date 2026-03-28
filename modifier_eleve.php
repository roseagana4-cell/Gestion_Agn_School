<?php
session_start();
if(!isset($_SESSION['admin_nom'])){
    header("Location: login.php"); // Si pas de session, on renvoie au login
    exit();
}
?>
<?php 
// 1. CONNEXION À LA BASE DE DONNÉES (Ton port 3307)
$host = "127.0.0.1"; $port = 3307; $dbname = "gestion_ecole_db"; $user = "root"; $pass = "";
try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8", $user, $pass);
} catch(Exception $e) { die("Erreur : " . $e->getMessage()); }

// 2. RÉCUPÉRATION DES INFOS DE L'ÉLÈVE
if(isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $pdo->prepare("SELECT * FROM eleves WHERE id_eleve = ?");
    $stmt->execute([$id]);
    $eleve = $stmt->fetch();
    
    if(!$eleve) { die("Élève non trouvé."); }
} else {
    header("Location: liste_eleve.php");
    exit();
}

// 3. TRAITEMENT DE LA MODIFICATION (Quand on clique sur le bouton)
if(isset($_POST['valider_modif'])){
    $sql = "UPDATE eleves SET nom=?, postnom=?, prenom=?, classe=?, telephone_tuteur=? WHERE id_eleve=?";
    $pdo->prepare($sql)->execute([
        $_POST['nom'], 
        $_POST['postnom'], 
        $_POST['prenom'], 
        $_POST['classe'], 
        $_POST['tel'], 
        $id
    ]);
    // Une fois modifié, on retourne à la liste
    header("Location: liste_eleve.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier Élève - Agn School</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f4f7f6; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .edit-card { background: white; padding: 40px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); width: 400px; border-top: 8px solid #3498db; }
        h2 { color: #2c3e50; text-align: center; margin-bottom: 25px; }
        label { display: block; margin-top: 15px; color: #7f8c8d; font-size: 13px; font-weight: bold; }
        input { width: 100%; padding: 12px; margin-top: 5px; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; font-size: 15px; }
        .btn-save { background: #3498db; color: white; border: none; padding: 15px; width: 100%; border-radius: 10px; font-weight: bold; cursor: pointer; margin-top: 25px; font-size: 16px; }
        .btn-save:hover { background: #2980b9; }
        .btn-back { display: block; text-align: center; margin-top: 15px; color: #95a5a6; text-decoration: none; font-size: 14px; }
    </style>
</head>
<body>

<div class="edit-card">
    <h2>Modifier la fiche</h2>
    <form method="POST">
        <label>NOM</label>
        <input type="text" name="nom" value="<?php echo $eleve['nom']; ?>" required>

        <label>POSTNOM</label>
        <input type="text" name="postnom" value="<?php echo $eleve['postnom']; ?>" required>

        <label>PRÉNOM</label>
        <input type="text" name="prenom" value="<?php echo $eleve['prenom']; ?>" required>

        <label>CLASSE</label>
        <input type="text" name="classe" value="<?php echo $eleve['classe']; ?>" required>

        <label>TÉLÉPHONE TUTEUR</label>
        <input type="text" name="tel" value="<?php echo $eleve['telephone_tuteur']; ?>" required>

        <button type="submit" name="valider_modif" class="btn-save">ENREGISTRER LES CHANGEMENTS</button>
        <a href="liste_eleve.php" class="btn-back">Annuler et retourner</a>
    </form>
</div>

</body>
</html>