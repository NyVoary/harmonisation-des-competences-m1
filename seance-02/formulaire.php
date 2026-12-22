<?php
  require __DIR__ . '/inc/db.php';
  $pdo = connecter();
  $erreurs       = [];
  $nom           = '';
  $email         = '';
  $date_sortie   = '';
  $date_retour   = '';
  $remarques     = '';
  $equipement_id = (int) ($_GET['equipement'] ?? 0);


  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom           = trim($_POST['nom'] ?? '');
    $email         = trim($_POST['email'] ?? '');
    $equipement_id = (int) ($_POST['equipement'] ?? 0);
    $date_sortie   = $_POST['date_sortie'] ?? '';
    $date_retour   = $_POST['date_retour'] ?? '';
    $remarques     = trim($_POST['remarques'] ?? '');

    if ($nom === '') {
       $erreurs[] = 'Le nom de l\'emprunteur est obligatoire.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = 'L\'adresse e-mail n\'est pas valide.';
    }
    if ($date_sortie === '') {
        $erreurs[] = 'La date de sortie est obligatoire.';
    }
    if ($date_retour === '') {
        $erreurs[] = 'La date de retour prévue est obligatoire.';
    }
    if ($date_sortie !== '' && $date_retour !== '' && $date_retour < $date_sortie) {
        $erreurs[] = 'Le retour prévu ne peut pas être antérieur à la date de sortie.';
    }

    $verif = $pdo->prepare('SELECT COUNT(*) FROM equipements WHERE id = ? AND etat = ?');
    $verif->execute([$equipement_id, 'Disponible']);
    if ($verif->fetchColumn() == 0) {
        $erreurs[] = 'Cet équipement n\'existe pas ou n\'est pas disponible.';
    }

    if (empty($erreurs)) {
      try {
          $pdo->beginTransaction();
          $ajout = $pdo->prepare('INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques) VALUES (?, ?, ?, ?, ?, ?)');
          $ajout->execute([$equipement_id, $nom, $email, $date_sortie, $date_retour, $remarques]);
          
          $maj = $pdo->prepare('UPDATE equipements SET etat = ? WHERE id = ?');
          $maj->execute(['Prêté', $equipement_id]);
          
          $pdo->commit();

          header('Location: detail.php?id=' . $equipement_id);
          exit;
      } catch (PDOException $ex) {
          $pdo->rollBack();
          $erreurs[] = 'Erreur lors de l\'enregistrement du prêt.';
       }
    }
  }

   $equipements = $pdo->query("SELECT id, reference, designation FROM equipements WHERE etat = 'Disponible' ORDER BY reference")->fetchAll();
?>
<?php $page = 'formulaire'; include 'inc/header.php'; ?>

  <main class="container my-4">
    <h2>Nouveau prêt</h2>

    <?php if (!empty($erreurs)): ?>
      <div class="alert alert-danger">
        <ul class="mb-0">
          <?php foreach ($erreurs as $erreur): ?>
            <li><?= e($erreur) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <form action="formulaire.php" method="post">

    <div class="mb-3">
        <label for="emprunteur" class="form-label">Nom de l'emprunteur</label>
        <input type="text" id="emprunteur" name="nom" value="<?= e($nom) ?>" class="form-control" required>
    </div>

    <div class="mb-3">
        <label for="email" class="form-label">E-mail</label>
        <input type="email" id="email" name="email" value="<?= e($email) ?>" class="form-control" required>
    </div>

    <div class="mb-3">
        <label for="equipement" class="form-label">Équipement</label>
        <select id="equipement" name="equipement" class="form-select" required>
        <?php foreach ($equipements as $eq): ?>
          <option value="<?= (int) $eq['id'] ?>" <?= $eq['id'] == $equipement_id ? 'selected' : '' ?>>
            <?= e($eq['reference']) ?> · <?= e($eq['designation']) ?>
          </option>
        <?php endforeach; ?>
        </select>
    </div>

    <div class="row mb-3">
      <div class="col-md-6">
        <label for="date_sortie" class="form-label">Date de sortie</label>
        <input type="date" id="date_sortie" name="date_sortie" value="<?= e($date_sortie) ?>" class="form-control" required>
      </div>
      <div class="col-md-6">
        <label for="date_retour" class="form-label">Retour prévu</label>
        <input type="date" id="date_retour" name="date_retour" value="<?= e($date_retour) ?>" class="form-control" required>
      </div>
    </div>

    <div class="mb-3">
        <label for="remarques" class="form-label">Remarques</label>
        <textarea id="remarques" name="remarques" rows="3" class="form-control"><?= e($remarques) ?></textarea>
    </div>

    <button type="submit" class="btn btn-primary">Enregistrer le prêt</button>
    </form>
  </main>

<?php include 'inc/footer.php'; ?>
