<?php
session_start();

// Connexion directe à la base de données avec PDO
$host = 'localhost';
$dbname = 'rh_app';
$username = 'root';
$password_db = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password_db);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

// Récupération des données du formulaire
$email = $_POST['email'];
$password = $_POST['password'];
$role = $_POST['role']; // 'employe' ou 'responsable'

try {
    // Préparation de la requête
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email AND role = :role");
    $stmt->execute([
        ':email' => $email,
        ':role' => $role
    ]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['mot_de_passe'])) {
        // Connexion réussie
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['nom'] = $user['nom'];
        $_SESSION['prenom'] = $user['prenom'];

        // Redirection selon le rôle
        if ($role === 'responsable') {
            header("Location: ../responsable/dashboard.php");
        } else {
            header("Location: ../employe/dashboard.php");
        }
        exit();
    } else {
        // Échec
        echo "<p>Identifiants incorrects ou rôle invalide.</p>";
        echo "<p><a href='../login.php'>Retour à la connexion</a></p>";
    }
} catch (PDOException $e) {
    echo "Erreur : " . $e->getMessage();
}
?>
