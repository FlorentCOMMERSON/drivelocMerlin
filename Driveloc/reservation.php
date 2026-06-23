<?php
session_start();
require_once "db.php";

if (!isset($_SESSION['id'])) {
    header("Location: connexions.php");
    exit;
}

$id_vehicule = $_GET['id'] ?? null;
if (!$id_vehicule) {
    header("Location: location.php");
    exit;
}

// Récupérer le véhicule — noms de colonnes corrigés
$stmt = $dbh->prepare("SELECT * FROM vehicule WHERE id = :id");
$stmt->execute(['id' => $id_vehicule]);
$vehicule = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$vehicule) {
    header("Location: location.php");
    exit;
}

$message   = "";
$prix_total = 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $date_debut = $_POST['date_debut'];
    $date_fin   = $_POST['date_fin'];

    $debut = new DateTime($date_debut);
    $fin   = new DateTime($date_fin);
    $jours = $debut->diff($fin)->days;

    if ($jours <= 0) {
        $message = "La date de fin doit être après la date de début.";
    } else {
        $prix_total = $jours * $vehicule['prix_par_jour'];

        // Vérifier disponibilité
        $check = $dbh->prepare("
            SELECT COUNT(*) FROM reservation
            WHERE id_vehicule = :id_vehicule
            AND statut != 'annulee'
            AND date_debut <= :date_fin
            AND date_fin >= :date_debut
        ");
        $check->execute([
            'id_vehicule' => $id_vehicule,
            'date_debut'  => $date_debut,
            'date_fin'    => $date_fin
        ]);

        if ($check->fetchColumn() > 0) {
            $message = "Ce véhicule n'est pas disponible sur cette période.";
        } else {
            $insert = $dbh->prepare("
                INSERT INTO reservation (id_utilisateur, id_vehicule, date_debut, date_fin, prix_total, statut)
                VALUES (:id_utilisateur, :id_vehicule, :date_debut, :date_fin, :prix_total, 'a_venir')
            ");
            $insert->execute([
                'id_utilisateur' => $_SESSION['id'],
                'id_vehicule'    => $id_vehicule,
                'date_debut'     => $date_debut,
                'date_fin'       => $date_fin,
                'prix_total'     => $prix_total
            ]);
            header("Location: espace_client.php?success=1");
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="Location.css">
    <title>Réservation - DriveLoc</title>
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
        <li class="nav-item"><a class="nav-link" href="location.php">Nos Locations</a></li>
        <?php if (isset($_SESSION['role'])): ?>
            <?php if ($_SESSION['role'] == 2): ?>
                <li class="nav-item"><a class="nav-link" href="admin.php">Mon espace admin</a></li>
            <?php elseif ($_SESSION['role'] == 3): ?>
                <li class="nav-item"><a class="nav-link" href="proprietaire.php">Mon espace</a></li>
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

<!-- FORMULAIRE RÉSERVATION -->
<div class="container my-5">
  <div class="card shadow p-4">

    <h3>Réserver — <?= htmlspecialchars($vehicule['titre']) ?></h3>
    <p class="text-muted"><?= htmlspecialchars($vehicule['prix_par_jour']) ?>€ / jour</p>

    <?php if ($message): ?>
      <div class="alert alert-danger"><?= $message ?></div>
    <?php endif; ?>

    <form method="POST">
      <div class="mb-3">
        <label class="form-label">Date de début</label>
        <input type="date" name="date_debut" class="form-control" required min="<?= date('Y-m-d') ?>">
      </div>
      <div class="mb-3">
        <label class="form-label">Date de fin</label>
        <input type="date" name="date_fin" class="form-control" required min="<?= date('Y-m-d') ?>">
      </div>

      <div class="alert alert-info" id="prix-total" style="display:none;">
        Prix total : <strong id="montant"></strong>€
      </div>

      <button type="submit" class="btn btn-primary w-100">Confirmer la réservation</button>
    </form>

  </div>
</div>

<!-- FOOTER -->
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
      <a href="#">Instagram</a>
      <a href="#">Facebook</a>
      <a href="#">Twitter</a>
    </div>
  </div>
  <p class="text-center mt-3 mb-0">© 2026 DriveLoc — Tous droits réservés</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
<script>
const prixJour = <?= $vehicule['prix_par_jour'] ?>;
const debut = document.querySelector('[name="date_debut"]');
const fin   = document.querySelector('[name="date_fin"]');

function calculPrix() {
    if (debut.value && fin.value) {
        const d1 = new Date(debut.value);
        const d2 = new Date(fin.value);
        const jours = Math.round((d2 - d1) / (1000 * 60 * 60 * 24));
        if (jours > 0) {
            document.getElementById('montant').textContent = (jours * prixJour).toFixed(2);
            document.getElementById('prix-total').style.display = 'block';
        }
    }
}

debut.addEventListener('change', calculPrix);
fin.addEventListener('change',   calculPrix);
</script>

</body>
</html>