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

// Vérification que l'utilisateur est connecté
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'employe') {
    header("Location: ../php/login.php?role=employe");
    exit();
}

$user_id = $_SESSION['user_id'];

// Récupération des bulletins de salaire
try {
    $stmt = $pdo->prepare("SELECT * FROM bulletins WHERE user_id = :user_id ORDER BY annee DESC, mois DESC");
    $stmt->execute([':user_id' => $user_id]);
    $bulletins = $stmt->fetchAll();
} catch (PDOException $e) {
    die("Erreur lors de la récupération des bulletins : " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mes bulletins de salaire</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <h2>Mes bulletins de salaire</h2>
    <a href="dashboard.php">⬅ Retour au dashboard</a>

    <?php if (count($bulletins) > 0): ?>
        <table border="1" cellpadding="8" cellspacing="0">
            <thead>
                <tr>
                    <th>Mois</th>
                    <th>Année</th>
                    <th>Montant</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($bulletins as $bulletin): ?>
                    <tr>
                        <td><?= htmlspecialchars($bulletin['mois']) ?></td>
                        <td><?= htmlspecialchars($bulletin['annee']) ?></td>
                        <td><?= htmlspecialchars($bulletin['montant']) ?> TND</td>
                        <td>
                            <?php if (!empty($bulletin['fichier_pdf'])): ?>
                                <a href="../uploads/<?= htmlspecialchars($bulletin['fichier_pdf']) ?>" target="_blank">Télécharger</a>
                            <?php else: ?>
                                Non disponible
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>Vous n'avez aucun bulletin de salaire enregistré.</p>
    <?php endif; ?>
</body>
</html>
