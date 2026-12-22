<?php
$page = $page ?? '';
$titres = [
    'accueil'    => 'Tableau de bord',
    'liste'      => 'Équipements',
    'formulaire' => 'Nouveau prêt',
    'detail'     => 'Détail de l\'équipement',
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
  <title><?= e($titres[$page] ?? 'Accueil') ?> | Prêt de matériel</title>
</head>
<body>
<nav class="navbar navbar-expand-md navbar-dark bg-primary">
  <div class="container">
    <a class="navbar-brand" href="index.php">Prêt de matériel</a>
    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#menu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="menu">
      <ul class="navbar-nav">
        <li class="nav-item"><a class="nav-link <?= $page === 'accueil' ? 'active' : '' ?>" href="accueil.php" <?= $page === 'accueil' ? 'aria-current="page"' : '' ?>>Accueil</a></li>
        <li class="nav-item"><a class="nav-link <?= $page === 'liste' ? 'active' : '' ?>" href="liste.php" <?= $page === 'liste' ? 'aria-current="page"' : '' ?>>Équipements</a></li>
        <li class="nav-item"><a class="nav-link <?= $page === 'formulaire' ? 'active' : '' ?>" href="formulaire.php" <?= $page === 'formulaire' ? 'aria-current="page"' : '' ?>>Nouveau prêt</a></li>
        <li class="nav-item"><a class="nav-link <?= $page === 'detail' ? 'active' : '' ?>" href="detail.php" <?= $page === 'detail' ? 'aria-current="page"' : '' ?>>Détail</a></li>
      </ul>
    </div>
  </div>
</nav>
