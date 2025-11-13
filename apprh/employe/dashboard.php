<?php
session_start();

// Vérification que l'utilisateur est connecté
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'employe') {
    header("Location: ../php/login.php?role=employe");
    exit();
}

$prenom = $_SESSION['prenom'];
$nom = $_SESSION['nom'];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Employé</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <h1>Bienvenue <?php echo $prenom . " " . $nom; ?> 👨‍💼</h1>
    <h2>Espace Employé</h2>

    <ul>
        <li><a href="demande_conge.php">Faire une demande de congé</a></li>
        <li><a href="voir_conges.php">Voir mes demandes</a></li>
        <li><a href="bulletins.php">Consulter mes bulletins de salaire</a></li>
        <li><a href="../index.html">Se déconnecter</a></li>
    </ul>
</body>
</html>
