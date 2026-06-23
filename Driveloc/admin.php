<?php
session_start();
require_once "db.php";

if (!isset($_SESSION['id']) || $_SESSION['role'] != 2) {
    header("Location: connexions.php");
    exit;
}

if (isset($_GET['disableUser'])) {

    $stmt = $dbh->prepare("
        UPDATE utilisateur
        SET actif = 0
        WHERE id = :id
    ");

    $stmt->execute([
        'id' => (int)$_GET['disableUser']
    ]);

    header("Location: admin.php");
    exit;
}

if (isset($_GET['enableUser'])) {

    $stmt = $dbh->prepare("
        UPDATE utilisateur
        SET actif = 2
        WHERE id = :id
    ");

    $stmt->execute([
        'id' => (int)$_GET['enableUser']
    ]);

    header("Location: admin.php");
    exit;
}

if (isset($_GET['deleteVehicule'])) {

    $idVehicule = (int)$_GET['deleteVehicule'];

    try {

        $dbh->beginTransaction();

        $stmt = $dbh->prepare("
            DELETE FROM reservation
            WHERE id_vehicule = :id
        ");

        $stmt->execute([
            'id' => $idVehicule
        ]);

        $stmt = $dbh->prepare("
            DELETE FROM vehicule
            WHERE id = :id
        ");

        $stmt->execute([
            'id' => $idVehicule
        ]);

        $dbh->commit();

    } catch(PDOException $e) {

        $dbh->rollBack();
        die($e->getMessage());
    }

    header("Location: admin.php");
    exit;
}

$nbVehicules = $dbh->query("
    SELECT COUNT(*) FROM vehicule
")->fetchColumn();

$nbReservations = $dbh->query("
    SELECT COUNT(*)
    FROM reservation
    WHERE CURDATE() BETWEEN date_debut AND date_fin
")->fetchColumn();

$chiffreAffaires = $dbh->query("
    SELECT SUM(prix_total)
    FROM reservation
")->fetchColumn();

if (!$chiffreAffaires) {
    $chiffreAffaires = 0;
}

$utilisateurs = $dbh->query("
    SELECT *
    FROM utilisateur
    ORDER BY date_creation DESC
")->fetchAll(PDO::FETCH_ASSOC);

$vehicules = $dbh->query("
    SELECT *
    FROM vehicule
    ORDER BY date_creation DESC
")->fetchAll(PDO::FETCH_ASSOC);

$isLogged = isset($_SESSION['role']);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Administration DriveLoc</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="Location.css">
</head>

<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark navbar-custom py-4">
  <div class="container">
    <a class="navbar-brand" href="#">
      <img src="Image/logo.png" width="90">
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="menu">
      <ul class="navbar-nav ms-auto fs-5">
        <li class="nav-item"><a class="nav-link" href="index.php">Accueil</a></li>
        <li class="nav-item"><a class="nav-link" href="location.php">Nos Locations</a></li>

        <?php if ($isLogged): ?>
            <?php if ($_SESSION['role'] == 2): ?>
                <li class="nav-item"><a class="nav-link active" href="admin.php">Mon espace admin</a></li>
            <?php elseif ($_SESSION['role'] == 3): ?>
                <li class="nav-item"><a class="nav-link" href="espaceproprio.php">Mon espace</a></li>
            <?php else: ?>
                <li class="nav-item"><a class="nav-link" href="espace_client.php">Mon espace</a></li>
            <?php endif; ?>
        <?php else: ?>
            <li class="nav-item"><a class="nav-link" href="connexions.php">Connexion</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<div class="container my-5">

<h1 class="mb-4 text-center">Administration DriveLoc</h1>
<div class="text-end mb-4">
    <a href="deconnexions.php" class="btn btn-danger">
        Déconnexion
    </a>
</div>

<div class="row g-4 mb-5">

    <div class="col-md-4">
        <div class="card shadow text-center">
            <div class="card-body">
                <h2><?= $nbVehicules ?></h2>
                <p class="mb-0">Véhicules</p>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow text-center">
            <div class="card-body">
                <h2><?= $nbReservations ?></h2>
                <p class="mb-0">Réservations en cours</p>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow text-center">
            <div class="card-body">
                <h2><?= number_format($chiffreAffaires, 2, ',', ' ') ?> €</h2>
                <p class="mb-0">Chiffre d'affaires</p>
            </div>
        </div>
    </div>

</div>

<h2 class="mb-3">Gestion des utilisateurs</h2>

<table class="table table-striped table-bordered bg-white">

<thead class="table-dark">
<tr>
<th>ID</th>
<th>Nom complet</th>
<th>Email</th>
<th>Rôle</th>
<th>Statut</th>
<th>Action</th>
</tr>
</thead>

<tbody>

<?php foreach($utilisateurs as $u): ?>

<tr>
<td><?= $u['id'] ?></td>
<td><?= htmlspecialchars($u['prenom']) ?> <?= htmlspecialchars($u['nom']) ?></td>
<td><?= htmlspecialchars($u['email']) ?></td>

<td>
<?php
if($u['role'] == 1) echo "Administrateur";
elseif($u['role'] == 2) echo "Client";
elseif($u['role'] == 3) echo "Propriétaire";
?>
</td>

<td><?= $u['actif'] ? 'Actif' : 'Désactivé' ?></td>

<td>
<?php if($u['actif']): ?>
<a href="?disableUser=<?= $u['id'] ?>" class="btn btn-warning btn-sm">Désactiver</a>
<?php else: ?>
<a href="?enableUser=<?= $u['id'] ?>" class="btn btn-success btn-sm">Réactiver</a>
<?php endif; ?>
</td>

</tr>

<?php endforeach; ?>

</tbody>
</table>

<h2 class="mt-5 mb-3">Gestion des véhicules</h2>

<table class="table table-striped table-bordered bg-white">

<thead class="table-dark">
<tr>
<th>ID</th>
<th>Image</th>
<th>Titre</th>
<th>Marque</th>
<th>Modèle</th>
<th>Prix/Jour</th>
<th>Action</th>
</tr>
</thead>

<tbody>

<?php foreach($vehicules as $v): ?>

<tr>
<td><?= $v['id'] ?></td>
<td><img src="Image/<?= htmlspecialchars($v['image']) ?>" width="100"></td>
<td><?= htmlspecialchars($v['titre']) ?></td>
<td><?= htmlspecialchars($v['marque']) ?></td>
<td><?= htmlspecialchars($v['modele']) ?></td>
<td><?= $v['prix_par_jour'] ?> €</td>
<td>
<a href="?deleteVehicule=<?= $v['id'] ?>" class="btn btn-danger btn-sm">Supprimer</a>
</td>
</tr>

<?php endforeach; ?>

</tbody>
</table>

</div>

<footer class="text-white mt-5 p-4">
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
      <a class="d-block" href="#">Instagram</a>
      <a class="d-block" href="#">Facebook</a>
      <a class="d-block" href="#">Twitter</a>
    </div>
  </div>

  <p class="text-center mt-3 mb-0">
    © 2026 DriveLoc — Tous droits réservés
  </p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
