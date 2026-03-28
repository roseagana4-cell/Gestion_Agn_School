<?php
session_start();
if(!isset($_SESSION['admin_nom'])){
    header("Location: login.php"); // Si pas de session, on renvoie au login
    exit();
}
?>
<?php 
$host = "127.0.0.1"; $port = 3307; $dbname = "gestion_ecole_db"; $user = "root"; $pass = "";
try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8", $user, $pass);
} catch(Exception $e) { die("Erreur : " . $e->getMessage()); }

$message = "";
if(isset($_POST['payer'])){
    $sql = "INSERT INTO paiements (id_eleve, montant, motif, date_paiement) VALUES (?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$_POST['id_eleve'], $_POST['montant'], $_POST['motif'], $_POST['date_p']]);
    $message = "<p style='color:green; font-weight:bold;'>✅ Paiement enregistré avec succès !</p>";
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Perception - Agn School</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f4f7f6; padding: 40px; }
        .card { background: white; max-width: 450px; margin: auto; padding: 30px; border-radius: 15px; box-shadow: 0 8px 20px rgba(0,0,0,0.1); border-top: 5px solid #e67e22; }
        h2 { text-align: center; color: #2c3e50; }
        input, select { width: 100%; padding: 12px; margin-top: 15px; border-radius: 6px; border: 1px solid #ddd; box-sizing: border-box; }
        .btn { background: #e67e22; color: white; border: none; padding: 15px; width: 100%; margin-top: 25px; border-radius: 6px; cursor: pointer; font-weight: bold; }
        .back { display: block; text-align: center; margin-top: 20px; color: #3498db; text-decoration: none; }
    </style>
</head>
<body>
    <div class="card">
        <h2>💵 Perception des Frais</h2>
        <?php echo $message; ?>
        <form method="POST">
            <select name="id_eleve" required>
                <option value="">-- Sélectionner l'élève --</option>
                <?php
                $res = $pdo->query("SELECT id_eleve, nom, prenom FROM eleves ORDER BY nom ASC");
                while($e = $res->fetch()){ echo "<option value='".$e['id_eleve']."'>".$e['nom']." ".$e['prenom']."</option>"; }
                ?>
            </select>
            <input type="number" name="montant" placeholder="Montant (USD)" required>
            <select name="motif">
                <option>Frais de Scolarité</option>
                <option>Frais d'Examen</option>
                <option>Autres Frais</option>
            </select>
            <input type="date" name="date_p" value="<?php echo date('Y-m-d'); ?>">
            <button type="submit" name="payer" class="btn">VALIDER LE PAIEMENT</button>
        </form>
        <a href="index.php" class="back">← Retour à l'accueil</a>
    </div>
</body>
</html>