<?php
// Récupère le rôle depuis l'URL
$role = isset($_GET['role']) ? $_GET['role'] : 'employe';
$titre = $role === 'responsable' ? 'Responsable RH' : 'Employé';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion - <?php echo $titre; ?></title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <h2>Connexion - <?php echo $titre; ?></h2>

    <form action="login_process.php" method="POST" class="form-box">
        <input type="hidden" name="role" value="<?php echo $role; ?>">

        <label for="email">Adresse e-mail :</label><br>
        <input type="email" name="email" id="email" required><br><br>

        <label for="password">Mot de passe :</label><br>
        <input type="password" name="password" id="password" required><br><br>

        <input type="submit" value="Se connecter" class="btn">
    </form>

    <p>Pas encore de compte ? <a href="signup.php?role=<?php echo $role; ?>">S'inscrire</a></p>


    <p><a href="../index.html">← Retour à l'accueil</a></p>
</body>
</html>
