<?php
include('db.php');
if (session_status() === PHP_SESSION_NONE) { session_start(); }

// 1. Récupérer l'ID du cours à modifier
if(!isset($_GET['id'])){
    header("Location: liste_cours.php");
    exit();
}

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM cours WHERE id_cours = ?");
$stmt->execute([$id]);
$cours = $stmt->fetch();

// 2. Si le formulaire est envoyé
if(isset($_POST['update_cours'])){
    $nom = htmlspecialchars($_POST['nom_cours']);
    $promo = htmlspecialchars($_POST['promotion']);
    $max = intval($_POST['maxima']);
    
    $upd = $pdo->prepare("UPDATE cours SET nom_cours=?, promotion=?, maxima=? WHERE id_cours=?");
    $upd->execute([$nom, $promo, $max, $id]);
    header("Location: liste_cours.php?msg=Modifié");
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier Cours - Agn School</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f7f6; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .card { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); width: 350px; }
        h2 { color: #2c3e50; font-size: 1.5em; border-bottom: 2px solid #e67e22; padding-bottom: 10px; }
        label { display: block; margin-top: 15px; font-weight: bold; color: #555; }
        input, select { width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        button { background: #e67e22; color: white; border: none; padding: 12px; width: 100%; border-radius: 5px; margin-top: 20px; cursor: pointer; font-weight: bold; }
        button:hover { background: #d35400; }
        .cancel { display: block; text-align: center; margin-top: 15px; color: #7f8c8d; text-decoration: none; font-size: 0.9em; }
    </style>
</head>
<body>

<div class="card">
    <h2>Modifier le cours</h2>
    <form method="POST">
        <label>Nom du cours :</label>
        <input type="text" name="nom_cours" value="<?php echo $cours['nom_cours']; ?>" required>
        
        <label>Promotion :</label>
        <select name="promotion" required>
            <option value="1ère" <?php if($cours['promotion'] == '1ère') echo 'selected'; ?>>1ère Année</option>
            <option value="2ème" <?php if($cours['promotion'] == '2ème') echo 'selected'; ?>>2ème Année</option>
            <option value="3ème" <?php if($cours['promotion'] == '3ème') echo 'selected'; ?>>3ème Année</option>
            <option value="4ème" <?php if($cours['promotion'] == '4ème') echo 'selected'; ?>>4ème Année</option>
        </select>
        
        <label>Note Max :</label>
        <input type="number" name="maxima" value="<?php echo $cours['maxima']; ?>" required>
        
        <button type="submit" name="update_cours">Sauvegarder les changements</button>
        <a href="liste_cours.php" class="cancel">Annuler</a>
    </form>
</div>

</body>
</html>