<?php
// Récupère le rôle depuis l'URL
$role = isset($_GET['role']) ? $_GET['role'] : 'employe';
$titre = $role === 'responsable' ? 'Responsable RH' : 'Employé';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription - <?php echo $titre; ?></title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <h2>Inscription - <?php echo $titre; ?></h2>

    <form action="signupprocess.php" method="POST" class="form-box">
    <input type="hidden" name="role" value="<?php echo $role; ?>">

        <label for="nom">Nom :</label><br>
        <input type="text" name="nom" id="nom" required><br><br>

        <label for="prenom">Prénom :</label><br>
        <input type="text" name="prenom" id="prenom" required><br><br>

        <label for="email">Adresse e-mail :</label><br>
        <input type="email" name="email" id="email" required><br><br>

        <label for="mot_de_passe">Mot de passe :</label><br>
        <input type="password" name="mot_de_passe" id="mot_de_passe" required><br><br>

        <label for="confirm_mot_de_passe">Confirmer le mot de passe :</label><br>
        <input type="password" name="confirm_mot_de_passe" id="confirm_mot_de_passe" required><br><br>

        <input type="submit" value="S'inscrire" class="btn">
    </form>

    <p><a href="../index.html">← Retour à l'accueil</a></p>
</body>
</html>
