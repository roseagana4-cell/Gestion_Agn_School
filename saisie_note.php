<?php
session_start();
if(!isset($_SESSION['admin_nom'])){
    header("Location: login.php"); // Si pas de session, on renvoie au login
    exit();
}
?>
<?php 
$host = "127.0.0.1"; $port = 3307; $dbname = "gestion_ecole_db"; $user = "root"; $pass = "";
try { $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8", $user, $pass); } catch(Exception $e) { die("Erreur"); }

$eleves = $pdo->query("SELECT id_eleve, nom, prenom FROM eleves")->fetchAll();

// On vérifie si le formulaire est envoyé AVANT de lire les données
if(isset($_POST['enregistrer'])){
    $id_eleve = $_POST['id_eleve'];
    $matiere = $_POST['matiere'];
    $note = $_POST['note'];
    $max = $_POST['max'];
    $periode = $_POST['periode']; // Maintenant cette clé existera !

    $sql = "INSERT INTO notes (id_eleve, matiere, note_obtenue, note_maximale, periode) VALUES (?, ?, ?, ?, ?)";
    $pdo->prepare($sql)->execute([$id_eleve, $matiere, $note, $max, $periode]);
    echo "<script>alert('Note enregistrée avec succès !');</script>";
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Saisie des Points</title>
    <style>
        body { font-family: sans-serif; background: #f4f7f6; display: flex; justify-content: center; padding-top: 50px; }
        .box { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); width: 400px; }
        input, select { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        .btn { background: #27ae60; color: white; border: none; padding: 12px; width: 100%; cursor: pointer; border-radius: 5px; font-weight: bold; }
    </style>
</head>
<body>
    <div class="box">
        <h3>Saisie des Points</h3>
        <form method="POST">
            <select name="id_eleve" required>
                <?php foreach($eleves as $e): ?>
                    <option value="<?= $e['id_eleve'] ?>"><?= $e['nom'] ?> <?= $e['prenom'] ?></option>
                <?php endforeach; ?>
            </select>
            <input type="text" name="matiere" placeholder="Matière (Ex: Algorithme)" required>
            <input type="number" name="note" placeholder="Note obtenue" required>
            <input type="number" name="max" placeholder="Sur combien ? (Ex: 20)" required>
            
            <select name="periode" required>
                <option value="1er Trimestre">1er Trimestre</option>
                <option value="2ème Trimestre">2ème Trimestre</option>
                <option value="3ème Trimestre">3ème Trimestre</option>
            </select>

            <button type="submit" name="enregistrer" class="btn">Enregistrer</button>
            <a href="index.php" style="display:block; text-align:center; margin-top:10px; color:#7f8c8d; text-decoration:none;">Retour</a>
        </form>
    </div>
</body>
</html>