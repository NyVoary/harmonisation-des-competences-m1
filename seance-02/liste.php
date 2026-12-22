
  <?php
  require __DIR__ . '/inc/db.php';

  $pdo = connecter();
  $q = trim($_GET['q'] ?? '');

  $stmt = $pdo->prepare('SELECT * FROM equipements WHERE designation LIKE ? ORDER BY reference');
  $stmt->execute(['%' . $q . '%']);
  $equipements = $stmt->fetchAll();
  ?>
  <?php $page = 'liste'; include 'inc/header.php'; ?>


  <main class="container my-4">
    <h2>Équipements</h2>

    <form action="liste.php" method="get" class="row g-2 mb-3">
      <div class="col">
        <input type="text" name="q" value="<?= e($q) ?>" class="form-control" placeholder="Rechercher une désignation">
      </div>
      <div class="col-auto">
        <button type="submit" class="btn btn-primary">Rechercher</button>
      </div>
    </form>

    <table class="table table-striped table-hover">
      <thead>
        <tr>
          <th>Référence</th><th>Désignation</th><th>État</th><th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($equipements as $eq): ?>
          <tr>
            <td><?= e($eq['reference']) ?></td>
            <td><?= e($eq['designation']) ?></td>
            <td>
              <?php if ($eq['etat'] === 'Disponible') { ?>
                <span class="badge text-bg-success">Disponible</span>
              <?php } elseif ($eq['etat'] === 'Prêté') { ?>
                <span class="badge text-bg-warning">En prêt</span>
              <?php } elseif ($eq['etat'] === 'En panne') { ?>
                <span class="badge text-bg-danger">En panne</span>
              <?php } ?>
            </td>
            <td><a class="btn btn-sm btn-outline-primary" href="detail.php?id=<?= (int) $eq['id'] ?>">Voir</a></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </main>

<?php include 'inc/footer.php'; ?>

