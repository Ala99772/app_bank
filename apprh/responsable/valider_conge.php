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

// Récupérer toutes les demandes de congé en attente
$stmt = $pdo->prepare("SELECT d.id, u.nom, u.prenom, d.type_conge, d.date_debut, d.date_fin, d.motif, d.statut 
                       FROM demandes_conges d 
                       JOIN users u ON d.user_id = u.id 
                       WHERE d.statut = 'en attente'");
$stmt->execute();
$demandes_conge = $stmt->fetchAll();

// Gérer l'acceptation ou le refus d'une demande de congé
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $demande_id = $_POST['demande_id'];
    $statut = $_POST['statut'];

    // Mise à jour du statut de la demande de congé
    $updateStmt = $pdo->prepare("UPDATE demandes_conges SET statut = :statut WHERE id = :demande_id");
    $updateStmt->execute([
        ':statut' => $statut,
        ':demande_id' => $demande_id
    ]);

    echo "<p>Demande de congé mise à jour avec succès !</p>";
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Valider les Demandes de Congé</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <h1>Valider les Demandes de Congé</h1>
    <table>
        <thead>
            <tr>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Type de Congé</th>
                <th>Date Début</th>
                <th>Date Fin</th>
                <th>Motif</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($demandes_conge as $demande): ?>
            <tr>
                <td><?php echo htmlspecialchars($demande['nom']); ?></td>
                <td><?php echo htmlspecialchars($demande['prenom']); ?></td>
                <td><?php echo htmlspecialchars($demande['type_conge']); ?></td>
                <td><?php echo htmlspecialchars($demande['date_debut']); ?></td>
                <td><?php echo htmlspecialchars($demande['date_fin']); ?></td>
                <td><?php echo htmlspecialchars($demande['motif']); ?></td>
                <td>
                    <form action="valider_conge.php" method="POST">
                        <input type="hidden" name="demande_id" value="<?php echo $demande['id']; ?>">
                        <button type="submit" name="statut" value="accepté">Accepter</button>
                        <button type="submit" name="statut" value="refusé">Refuser</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
