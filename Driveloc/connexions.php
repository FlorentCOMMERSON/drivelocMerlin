<?php
require_once "db.php";
session_start();

if (isset($_SESSION['role'])) {
    if ($_SESSION['role'] == 2) {
        header("Location: admin.php");
        exit;
    } elseif ($_SESSION['role'] == 3) {
        header("Location: espaceproprio.php");
        exit;
    } else {
        header("Location: espace_client.php");
        exit;
    }
}

$message = "";

if (isset($_POST['email']) && isset($_POST['mot_de_passe'])) {

    $mail = trim($_POST['email']);
    $mdp = $_POST['mot_de_passe'];

    // Chercher l'utilisateur
    $sql = "SELECT * FROM utilisateur WHERE email = :mail";
    $stmt = $dbh->prepare($sql);

    $stmt->execute([
        'mail' => $mail
    ]);

    $utilisateur = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($utilisateur) {

        // Vérifie si le compte est désactivé
        if ($utilisateur['actif'] == 0) {

            $message = "Votre compte est désactivé. Veuillez contacter l'administrateur.";

        } elseif (password_verify($mdp, $utilisateur['mot_de_passe'])) {

            $_SESSION['id'] = $utilisateur['id'];
            $_SESSION['nom'] = $utilisateur['nom'];
            $_SESSION['role'] = $utilisateur['role'];

            if ($utilisateur['role'] == 2) {
                header("Location: admin.php");
                exit;
            } elseif ($utilisateur['role'] == 3) {
                header("Location: espaceproprio.php");
                exit;
            } else {
                header("Location: espace_client.php");
                exit;
            }

        } else {

            $message = "Mot de passe incorrect";

        }

    } else {

        $message = "Aucun compte trouvé avec cet email";

    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - DriveLoc</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="main.css">
    <link rel="stylesheet" href="connexions.css">
</head>

<body>

<div class="container">
    <div class="login-box">

        <h2 class="text-center mb-4 fw-bold">Connexion</h2>

        <?php if ($message != ""): ?>
            <div class="alert alert-danger text-center">
                <?= htmlspecialchars($message) ?>
            </div>
        <?php endif; ?>

        <form method="POST">

            <div class="mb-3">
                <label class="form-label">Adresse mail</label>
                <input type="email" class="form-control" name="email" required>
            </div>

            <div class="mb-4">
                <label class="form-label">Mot de passe</label>
                <input type="password" class="form-control" name="mot_de_passe" required>
            </div>

            <button type="submit" class="btn btn-custom w-100">
                Connexion
            </button>

            <div class="text-center mt-3">
                <a href="index.php" class="btn btn-custom w-100">
                    ← Retour à l’accueil
                </a>
            </div>

        </form>

        <div class="text-center mt-3">
            <a href="inscription.php">Créer un compte</a>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

