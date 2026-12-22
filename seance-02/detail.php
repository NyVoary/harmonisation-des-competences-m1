<?php
  require __DIR__ . '/inc/db.php';
  $pdo = connecter();
  $id         = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
  $equipement = false;
  $prets      = [];

  if ($id !== false && $id > 0) {
      $stmt = $pdo->prepare('SELECT * FROM equipements WHERE id = ?');
      $stmt->execute([$id]);
      $equipement = $stmt->fetch();
  }

  if (!$equipement) {
      http_response_code(404);
  }

  if ($equipement) {
      $stmt = $pdo->prepare('SELECT emprunteur, date_sortie, date_retour_prevue, date_retour_effective FROM prets WHERE equipement_id = ? ORDER BY date_sortie DESC, id DESC');
      $stmt->execute([$id]);
      $prets = $stmt->fetchAll();
  }
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
  <title>Équipements | Prêt de matériel</title>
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
          <li class="nav-item"><a class="nav-link" href="index.php">Accueil</a></li>
          <li class="nav-item"><a class="nav-link" href="liste.php">Équipements</a></li>
          <li class="nav-item"><a class="nav-link" href="formulaire.php">Nouveau prêt</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <main class="container my-4">
    <?php if (!$equipement): ?>
        <div class="alert alert-danger">Équipement introuvable.</div>
        <a href="liste.php">← Retour à la liste</a>
      <?php else: ?>

    <a href="liste.php">← Retour à la liste</a>
    <div class="card mb-3">
      <div class="card-body">
        <p class="card-text">
          <?= e($equipement['reference']) ?> · <?= e($equipement['designation']) ?>
          <?php if ($equipement['etat'] === 'Disponible'): ?>
            <span class="badge text-bg-success">Disponible</span>
          <?php elseif ($equipement['etat'] === 'Prêté'): ?>
            <span class="badge text-bg-warning">En prêt</span>
          <?php else: ?>
            <span class="badge text-bg-danger">En panne</span>
          <?php endif; ?>
        </p>

        <?php if ($equipement['etat'] === 'Disponible'): ?>
            <a href="formulaire.php?equipement=<?= (int) $equipement['id'] ?>" class="btn btn-outline-primary btn-sm">Emprunter</a>
          <?php endif; ?>
      </div>
    </div>

    <h3>Historique des prêts</h3>
    <?php if (empty($prets)): ?>
        <p>Aucun prêt pour cet équipement.</p>
      <?php else: ?>
        <ul>
          <?php foreach ($prets as $pret): ?>
            <li>
              <?= e($pret['emprunteur']) ?> · <?= e($pret['date_sortie']) ?> → <?= e($pret['date_retour_prevue']) ?>
              <?php if ($pret['date_retour_effective']): ?>
                (rendu le <?= e($pret['date_retour_effective']) ?>)
              <?php endif; ?>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>

    <?php endif; ?>
  </main>

  <footer class="text-center text-body-secondary border-top py-3 mt-5">
    <p>© 2026 ITUniversity</p>
  </footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
