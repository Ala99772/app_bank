<?php
session_start();

// Vérifie que l'utilisateur est un responsable
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'responsable') {
    header("Location: ../php/login.php?role=responsable");
    exit();
}

// Connexion à la base de données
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

// Récupérer la liste des employés
$stmt = $pdo->prepare("SELECT id, nom, prenom, email, role FROM users WHERE role = 'employe'");
$stmt->execute();
$employes = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des Employés</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <h1>Liste des Employés</h1>
    <table>
        <thead>
            <tr>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Email</th>
                <th>Rôle</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($employes as $employe): ?>
            <tr>
                <td><?php echo htmlspecialchars($employe['nom']); ?></td>
                <td><?php echo htmlspecialchars($employe['prenom']); ?></td>
                <td><?php echo htmlspecialchars($employe['email']); ?></td>
                <td><?php echo htmlspecialchars($employe['role']); ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <!-- Bouton Retour vers le Dashboard Responsable -->
    <br><br>
    <a href="dashboard.php">
        <button type="button">Retour au Dashboard</button>
    </a>
</body>
</html>
