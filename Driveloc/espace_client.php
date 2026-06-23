<?php
session_start();
require_once "db.php";

// Protection de la page
if (!isset($_SESSION['id'])) {
    header("Location: connexions.php");
    exit;
}

// Récupérer utilisateur
$sql = "SELECT * FROM utilisateur WHERE id = :id";
$stmt = $dbh->prepare($sql);

$stmt->execute([
    'id' => $_SESSION['id']
]);

$utilisateur = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$utilisateur) {
    session_destroy();
    header("Location: connexions.php");
    exit;
}

/* =========================
   RÉSERVATIONS
========================= */

$stmt = $dbh->prepare("
    SELECT r.*, v.titre, v.image
    FROM reservation r
    JOIN vehicule v ON r.id_vehicule = v.id
    WHERE r.id_utilisateur = :id
    ORDER BY r.date_debut DESC
");

$stmt->execute([
    'id' => $_SESSION['id']
]);

$reservations = $stmt->fetchAll(PDO::FETCH_ASSOC);

/* =========================
   ANNULATION
========================= */

if (isset($_GET['cancel'])) {

    $id_resa = $_GET['cancel'];

    $check = $dbh->prepare("
        SELECT * FROM reservation
        WHERE id = :id
        AND id_utilisateur = :user
    ");

    $check->execute([
        'id' => $id_resa,
        'user' => $_SESSION['id']
    ]);

    $resa = $check->fetch(PDO::FETCH_ASSOC);

    if ($resa && $resa['date_debut'] > date('Y-m-d')) {

        $update = $dbh->prepare("
            UPDATE reservation
            SET statut = 'annulee'
            WHERE id = :id
        ");

        $update->execute([
            'id' => $id_resa
        ]);
    }

    header("Location: espace_client.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Espace Client - DriveLoc</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="espaceclient.css">
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark navbar-custom py-4">
    <div class="container">

        <a class="navbar-brand" href="index.php">
            <img src="Image/logo.png" width="90" alt="Logo DriveLoc">
        </a>

        <div class="collapse navbar-collapse">
            <ul class="navbar-nav ms-auto fs-5">
                <li class="nav-item"><a class="nav-link" href="index.php">Accueil</a></li>
                <li class="nav-item"><a class="nav-link" href="location.php">Nos Locations</a></li>
                <li class="nav-item"><a class="nav-link active" href="espace_client.php">Mon espace</a></li>
            </ul>
        </div>

    </div>
</nav>

<!-- HEADER CLIENT -->
<div class="container my-5">

    <div class="card shadow-lg border-0">

        <div class="card-header bg-dark text-white text-center py-4">
            <h2 class="mb-1">Mon espace client</h2>
            <p class="mb-0">
                Bienvenue <?= htmlspecialchars($utilisateur['prenom']) ?>
            </p>
        </div>

        <div class="card-body p-4">

            <!-- INFOS -->
            <h5 class="mb-4">Informations personnelles</h5>

            <p><strong>Nom :</strong> <?= htmlspecialchars($utilisateur['nom']) ?></p>
            <p><strong>Prénom :</strong> <?= htmlspecialchars($utilisateur['prenom']) ?></p>
            <p><strong>Email :</strong> <?= htmlspecialchars($utilisateur['email']) ?></p>
            <p><strong>Téléphone :</strong> <?= htmlspecialchars($utilisateur['telephone']) ?></p>

            <hr>

            <!-- ACTIONS -->
            <div class="row g-3">
                <div class="col-md-4">
                    <a href="location.php" class="btn btn-dark w-100">Voir véhicules</a>
                </div>
                <div class="col-md-4">
                    <a href="modifier_profil.php" class="btn btn-outline-dark w-100">Modifier profil</a>
                </div>
                <div class="col-md-4">
                    <a href="deconnexions.php" class="btn btn-danger w-100">Déconnexion</a>
                </div>
            </div>

            <hr class="my-5">

            <!-- ========================= -->
            <!-- DASHBOARD RESERVATIONS -->
            <!-- ========================= -->

            <h3>Mes réservations</h3>

            <?php
            $today = date('Y-m-d');

            $encours = [];
            $avenir = [];
            $passe = [];
            $annule = [];

            foreach ($reservations as $r) {

                if ($r['statut'] === 'annulee') {
                    $annule[] = $r;

                } elseif ($r['date_debut'] > $today) {
                    $avenir[] = $r;

                } elseif ($r['date_fin'] < $today) {
                    $passe[] = $r;

                } else {
                    $encours[] = $r;
                }
            }
            ?>

            <!-- EN COURS -->
            <h5 class="text-success mt-4">En cours</h5>
            <div class="row g-3">
                <?php foreach ($encours as $r): ?>
                <div class="col-md-4">
                    <div class="card">
                        <img src="Image/<?= $r['image'] ?>" class="card-img-top">
                        <div class="card-body">
                            <h5><?= htmlspecialchars($r['titre']) ?></h5>
                            <p><?= $r['date_debut'] ?> → <?= $r['date_fin'] ?></p>
                            <span class="badge bg-success">En cours</span>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- À VENIR -->
            <h5 class="text-primary mt-4">À venir</h5>
            <div class="row g-3">
                <?php foreach ($avenir as $r): ?>
                <div class="col-md-4">
                    <div class="card">
                        <img src="Image/<?= $r['image'] ?>" class="card-img-top">
                        <div class="card-body">
                            <h5><?= htmlspecialchars($r['titre']) ?></h5>
                            <p><?= $r['date_debut'] ?> → <?= $r['date_fin'] ?></p>

                            <span class="badge bg-primary">À venir</span>

                            <?php if ($r['statut'] !== 'annulee'): ?>
                                <a href="espace_client.php?cancel=<?= $r['id'] ?>"
                                   class="btn btn-danger btn-sm mt-2"
                                   onclick="return confirm('Annuler cette réservation ?')">
                                   Annuler
                                </a>
                            <?php else: ?>
                                <span class="badge bg-danger mt-2">Annulée</span>
                            <?php endif; ?>

                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- PASSÉES -->
            <h5 class="text-secondary mt-4">Passées</h5>
            <div class="row g-3">
                <?php foreach ($passe as $r): ?>
                <div class="col-md-4">
                    <div class="card">
                        <img src="Image/<?= $r['image'] ?>" class="card-img-top">
                        <div class="card-body">
                            <h5><?= htmlspecialchars($r['titre']) ?></h5>
                            <p><?= $r['date_debut'] ?> → <?= $r['date_fin'] ?></p>
                            <span class="badge bg-secondary">Terminé</span>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- ANNULÉES -->
            <h5 class="text-danger mt-4">Annulées</h5>
            <div class="row g-3">
                <?php foreach ($annule as $r): ?>
                <div class="col-md-4">
                    <div class="card border-danger">
                        <img src="Image/<?= $r['image'] ?>" class="card-img-top">
                        <div class="card-body">
                            <h5><?= htmlspecialchars($r['titre']) ?></h5>
                            <p><?= $r['date_debut'] ?> → <?= $r['date_fin'] ?></p>
                            <span class="badge bg-danger">Annulée</span>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

        </div>
    </div>
</div>

<!-- FOOTER -->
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
  <p class="text-center mt-3 mb-0">© 2026 LocDrive — Tous droits réservés</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>