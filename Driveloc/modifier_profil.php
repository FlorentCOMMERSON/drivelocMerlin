<?php
session_start();
require_once "db.php";

if (!isset($_SESSION['id'])) {
    header("Location: connexions.php");
    exit;
}

$stmt = $dbh->prepare("SELECT * FROM utilisateur WHERE id = :id");
$stmt->execute(['id' => $_SESSION['id']]);
$utilisateur = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$utilisateur) {
    session_destroy();
    header("Location: connexions.php");
    exit;
}

if (isset($_POST['update_profil'])) {

    $update = $dbh->prepare("
        UPDATE utilisateur
        SET nom = :nom,
            prenom = :prenom,
            email = :email,
            telephone = :telephone
        WHERE id = :id
    ");

    $update->execute([
        'nom' => $_POST['nom'],
        'prenom' => $_POST['prenom'],
        'email' => $_POST['email'],
        'telephone' => $_POST['telephone'],
        'id' => $_SESSION['id']
    ]);

    header("Location: espace_client.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier profil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container my-5">

    <div class="card shadow-lg">

        <div class="card-header bg-dark text-white text-center">
            <h3>Modifier mon profil</h3>
        </div>

        <div class="card-body">

            <form method="POST">

                <input class="form-control mb-2" name="nom"
                    value="<?= htmlspecialchars($utilisateur['nom']) ?>" required>

                <input class="form-control mb-2" name="prenom"
                    value="<?= htmlspecialchars($utilisateur['prenom']) ?>" required>

                <input class="form-control mb-2" name="email"
                    value="<?= htmlspecialchars($utilisateur['email']) ?>" required>

                <input class="form-control mb-2" name="telephone"
                    value="<?= htmlspecialchars($utilisateur['telephone']) ?>" required>

                <button class="btn btn-success w-100" name="update_profil">
                    Enregistrer
                </button>

                <a href="espace_client.php" class="btn btn-secondary w-100 mt-2">
                    Retour
                </a>

            </form>

        </div>
    </div>

</div>

</body>
</html>