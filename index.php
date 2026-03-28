<?php
session_start();
if(!isset($_SESSION['admin_nom'])){
    header("Location: login.php"); // Si pas de session, on renvoie au login
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil - Gestion Scolaire</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f4f7f6; margin: 0; display: flex; justify-content: center; align-items: center; height: 100vh; }
        .dashboard { background: white; padding: 40px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); text-align: center; max-width: 600px; width: 90%; }
        h1 { color: #2c3e50; margin-bottom: 10px; font-size: 28px; }
        p { color: #7f8c8d; margin-bottom: 30px; border-bottom: 2px solid #eee; padding-bottom: 15px; }
        .menu-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .nav-card { text-decoration: none; padding: 25px; border-radius: 12px; color: white; transition: transform 0.3s; display: flex; flex-direction: column; align-items: center; font-weight: bold; }
        .nav-card:hover { transform: translateY(-5px); box-shadow: 0 5px 15px rgba(0,0,0,0.2); }
        .bg-blue { background-color: #3498db; }
        .bg-green { background-color: #1abc9c; }
        .bg-orange { background-color: #e67e22; }
        .bg-purple { background-color: #9b59b6; }
        .icon { font-size: 35px; margin-bottom: 10px; }
        .bg-cyan { background-color: #00bcd4; }
    </style>
</head>
<body>

<div class="dashboard">
    <h1>Agn School Management</h1>
    <p>Logiciel de Gestion des Frais et des Élèves</p>

    <div class="menu-grid">
        <a href="inscription.php" class="nav-card bg-blue">
            <span class="icon">👤</span>
            Nouvelle Inscription
        </a>

        <a href="liste_eleve.php" class="nav-card bg-green">
            <span class="icon">📋</span>
            Liste des Élèves
        </a>

        <a href="paiement.php" class="nav-card bg-orange">
            <span class="icon">💵</span>
            Perception Frais
        </a>

        <a href="rapport.php" class="nav-card bg-purple">
            <span class="icon">📈</span>
            Rapports Financiers
        </a>
        <a href="saisie_note.php" class="card" style="border-top: 5px solid #27ae60; text-decoration: none; color: inherit;">
    <div style="font-size: 40px;">📝</div>
    <h3>Gestion des Notes</h3>
    <p>Saisir les points par matière</p>
</a>
<a href="liste_cours.php" class="card cours-card">
    <div class="icon">📚</div> <span>Liste des Cours</span>
</a>
    </div>
</div>

</body>
</html>