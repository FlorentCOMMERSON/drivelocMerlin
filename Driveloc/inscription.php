<?php
require_once "db.php";

$message = "";

if (
    isset($_POST['nom']) &&
    isset($_POST['prenom']) &&
    isset($_POST['telephone']) &&
    isset($_POST['email']) &&
    isset($_POST['mot_de_passe']) &&
    isset($_POST['role'])
) {

    $mdp_hash = password_hash($_POST['mot_de_passe'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO utilisateur 
            (nom, prenom, telephone, email, mot_de_passe, role)
            VALUES 
            (:nom, :prenom, :telephone, :email, :mot_de_passe, :role)";

    $requete = $dbh->prepare($sql);

    $requete->execute([
        'nom' => $_POST['nom'],
        'prenom' => $_POST['prenom'],
        'telephone' => $_POST['telephone'],
        'email' => $_POST['email'],
        'mot_de_passe' => $mdp_hash,
        'role' => $_POST['role']
    ]);

    $message = "Compte créé avec succès !";
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="connexions.css">
</head>

<body>

<div class="container">

    <div class="login-box">

        <h2 class="text-center mb-4 fw-bold">
            Créer un compte
        </h2>

        <?php if ($message): ?>
            <div class="alert alert-success text-center">
                <?= $message ?>
            </div>
        <?php endif; ?>

        <form method="post">

            <div class="mb-3">
                <label>Nom</label>
                <input type="text" name="nom" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Prénom</label>
                <input type="text" name="prenom" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Téléphone</label>
                <input type="text" name="telephone" class="form-control" required>
            </div>

            <!-- 🔥 AJOUT ROLE -->
            <div class="mb-3">
                <label>Type de compte</label>
                <select name="role" class="form-control" required>
                    <option value="1">Client</option>
                    <option value="3">Propriétaire</option>
                </select>
            </div>

            <div class="mb-4">
                <label>Mot de passe</label>
                <input type="password" name="mot_de_passe" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-dark w-100">
                Créer le compte
            </button>

        </form>

        <div class="text-center mt-3">
            <a href="connexions.php">Déjà un compte ? Connexion</a>
        </div>

    </div>

</div>

</body>
</html>