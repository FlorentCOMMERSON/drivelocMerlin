<?php
session_start();
require_once "db.php";

if (!isset($_SESSION['id']) || $_SESSION['role'] != 3) {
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

if (isset($_GET['delete'])) {

    $idVehicule = (int) $_GET['delete'];

    $check = $dbh->prepare("
        SELECT id FROM vehicule
        WHERE id = :id AND utilisateur_id = :user
    ");

    $check->execute([
        'id' => $idVehicule,
        'user' => $_SESSION['id']
    ]);

    if ($check->fetch()) {

        $dbh->beginTransaction();

        $dbh->prepare("DELETE FROM reservation WHERE id_vehicule = :id")
            ->execute(['id' => $idVehicule]);

        $dbh->prepare("DELETE FROM vehicule WHERE id = :id")
            ->execute(['id' => $idVehicule]);

        $dbh->commit();
    }

    header("Location: espaceproprio.php");
    exit;
}

if (isset($_POST['update_vehicule'])) {

    $id = (int) $_POST['id'];

    $stmt = $dbh->prepare("
        SELECT * FROM vehicule
        WHERE id = :id AND utilisateur_id = :user
    ");

    $stmt->execute([
        'id' => $id,
        'user' => $_SESSION['id']
    ]);

    $veh = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($veh) {

        $image = $veh['image'];

        if (!empty($_FILES['image']['name'])) {
            $image = time() . "_" . basename($_FILES['image']['name']);
            move_uploaded_file($_FILES['image']['tmp_name'], "Image/" . $image);
        }

        $update = $dbh->prepare("
            UPDATE vehicule SET
                titre = :titre,
                marque = :marque,
                modele = :modele,
                prix_par_jour = :prix,
                immatriculation = :immatriculation,
                categorie = :categorie,
                description = :description,
                image = :image
            WHERE id = :id
        ");

        $update->execute([
            'titre' => $_POST['titre'],
            'marque' => $_POST['marque'],
            'modele' => $_POST['modele'],
            'prix' => $_POST['prix_par_jour'],
            'immatriculation' => $_POST['immatriculation'],
            'categorie' => $_POST['categorie'],
            'description' => $_POST['description'],
            'image' => $image,
            'id' => $id
        ]);

        header("Location: espaceproprio.php");
        exit;
    }
}

$vehiculeEdit = null;

if (isset($_GET['edit'])) {

    $stmt = $dbh->prepare("
        SELECT * FROM vehicule
        WHERE id = :id AND utilisateur_id = :user
    ");

    $stmt->execute([
        'id' => (int) $_GET['edit'],
        'user' => $_SESSION['id']
    ]);

    $vehiculeEdit = $stmt->fetch(PDO::FETCH_ASSOC);
}

$stmt = $dbh->prepare("
    SELECT * FROM vehicule
    WHERE utilisateur_id = :id
    ORDER BY date_creation DESC
");

$stmt->execute(['id' => $_SESSION['id']]);
$vehicules = $stmt->fetchAll(PDO::FETCH_ASSOC);

$stmt = $dbh->prepare("
    SELECT r.*, v.titre, v.image,
           u.nom, u.prenom
    FROM reservation r
    JOIN vehicule v ON r.id_vehicule = v.id
    JOIN utilisateur u ON r.id_utilisateur = u.id
    WHERE v.utilisateur_id = :id
    ORDER BY r.date_debut DESC
");

$stmt->execute(['id' => $_SESSION['id']]);
$reservations = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Espace Propriétaire - DriveLoc</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="espaceclient.css">
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark navbar-custom py-4">
    <div class="container">

        <a class="navbar-brand" href="index.php">
            <img src="Image/logo.png" width="90">
        </a>

        <div class="collapse navbar-collapse">
            <ul class="navbar-nav ms-auto fs-5">
                <li class="nav-item"><a class="nav-link" href="index.php">Accueil</a></li>
                <li class="nav-item"><a class="nav-link" href="location.php">Nos Locations</a></li>
                <li class="nav-item"><a class="nav-link" href="deconnexions.php">Déconnexion</a></li>
            </ul>
        </div>

    </div>
</nav>

<div class="container my-5">

<div class="card shadow-lg border-0">

<div class="card-header bg-dark text-white text-center py-4">
    <h2>Mon espace propriétaire</h2>
    <p>Bienvenue <?= htmlspecialchars($utilisateur['prenom']) ?></p>
</div>

<div class="card-body p-4">

<?php if ($vehiculeEdit): ?>
<div class="alert alert-warning">

<h5>Modifier le véhicule</h5>

<form method="POST" enctype="multipart/form-data">

<input type="hidden" name="id" value="<?= $vehiculeEdit['id'] ?>">

<input class="form-control mb-2" name="titre" value="<?= htmlspecialchars($vehiculeEdit['titre']) ?>">
<input class="form-control mb-2" name="marque" value="<?= htmlspecialchars($vehiculeEdit['marque']) ?>">
<input class="form-control mb-2" name="modele" value="<?= htmlspecialchars($vehiculeEdit['modele']) ?>">
<input class="form-control mb-2" name="immatriculation" value="<?= htmlspecialchars($vehiculeEdit['immatriculation']) ?>">
<input class="form-control mb-2" name="categorie" value="<?= htmlspecialchars($vehiculeEdit['categorie']) ?>">

<textarea class="form-control mb-2" name="description"><?= htmlspecialchars($vehiculeEdit['description']) ?></textarea>

<input class="form-control mb-2" name="prix_par_jour" value="<?= htmlspecialchars($vehiculeEdit['prix_par_jour']) ?>">

<input type="file" name="image" class="form-control mb-2">

<button class="btn btn-success" name="update_vehicule">Enregistrer</button>
<a href="espaceproprio.php" class="btn btn-secondary">Annuler</a>

</form>

</div>
<?php endif; ?>

<h5>Informations personnelles</h5>

<p><strong>Nom :</strong> <?= htmlspecialchars($utilisateur['nom']) ?></p>
<p><strong>Prénom :</strong> <?= htmlspecialchars($utilisateur['prenom']) ?></p>
<p><strong>Email :</strong> <?= htmlspecialchars($utilisateur['email']) ?></p>
<p><strong>Téléphone :</strong> <?= htmlspecialchars($utilisateur['telephone']) ?></p>

<hr>

<div class="row g-3 mb-4">

    <div class="col-md-4">
        <a href="ajouter_vehicule.php" class="btn btn-dark w-100">Ajouter véhicule</a>
    </div>

    <div class="col-md-4">
        <a href="modifier_profil.php" class="btn btn-outline-dark w-100">Modifier le Profil</a>
    </div>

    <div class="col-md-4">
        <a href="deconnexions.php" class="btn btn-danger w-100">Déconnexion</a>
    </div>

</div>

<div class="row g-3">

<?php foreach ($vehicules as $v): ?>
<div class="col-md-4">
    <div class="card">

        <img src="Image/<?= htmlspecialchars($v['image']) ?>" class="card-img-top">

        <div class="card-body">

            <h5><?= htmlspecialchars($v['titre']) ?></h5>
            <p><?= htmlspecialchars($v['marque']) ?> <?= htmlspecialchars($v['modele']) ?></p>
            <p><strong><?= $v['prix_par_jour'] ?> € / jour</strong></p>

            <a href="espaceproprio.php?edit=<?= $v['id'] ?>" class="btn btn-primary btn-sm">Modifier</a>
            <a href="espaceproprio.php?delete=<?= $v['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer ?')">Supprimer</a>

        </div>
    </div>
</div>
<?php endforeach; ?>

</div>

<hr class="my-5">

<h3>Réservations reçues</h3>

<div class="row g-3">

<?php foreach ($reservations as $r): ?>
<div class="col-md-4">
    <div class="card">

        <img src="Image/<?= htmlspecialchars($r['image']) ?>" class="card-img-top">

        <div class="card-body">

            <h5><?= htmlspecialchars($r['titre']) ?></h5>

            <p><?= htmlspecialchars($r['prenom'] . ' ' . $r['nom']) ?></p>

            <p><?= $r['date_debut'] ?> → <?= $r['date_fin'] ?></p>

            <span class="badge bg-primary"><?= htmlspecialchars($r['statut']) ?></span>

        </div>

    </div>
</div>
<?php endforeach; ?>

</div>

</div>
</div>
</div>

<footer class="bg-dark text-white mt-5 p-4">
  <div class="container d-flex justify-content-between flex-wrap">
    <div>
      <h4>Contact</h4>
      <ul class="list-unstyled">
        <li>39 Rue du Dr Babinski</li>
        <li>06 68 88 72 42</li>
        <li>Locdrive@gmail.com</li>
      </ul>
    </div>
    <div>
      <h4>Réseaux</h4>
      <a class="text-white d-block" href="#">Instagram</a>
      <a class="text-white d-block" href="#">Facebook</a>
      <a class="text-white d-block" href="#">Twitter</a>
    </div>
  </div>
  <p class="text-center mt-3 mb-0">© 2026 LocDrive</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>