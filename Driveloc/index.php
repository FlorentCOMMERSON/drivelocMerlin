<?php
session_start();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="main.css">
    <title>LocDrive - Accueil</title>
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
        <li class="nav-item"><a class="nav-link active" href="index.php">Accueil</a></li>
        <li class="nav-item"><a class="nav-link" href="location.php">Nos Locations</a></li>

        <?php if (isset($_SESSION['role'])): ?>
            <?php if ($_SESSION['role'] == 2): ?>
                <li class="nav-item"><a class="nav-link" href="admin.php">Mon espace admin</a></li>
            <?php elseif ($_SESSION['role'] == 3): ?>
                <li class="nav-item"><a class="nav-link" href="espaceproprio.php">Mon espace</a></li>
            <?php else: ?>
                <li class="nav-item"><a class="nav-link" href="espace_client.php">Mon espace</a></li>
            <?php endif; ?>
        <?php else: ?>
            <li class="nav-item"><a class="nav-link" href="connexions.php">Connexion</a></li>
        <?php endif; ?>

        ça marche pas c'est nul ! C'était mieux chez Théo !
      </ul>
    </div>
  </div>
</nav>

<!-- CAROUSEL -->
<div id="carouselExample" class="carousel slide" data-bs-ride="carousel">
  <div class="carousel-indicators">
    <button type="button" data-bs-target="#carouselExample" data-bs-slide-to="0" class="active"></button>
    <button type="button" data-bs-target="#carouselExample" data-bs-slide-to="1"></button>
    <button type="button" data-bs-target="#carouselExample" data-bs-slide-to="2"></button>
  </div>
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="Image/image4.jpg" class="d-block w-100" alt="image 1">
    </div>
    <div class="carousel-item">
      <img src="Image/S0-pourquoi-la-nouvelle-mercedes-maybach-classe-s-ne-sera-pas-aussi-luxueuse-en-europe-qu-ailleurs-221107.jpg" class="d-block w-100" alt="image 2">
    </div>
    <div class="carousel-item">
      <img src="Image/Brabus.jpg" class="d-block w-100" alt="image 3">
    </div>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
    <span class="carousel-control-prev-icon"></span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
    <span class="carousel-control-next-icon"></span>
  </button>
</div>

<!-- PRÉSENTATION -->
<div class="container my-5">
  <div class="presentation-box">
    <h2>LocDrive</h2>
    <p>Bienvenue à <strong>LocDrive</strong>, l'agence de location qui allie excellence et petit prix.</p>
    <p>Votre partenaire de confiance pour la location simple, rapide et sans stress. Nous proposons une sélection de biens et de solutions adaptées à vos besoins, que ce soit pour un court ou long séjour.</p>
    <p>Notre priorité est de vous offrir un service transparent, réactif et de qualité, afin de vous garantir une expérience de location fluide du début à la fin.</p>
    <p>Découvrez dès maintenant nos offres et trouvez le véhicule qui vous correspond.</p>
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



