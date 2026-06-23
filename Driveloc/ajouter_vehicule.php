<?php
session_start();
require_once "db.php";

/* =========================
   PROTECTION PROPRIÉTAIRE
========================= */

if (!isset($_SESSION['id']) || $_SESSION['role'] != 3) {
    header("Location: connexions.php");
    exit;
}

$message = "";

/* =========================
   TRAITEMENT FORMULAIRE
========================= */

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $titre = $_POST['titre'];
    $marque = $_POST['marque'];
    $modele = $_POST['modele'];
    $immatriculation = $_POST['immatriculation'];
    $categorie = $_POST['categorie'];
    $prix = $_POST['prix_par_jour'];
    $description = $_POST['description'];

    $imageName = null;

    /* IMAGE UPLOAD */
    if (!empty($_FILES['image']['name'])) {
        $imageName = time() . "_" . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "Image/" . $imageName);
    }

    /* INSERT BDD */
    $sql = "INSERT INTO vehicule
    (titre, marque, modele, immatriculation, categorie, prix_par_jour, description, disponible, date_creation, utilisateur_id, image)
    VALUES
    (:titre, :marque, :modele, :immatriculation, :categorie, :prix, :description, 1, NOW(), :user_id, :image)";

    $stmt = $dbh->prepare($sql);

    $stmt->execute([
        'titre' => $titre,
        'marque' => $marque,
        'modele' => $modele,
        'immatriculation' => $immatriculation,
        'categorie' => $categorie,
        'prix' => $prix,
        'description' => $description,
        'user_id' => $_SESSION['id'],
        'image' => $imageName
    ]);

    header("Location: espaceproprio.php?success=vehicule_added");
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un véhicule</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container my-5">

    <div class="card shadow p-4">

        <h2 class="mb-4"> Ajouter un véhicule</h2>

        <?php if ($message): ?>
            <div class="alert alert-success">
                <?= $message ?>
            </div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">

            <div class="mb-3">
                <label>Titre</label>
                <input type="text" name="titre" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Marque</label>
                <input type="text" name="marque" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Modèle</label>
                <input type="text" name="modele" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Immatriculation</label>
                <input type="text" name="immatriculation" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Catégorie</label>
                <select name="categorie" class="form-control" required>
                    <option value="voiture">Voiture</option>
                    <option value="velo">Vélo</option>
                    <option value="utilitaire">Utilitaire</option>
                    <option value="electrique">Électrique</option>
                </select>
            </div>

            <div class="mb-3">
                <label>Prix par jour (€)</label>
                <input type="number" name="prix_par_jour" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Description</label>
                <textarea name="description" class="form-control" rows="4"></textarea>
            </div>

            <div class="mb-3">
                <label>Image</label>
                <input type="file" name="image" class="form-control">
            </div>

            <button type="submit" class="btn btn-dark w-100">
                Ajouter le véhicule
            </button>

            <a href="espaceproprio.php" class="btn btn-secondary w-100 mt-2">
                Retour
            </a>

        </form>

    </div>

</div>

</body>
</html>