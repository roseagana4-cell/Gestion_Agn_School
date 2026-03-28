 <?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if(!isset($_SESSION['admin_nom'])){
    header("Location: login.php"); // Si pas de session, on retourne au login
    exit();
}
// 1. CONNEXION DIRECTE
$host = "127.0.0.1"; $port = 3307; $dbname = "gestion_ecole_db"; $user = "root"; $pass = "";
try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8", $user, $pass);
} catch(Exception $e) { die("Erreur : " . $e->getMessage()); }

// 2. CALCUL DES STATISTIQUES
// Somme totale encaissée
$total_query = $pdo->query("SELECT SUM(montant) as total FROM paiements");
$total_recette = $total_query->fetch()['total'] ?? 0;

// Nombre d'élèves inscrits
$eleves_query = $pdo->query("SELECT COUNT(*) as nb FROM eleves");
$nb_eleves = $eleves_query->fetch()['nb'];

// Derniers paiements effectués
$derniers_p = $pdo->query("SELECT p.*, e.nom, e.prenom FROM paiements p 
                           JOIN eleves e ON p.id_eleve = e.id_eleve 
                           ORDER BY p.date_paiement DESC LIMIT 5");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Rapports Financiers - Agn School</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f4f7f6; padding: 30px; }
        .container { max-width: 900px; margin: auto; }
        .stats-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 30px; }
        .stat-card { background: white; padding: 25px; border-radius: 15px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); text-align: center; }
        .stat-card h3 { margin: 0; color: #7f8c8d; font-size: 16px; text-transform: uppercase; }
        .stat-card p { margin: 10px 0 0; font-size: 32px; font-weight: bold; color: #2c3e50; }
        .total-money { color: #9b59b6 !important; }
        table { width: 100%; border-collapse: collapse; background: white; border-radius: 10px; overflow: hidden; }
        th, td { padding: 15px; border-bottom: 1px solid #eee; text-align: left; }
        th { background: #9b59b6; color: white; }
        .back-btn { display: inline-block; margin-bottom: 20px; text-decoration: none; color: #9b59b6; font-weight: bold; }
    </style>
</head>
<body>

<div class="container">
    <a href="index.php" class="back-btn">← Retour au Tableau de Bord</a>
    <h1>📊 Rapports et Statistiques</h1>

    <div class="stats-grid">
        <div class="stat-card">
            <h3>Total Encaissé</h3>
            <p class="total-money"><?php echo number_format($total_recette, 2); ?> USD</p>
        </div>
        <div class="stat-card">
            <h3>Élèves Inscrits</h3>
            <p><?php echo $nb_eleves; ?></p>
        </div>
    </div>

    <h3>Dernières Transactions</h3>
    <table>
        <thead>
            <tr>
                <th>Élève</th>
                <th>Montant</th>
                <th>Motif</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $derniers_p->fetch()): ?>
            <tr>
                <td><?php echo $row['nom'] . " " . $row['prenom']; ?></td>
                <td><strong style="color: #27ae60;"><?php echo $row['montant']; ?> $</strong></td>
                <td><?php echo $row['motif']; ?></td>
                <td><?php echo date('d/m/Y', strtotime($row['date_paiement'])); ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

</body>
</html>