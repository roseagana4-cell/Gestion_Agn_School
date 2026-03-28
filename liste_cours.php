<?php
include('db.php'); // Assure-toi que ce fichier contient ta connexion PDO (port 3307)
if (session_status() === PHP_SESSION_NONE) { session_start(); }

// Sécurité : Redirection si non connecté
if(!isset($_SESSION['admin_nom'])){
    header("Location: login.php");
    exit();
}

// --- LOGIQUE D'AJOUT ---
if(isset($_POST['ajouter_cours'])){
    $nom = htmlspecialchars($_POST['nom_cours']);
    $max = intval($_POST['maxima']);
    $promo = htmlspecialchars($_POST['promotion']);

    try {
        $stmt = $pdo->prepare("INSERT INTO cours (nom_cours, maxima, promotion) VALUES (?, ?, ?)");
        $stmt->execute([$nom, $max, $promo]);
        $message = "Cours ajouté avec succès !";
    } catch (PDOException $e) {
        $erreur = "Erreur : " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Cours - Agn School</title>
    <style>
        :root { --primary: #2c3e50; --secondary: #27ae60; --light: #f4f7f6; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: var(--light); margin: 0; padding: 20px; color: #333; }
        .container { max-width: 900px; margin: auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        h2 { color: var(--primary); border-bottom: 2px solid var(--secondary); padding-bottom: 10px; }
        
        /* Style du Formulaire */
        .form-group { display: flex; gap: 10px; margin-bottom: 30px; flex-wrap: wrap; background: #f9f9f9; padding: 20px; border-radius: 8px; }
        input, select { padding: 10px; border: 1px solid #ddd; border-radius: 5px; flex: 1; min-width: 150px; }
        button { background: var(--secondary); color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; font-weight: bold; transition: 0.3s; }
        button:hover { background: #219150; }

        /* Style du Tableau */
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background: var(--primary); color: white; padding: 12px; text-align: left; }
        td { padding: 12px; border-bottom: 1px solid #eee; }
        tr:hover { background: #f1f1f1; }
        .badge { background: #e8f5e9; color: #2e7d32; padding: 4px 8px; border-radius: 4px; font-size: 0.85em; font-weight: bold; }
        
        .btn-back { display: inline-block; margin-top: 20px; text-decoration: none; color: var(--primary); font-weight: bold; }
        .alert { padding: 10px; border-radius: 5px; margin-bottom: 20px; }
        .success { background: #d4edda; color: #155724; }
    </style>
</head>
<body>

<div class="container">
    <h2>📚 Gestion de la Liste des Cours</h2>

    <?php if(isset($message)) echo "<div class='alert success'>$message</div>"; ?>

    <form method="POST" class="form-group">
        <input type="text" name="nom_cours" placeholder="Nom du cours (ex: Réseaux)" required>
        
        <select name="promotion" required>
            <option value="">-- Choisir Promotion --</option>
            <option value="1ère">1ère Année</option>
            <option value="2ème">2ème Année</option>
            <option value="3ème">3ème Année</option>
            <option value="4ème">4ème Année</option>
        </select>

        <input type="number" name="maxima" placeholder="Note Max (ex: 20)" required>
        <button type="submit" name="ajouter_cours">Ajouter au programme</button>
    </form>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Promotion</th>
                <th>Nom du Cours</th>
                <th>Note Max</th>
            </tr>
        </thead>
        <tbody>
    <?php
    $liste = $pdo->query("SELECT * FROM cours ORDER BY promotion ASC, nom_cours ASC");
    while($c = $liste->fetch()){
        echo "<tr>";
        echo "<td>#".$c['id_cours']."</td>";
        echo "<td><span class='badge'>".$c['promotion']."</span></td>";
        echo "<td>".$c['nom_cours']."</td>";
        echo "<td>/ ".$c['maxima']."</td>";
        echo "<td>
                <a href='modifier_cours.php?id=".$c['id_cours']."' style='color: #e67e22; text-decoration:none; font-weight:bold; margin-right:10px;'>Modifier</a>
                <a href='supprimer_cours.php?id=".$c['id_cours']."' style='color: #e74c3c; text-decoration:none; font-weight:bold;' onclick='return confirm(\"Voulez-vous vraiment supprimer ce cours ?\")'>Supprimer</a>
              </td>";
        
        echo "</tr>";
    }
    ?>
</tbody>
    </table>
    
    <a href="index.php" class="btn-back">← Retour au Tableau de Bord</a>
</div>

</body>
</html>