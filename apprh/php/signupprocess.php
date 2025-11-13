<?php
// Connexion à la base de données
$servername = "localhost";
$username = "root"; // Adaptez selon votre configuration
$password = ""; // Adaptez selon votre configuration
$dbname = "rh_app"; // Remplacez par votre nom de base de données

// Créer la connexion
$conn = new mysqli($servername, $username, $password, $dbname);

// Vérifier la connexion
if ($conn->connect_error) {
    die("Connexion échouée: " . $conn->connect_error);
}

// Récupérer les données du formulaire
$nom = $_POST['nom'];
$prenom = $_POST['prenom'];
$email = $_POST['email'];
$mot_de_passe = $_POST['mot_de_passe'];
$confirm_mot_de_passe = $_POST['confirm_mot_de_passe'];
$role = $_POST['role'];

// Valider les mots de passe
if ($mot_de_passe !== $confirm_mot_de_passe) {
    echo "Les mots de passe ne correspondent pas.";
    exit();
}

// Hacher le mot de passe pour la sécurité
$mot_de_passe_hache = password_hash($mot_de_passe, PASSWORD_DEFAULT);

// Préparer la requête d'insertion
$sql = "INSERT INTO users (nom, prenom, email, mot_de_passe, role) VALUES (?, ?, ?, ?, ?)";

// Préparer la déclaration
$stmt = $conn->prepare($sql);
$stmt->bind_param("sssss", $nom, $prenom, $email, $mot_de_passe_hache, $role);

// Exécuter la requête
if ($stmt->execute()) {
    // Rediriger l'utilisateur vers la page de connexion après l'inscription
    header("Location: login.php?role=$role");
    exit();
} else {
    echo "Erreur : " . $stmt->error;
}

// Fermer la connexion
$stmt->close();
$conn->close();
?>
