<?php
session_start();

// Vérification que l'utilisateur est un responsable RH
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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupérer les données du formulaire
    $user_id = $_POST['user_id'];
    $mois = $_POST['mois'];
    $annee = $_POST['annee'];
    $montant = $_POST['montant'];
    $date_emission = date('Y-m-d'); // La date actuelle

    try {
        // Insérer le bulletin dans la base de données
        $stmt = $pdo->prepare("INSERT INTO bulletins (user_id, mois, annee, montant, date_emission) 
                               VALUES (:user_id, :mois, :annee, :montant, :date_emission)");
        $stmt->execute([
            ':user_id' => $user_id,
            ':mois' => $mois,
            ':annee' => $annee,
            ':montant' => $montant,
            ':date_emission' => $date_emission
        ]);
        
        echo "<p>Bulletin de salaire ajouté avec succès !</p>";
    } catch (PDOException $e) {
        echo "Erreur lors de l'ajout du bulletin : " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un bulletin de salaire</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <h2>Ajouter un bulletin de salaire</h2>
    <form action="ajouter_bulletin.php" method="POST">
        <label for="user_id">ID de l'employé :</label>
        <input type="text" name="user_id" required><br>

        <label for="mois">Mois :</label>
        <input type="number" name="mois" min="1" max="12" required><br>

        <label for="annee">Année :</label>
        <input type="number" name="annee" required><br>

        <label for="montant">Montant :</label>
        <input type="number" name="montant" required><br>

        <button type="submit">Ajouter Bulletin</button>
    </form>

    <!-- Bouton Retour vers le Dashboard Responsable -->
    <br><br>
    <a href="dashboard.php">
        <button type="button">Retour au Dashboard</button>
    </a>
</body>
</html>
