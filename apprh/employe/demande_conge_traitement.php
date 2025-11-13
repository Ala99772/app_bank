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

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header("Location: ../php/login.php");
    exit();
}

// Récupération des données du formulaire
$user_id = $_SESSION['user_id'];
$type = $_POST['type'];
$date_debut = $_POST['date_debut'];
$date_fin = $_POST['date_fin'];
$motif = $_POST['motif'];

try {
    // Préparation et exécution de la requête d'insertion
    $stmt = $pdo->prepare("INSERT INTO demandes_conges (user_id, type_conge, date_debut, date_fin, motif) 
                           VALUES (:user_id, :type, :date_debut, :date_fin, :motif)");
    $stmt->execute([
        ':user_id' => $user_id,
        ':type' => $type,
        ':date_debut' => $date_debut,
        ':date_fin' => $date_fin,
        ':motif' => $motif
    ]);

    echo "<p>Demande envoyée avec succès !</p>";
    echo "<a href='dashboard.php'>Retour au tableau de bord</a>";

} catch (PDOException $e) {
    echo "Erreur lors de l'envoi de la demande : " . $e->getMessage();
}
?>
