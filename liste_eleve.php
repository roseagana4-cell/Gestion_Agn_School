<?php
session_start();
if(!isset($_SESSION['admin_nom'])){
    header("Location: login.php"); // Si pas de session, on renvoie au login
    exit();
}
?>
<?php 
// 1. CONNEXION (Port 3307 pour ton XAMPP)
$host = "127.0.0.1"; $port = 3307; $dbname = "gestion_ecole_db"; $user = "root"; $pass = "";
try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8", $user, $pass);
} catch(Exception $e) { 
    die("Erreur de connexion : " . $e->getMessage()); 
}

// 2. RÉCUPÉRATION DES ÉLÈVES
$stmt = $pdo->query("SELECT * FROM eleves ORDER BY id_eleve DESC");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des Élèves - Agn School</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, sans-serif; background-color: #f4f7f6; margin: 0; padding: 20px; }
        .container { max-width: 1100px; margin: auto; background: white; padding: 25px; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        h2 { color: #2c3e50; text-align: center; border-bottom: 2px solid #1abc9c; padding-bottom: 15px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; border: 1px solid #eee; text-align: left; }
        th { background-color: #34495e; color: white; text-transform: uppercase; font-size: 13px; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        .btn-accueil { display: inline-block; margin-bottom: 20px; padding: 10px 20px; background: #3498db; color: white; text-decoration: none; border-radius: 5px; font-weight: bold; }
        .btn-modif { color: #3498db; text-decoration: none; font-weight: bold; border: 1px solid #3498db; padding: 5px 10px; border-radius: 4px; }
        .btn-modif:hover { background: #3498db; color: white; }
    </style>
</head>
<body>

<div class="container">
    <a href="index.php" class="btn-accueil">← Retour à l'accueil</a>
    <h2>Tableau des Élèves Inscrits</h2>

    <table>
        <thead>
            <tr>
                <th>Nom</th>
                <th>Postnom</th>
                <th>Prénom</th>
                <th>Sexe</th>
                <th>Classe</th>
                <th>Téléphone</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $stmt->fetch()): ?>
            <tr>
                <td><?php echo $row['nom']; ?></td>
                <td><?php echo $row['postnom']; ?></td>
                <td><?php echo $row['prenom']; ?></td>
                <td><?php echo $row['sexe']; ?></td>
                <td><?php echo $row['classe']; ?></td>
                <td><?php echo $row['telephone_tuteur']; ?></td>
                <td>
                    <a href="modifier_eleve.php?id=<?php echo $row['id_eleve']; ?>" class="btn-modif">Modifier</a>
                    <a href="bulletin.php?id=<?php echo $row['id_eleve']; ?>" 
       style="color: #9b59b6; text-decoration: none; font-weight: bold; margin-left: 10px; border: 1px solid #9b59b6; padding: 5px 10px; border-radius: 4px;">
       Bulletin
    </a>
                    <a href="supprimer_eleve.php?id=<?php echo $row['id_eleve']; ?>"
       onclick="return confirm('Voulez-vous vraiment supprimer cet élève ?');" 
       style="color: #e74c3c; text-decoration: none; font-weight: bold; margin-left: 10px; border: 1px solid #e74c3c; padding: 5px 10px; border-radius: 4px;">
       Supprimer
    </a>

                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    <?php if($stmt->rowCount() == 0): ?>
        <p style="text-align:center; color: #7f8c8d; margin-top: 20px;">Aucun élève inscrit pour le moment.</p>
    <?php endif; ?>
</div> 
</body>
</html>