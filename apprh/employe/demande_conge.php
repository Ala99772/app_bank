<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'employe') {
    header("Location: ../forms/login.php?role=employe");
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Demande de congé</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <h2>Faire une demande de congé</h2>

    <form action="demande_conge_traitement.php" method="POST">
        <label for="type">Type de congé :</label>
        <select name="type" required>
            <option value="Annuel">Annuel</option>
            <option value="Maladie">Maladie</option>
            <option value="Exceptionnel">Exceptionnel</option>
        </select><br>

        <label for="date_debut">Date début :</label>
        <input type="date" name="date_debut" required><br>

        <label for="date_fin">Date fin :</label>
        <input type="date" name="date_fin" required><br>

        <label for="motif">Motif :</label><br>
        <textarea name="motif" rows="4" cols="40" required></textarea><br>

        <button type="submit">Envoyer</button>
    </form>
</body>
</html>
