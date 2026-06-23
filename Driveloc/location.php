<?php
session_start();
require_once "db.php";

$isLogged = isset($_SESSION['role']);

// FILTRE
$categorie = $_GET['categorie'] ?? '';

if ($categorie) {
    $stmt = $dbh->prepare("
        SELECT *
        FROM vehicule
        WHERE categorie = :categorie
        AND disponible = 1
        ORDER BY titre
    ");

    $stmt->execute([
        'categorie' => $categorie
    ]);

} else {
    $stmt = $dbh->query("
        SELECT *
        FROM vehicule
        WHERE disponible = 1
        ORDER BY titre
    ");
}

$vehicles = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="Location.css">
    <title>Location de véhicules</title>
</head>

<body>

<!-- NAVBAR -->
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
        <li class="nav-item"><a class="nav-link active" href="location.php">Nos Locations</a></li>

        <?php if ($isLogged): ?>

    <?php if ($_SESSION['role'] == 2): ?>
        <li class="nav-item">
            <a class="nav-link" href="admin.php">Mon espace admin</a>
        </li>

    <?php elseif ($_SESSION['role'] == 3): ?>
        <li class="nav-item">
            <a class="nav-link" href="espaceproprio.php">Mon espace</a>
        </li>

    <?php else: ?>
        <li class="nav-item">
            <a class="nav-link" href="espace_client.php">Mon espace</a>
        </li>
    <?php endif; ?>

<?php else: ?>

    <li class="nav-item">
        <a class="nav-link" href="connexions.php">Connexion</a>
    </li>

<?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<!-- HERO -->
<header class="hero text-white">
  <div class="hero-top text-center py-5">
    <h1>Location de véhicules</h1>
    <p>Choisissez votre véhicule et réservez en quelques clics</p>
  </div>
  <div class="hero-bottom">
    <img src="Image/Aston.jpg" class="img-fluid w-100" alt="voiture">
  </div>
</header>

<?php if (!$isLogged): ?>
<div class="alert alert-info text-center mt-3">
    Connectez-vous pour réserver un véhicule
</div>
<?php endif; ?>

<!-- FILTRE -->
<div class="container mt-4">
<form method="GET" class="row g-3 align-items-end filtre-box">

    <div class="col-md-4">
      <label class="form-label text-white">Catégorie</label>
      <select name="categorie" class="form-select">
        <option value="">Toutes les catégories</option>
        <option value="voiture" <?= $categorie == 'voiture' ? 'selected' : '' ?>>Voiture</option>
        <option value="velo" <?= $categorie == 'velo' ? 'selected' : '' ?>>Vélo</option>
        <option value="utilitaire" <?= $categorie == 'utilitaire' ? 'selected' : '' ?>>Utilitaire</option>
        <option value="electrique" <?= $categorie == 'electrique' ? 'selected' : '' ?>>Électrique</option>
      </select>
    </div>

    <div class="col-md-3">
      <button type="submit" class="btn btn-primary w-100">Filtrer</button>
    </div>

    <?php if ($categorie): ?>
    <div class="col-md-2">
      <a href="location.php" class="btn btn-secondary w-100">Réinitialiser</a>
    </div>
    <?php endif; ?>

</form>
</div>

<!-- LISTE VÉHICULES -->
<div class="container my-5">

<?php if (empty($vehicles)): ?>
    <div class="alert alert-warning text-center">
        Aucun véhicule disponible.
    </div>
<?php endif; ?>

<div class="row g-4">

<?php foreach ($vehicles as $v): ?>
    <div class="col-md-4">
        <div class="card shadow">

            <img src="Image/<?= htmlspecialchars($v['image']) ?>" class="card-img-top" alt="véhicule">

            <div class="card-body">

                <h5 class="card-title">
                    <?= htmlspecialchars($v['titre']) ?>
                </h5>

                <p class="card-text">
                    <?= htmlspecialchars($v['description']) ?>
                </p>

                <p>
                    <strong><?= htmlspecialchars($v['prix_par_jour']) ?> € / jour</strong>
                </p>

                <?php if ($isLogged): ?>
                    <a href="reservation.php?id=<?= $v['id'] ?>" class="btn btn-primary w-100">
                        Réserver
                    </a>
                <?php else: ?>
                    <a href="connexions.php" class="btn btn-warning w-100">
                        Connectez-vous pour réserver
                    </a>
                <?php endif; ?>

            </div>
        </div>
    </div>
<?php endforeach; ?>

</div>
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