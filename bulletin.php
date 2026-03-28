<?php
session_start();
if(!isset($_SESSION['admin_nom'])){
    header("Location: login.php"); // Si pas de session, on renvoie au login
    exit();
}
?>
<?php 
// 1. Connexion (Ton port 3307)
$host = "127.0.0.1"; $port = 3307; $dbname = "gestion_ecole_db"; $user = "root"; $pass = "";
try { $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8", $user, $pass); } catch(Exception $e) { die("Erreur"); }

// On vérifie qu'on a bien cliqué sur un élève
if(!isset($_GET['id'])) {
    die("Aucun élève sélectionné.");
}
$id_eleve = $_GET['id'];

// 2. Récupérer les infos de l'élève
$stmt_eleve = $pdo->prepare("SELECT * FROM eleves WHERE id_eleve = ?");
$stmt_eleve->execute([$id_eleve]);
$eleve = $stmt_eleve->fetch();

if(!$eleve) { die("Élève introuvable."); }

// 3. Récupérer les notes de cet élève
$stmt_notes = $pdo->prepare("SELECT * FROM notes WHERE id_eleve = ?");
$stmt_notes->execute([$id_eleve]);
$notes = $stmt_notes->fetchAll();

// Variables pour calculer le total
$total_obtenu = 0;
$total_max = 0;
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Bulletin - <?php echo $eleve['nom']; ?></title>
    <style>
        /* Style "Chic" et officiel pour le papier */
        body { font-family: 'Times New Roman', serif; background: #e9ecef; display: flex; justify-content: center; padding: 40px; margin: 0; }
        .bulletin { background: white; width: 750px; padding: 50px; border: 2px solid #2c3e50; box-shadow: 0 10px 20px rgba(0,0,0,0.1); }
        
        /* En-tête de l'école */
        .header { text-align: center; border-bottom: 2px solid #2c3e50; padding-bottom: 15px; margin-bottom: 30px; }
        .header h1 { margin: 0; color: #2c3e50; font-size: 32px; text-transform: uppercase; letter-spacing: 2px; }
        .header p { margin: 5px 0; font-style: italic; color: #7f8c8d; }
        
        /* Infos de l'élève */
        .info-eleve { margin-bottom: 30px; font-size: 16px; border: 1px solid #ddd; padding: 15px; background: #f9f9f9; }
        .info-eleve p { margin: 5px 0; }
        
        /* Tableau des points */
        table { width: 100%; border-collapse: collapse; margin-bottom: 30px; font-size: 15px; }
        th, td { border: 1px solid #34495e; padding: 12px; text-align: center; }
        th { background-color: #ecf0f1; text-transform: uppercase; font-size: 13px; letter-spacing: 1px; }
        
        /* Résultats finaux */
        .resultats { border-top: 2px solid #2c3e50; padding-top: 20px; text-align: right; font-size: 18px; line-height: 1.5; }
        .decision-success { color: #27ae60; font-weight: bold; }
        .decision-fail { color: #e74c3c; font-weight: bold; }
        
        /* Signatures */
        .signatures { margin-top: 50px; display: flex; justify-content: space-between; font-style: italic; }
        .signatures div { width: 40%; text-align: center; border-top: 1px dashed #333; padding-top: 10px; }

        /* Bouton d'impression & Retour */
        .btn-print { background: #2980b9; color: white; padding: 12px 20px; text-decoration: none; border-radius: 5px; font-family: sans-serif; cursor: pointer; border: none; font-weight: bold; margin-bottom: 20px; display: inline-block; }
        .btn-back { background: #7f8c8d; color: white; padding: 12px 20px; text-decoration: none; border-radius: 5px; font-family: sans-serif; cursor: pointer; border: none; font-weight: bold; margin-bottom: 20px; display: inline-block; margin-right: 10px; }
        
        /* Cacher les boutons pendant l'impression PDF */
        @media print {
            .btn-print, .btn-back { display: none; }
            body { background: white; padding: 0; }
            .bulletin { box-shadow: none; border: none; width: 100%; padding: 0; }
        }
    </style>
</head>
<body>

<div>
    <a href="liste_eleve.php" class="btn-back">← Retour à la liste</a>
    <button onclick="window.print()" class="btn-print">🖨️ Imprimer ce Bulletin</button>

    <div class="bulletin">
        <div class="header">
            <h1>Agn School</h1>
            <p>Rapport d'Évaluation Scolaire - Année 2025-2026</p>
        </div>

        <div class="info-eleve">
            <p><strong>Nom & Postnom :</strong> <?php echo strtoupper($eleve['nom'] . " " . $eleve['postnom']); ?></p>
            <p><strong>Prénom :</strong> <?php echo ucfirst($eleve['prenom']); ?></p>
            <p><strong>Classe :</strong> <?php echo strtoupper($eleve['classe']); ?></p>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Matière</th>
                    <th>Période</th>
                    <th>Note Obtenue</th>
                    <th>Maximum</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($notes as $n): ?>
                <tr>
                    <td><?php echo $n['matiere']; ?></td>
                    <td><?php echo $n['periode']; ?></td>
                    <td><strong><?php echo $n['note_obtenue']; ?></strong></td>
                    <td><?php echo $n['note_maximale']; ?></td>
                </tr>
                <?php 
                    // Calcul du cumul au fur et à mesure
                    $total_obtenu += $n['note_obtenue']; 
                    $total_max += $n['note_maximale']; 
                ?>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="resultats">
            <?php if($total_max > 0): 
                // Calcul du pourcentage
                $pourcentage = ($total_obtenu / $total_max) * 100;
                
                // Décision automatique avec des couleurs
                $decision = ($pourcentage >= 50) ? "<span class='decision-success'>PASSÉ</span>" : "<span class='decision-fail'>ÉCHEC</span>";
            ?>
                <p>Total des points : <strong><?php echo $total_obtenu; ?> / <?php echo $total_max; ?></strong></p>
                <p>Pourcentage : <strong><?php echo round($pourcentage, 2); ?> %</strong></p>
                <p>Décision du Jury : <strong><?php echo $decision; ?></strong></p>
            <?php else: ?>
                <p><em>Aucune note enregistrée pour cet élève.</em></p>
            <?php endif; ?>
        </div>
        
        <div class="signatures">
            <div><p>La Direction</p></div>
            <div><p>Les Parents / Tuteur</p></div>
        </div>
    </div>
</div>

</body>
</html>