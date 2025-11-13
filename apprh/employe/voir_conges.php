<?php
session_start();

// Connexion directe à la base de données avec PDO
$host = 'localhost';
$dbname = 'rh_app';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

// Vérifier que l'utilisateur est connecté
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'employe') {
    header("Location: ../php/login.php?role=employe");
    exit();
}

$user_id = $_SESSION['user_id'];

// Récupérer les demandes de congé de l'utilisateur
try {
    $stmt = $pdo->prepare("SELECT * FROM demandes_conges WHERE user_id = :user_id ORDER BY date_debut DESC");
    $stmt->execute([':user_id' => $user_id]);
    $demandes = $stmt->fetchAll();
} catch (PDOException $e) {
    die("Erreur lors de la récupération des demandes : " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mes demandes de congé</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <h2>Mes demandes de congé</h2>
    <a href="dashboard.php">⬅ Retour au dashboard</a>

    <?php if (count($demandes) > 0): ?>
        <table border="1" cellpadding="8" cellspacing="0">
            <thead>
                <tr>
                    <th>Type</th>
                    <th>Date début</th>
                    <th>Date fin</th>
                    <th>Motif</th>
                    <th>Statut</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($demandes as $demande): ?>
                    <tr>
                        <td><?= htmlspecialchars($demande['type_conge']) ?></td>
                        <td><?= htmlspecialchars($demande['date_debut']) ?></td>
                        <td><?= htmlspecialchars($demande['date_fin']) ?></td>
                        <td><?= htmlspecialchars($demande['motif']) ?></td>
                        <td><?= htmlspecialchars($demande['statut']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>Vous n'avez soumis aucune demande de congé.</p>
    <?php endif; ?>
</body>
</html>
