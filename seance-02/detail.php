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
<?php $page = 'detail'; include 'inc/header.php'; ?>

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
              <?php /* EXPÉRIENCE B (faille XSS). À faire uniquement en local.

                TODO 1 (préparer) : dans le terminal, lancer  php init.php  pour que des équipements soient de nouveau disponibles.

                TODO 2 (SANS échappement) : sur la ligne ci-dessous, remplacer seulement  <?= e($pret['emprunteur']) ?>  par
                <?= $pret['emprunteur'] ?>
                (garder le reste de la ligne tel quel). Noter cette ligne dans le journal.

                TODO 3 (enregistrer le prêt piégé) : dans formulaire.php, enregistrer un prêt valide (e-mail, dates, équipement disponible)
                avec comme nom d'emprunteur exactement :  <script>alert('XSS')</script>

                TODO 4 (observer) : ouvrir la page de l'équipement concerné (detail.php?id=...).
                Noter ce qui se passe (une fenêtre s'ouvre ?) et regarder le code source de la page (Ctrl+U) à l'endroit du nom.

                TODO 5 (correction) : remettre  e( )  autour de  $pret['emprunteur']  puis recharger la page.
                Noter ce qui s'affiche maintenant, et le code source (Ctrl+U) à l'endroit du nom.

                TODO 6 (nettoyer) : relancer  php init.php  pour supprimer le prêt piégé de la base. */ ?>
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

<?php include 'inc/footer.php'; ?>
