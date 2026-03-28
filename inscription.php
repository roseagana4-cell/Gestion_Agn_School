<?php
if (session_status() === PHP_SESSION_NONE) {
    
} 
// On inclut la connexion à la base de données
include('db.php'); 

$message = "";

// Si le bouton "Enregistrer" est cliqué
if(isset($_POST['btn_enregistrer'])){
    try {
        $sql = "INSERT INTO eleves (nom, postnom, prenom, sexe, date_naissance, classe, tuteur_nom, telephone_tuteur) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $_POST['nom'], 
            $_POST['postnom'], 
            $_POST['prenom'], 
            $_POST['sexe'], 
            $_POST['date_naiss'], 
            $_POST['classe'], 
            $_POST['tuteur'], 
            $_POST['tel']
        ]);
        
        $message = "<p style='color:green; font-weight:bold;'>L'élève a été inscrit avec succès !</p>";
    } catch(Exception $e) {
        $message = "<p style='color:red;'>Erreur : " . $e->getMessage() . "</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription Élève - Gestion École</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, sans-serif; background-color: #f0f2f5; margin: 0; padding: 20px; }
        .form-container { background: white; max-width: 500px; margin: auto; padding: 30px; border-radius: 12px; box-shadow: 0 8px 24px rgba(0,0,0,0.1); }
        h2 { color: #2c3e50; text-align: center; border-bottom: 2px solid #1abc9c; padding-bottom: 10px; }
        label { display: block; margin-top: 15px; color: #34495e; font-weight: 600; }
        input, select { width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ccc; border-radius: 6px; box-sizing: border-box; }
        .btn { background-color: #1abc9c; color: white; border: none; padding: 12px; width: 100%; border-radius: 6px; cursor: pointer; font-size: 16px; margin-top: 20px; transition: 0.3s; }
        .btn:hover { background-color: #16a085; }
        .retour { display: block; text-align: center; margin-top: 15px; text-decoration: none; color: #7f8c8d; }
    </style>
</head>
<body>

<div class="form-container">
    <h2>Fiche d'Inscription</h2>
    
    <?php echo $message; ?>

    <form method="POST">
        <label>Nom</label>
        <input type="text" name="nom" required placeholder="Ex: Mutombo">
        
        <label>Postnom & Prénom</label>
        <div style="display: flex; gap: 10px;">
            <input type="text" name="postnom" placeholder="Postnom">
            <input type="text" name="prenom" required placeholder="Prénom">
        </div>

        <label>Sexe</label>
        <select name="sexe">
            <option value="M">Masculin</option>
            <option value="F">Féminin</option>
        </select>

        <label>Date de naissance</label>
        <input type="date" name="date_naiss">

        <label>Classe</label>
        <input type="text" name="classe" required placeholder="Ex: 1ère Primaire A">

        <label>Nom du Tuteur (Parent)</label>
        <input type="text" name="tuteur" placeholder="Nom du responsable">

        <label>Téléphone Tuteur</label>
        <input type="tel" name="tel" placeholder="081XXXXXXX">

        <button type="submit" name="btn_enregistrer" class="btn">Inscrire l'élève</button>
    </form>

    <a href="index.php" class="retour">← Retour à l'accueil</a>
</div>

</body>
</html>