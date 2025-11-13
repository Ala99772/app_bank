<?php
session_start();

// Vérifie que l'utilisateur est un responsable
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'responsable') {
    header("Location: ../php/login.php?role=responsable");
    exit();
}

$prenom = $_SESSION['prenom'];
$nom = $_SESSION['nom'];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Responsable RH</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <h1>Bonjour <?php echo $prenom . " " . $nom; ?> 🧑‍💼</h1>
    <h2>Espace Responsable RH</h2>

    <ul>
        <li><a href="valider_conge.php">Valider les demandes de congé</a></li>
        <li><a href="ajouter_bulletin.php">Gérer les bulletins de salaire</a></li>
        <li><a href="liste_employes.php">Voir la liste des employés</a></li>
        <li><a href="../index.html">Se déconnecter</a></li>
    </ul>
</body>
</html>
