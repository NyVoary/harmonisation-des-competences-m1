<?php
$titre = $titre ?? '';
$contenu = $contenu ?? '';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">
  <link href="<?= url('/css/style.css') ?>" rel="stylesheet">
  <title><?= e($titre) ?></title>
</head>
<body>
<?php $chemin = chemin_courant(); ?>

<nav class="navbar navbar-expand-md navbar-dark bg-primary">
  <div class="container">
    <a class="navbar-brand" href="<?= url('/') ?>">Prêt de matériel</a>
    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#menu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="menu">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link <?= $chemin === '/' ? 'active' : '' ?>"
             href="<?= url('/') ?>">Accueil</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= str_starts_with($chemin, '/equipements') ? 'active' : '' ?>"
             href="<?= url('/equipements') ?>">Équipements</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= $chemin === '/prets/nouveau' ? 'active' : '' ?>"
             href="<?= url('/prets/nouveau') ?>">Nouveau prêt</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<?= $contenu ?>

<footer class="text-center text-body-secondary border-top py-3 mt-5">
  <p>© 2026 ITUniversity</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
