<?php
$compteurs = $compteurs ?? ['Disponible' => 0, 'Prêté' => 0, 'En panne' => 0];
?>

<main class="container my-4">
  <h2>Tableau de bord</h2>

  <div class="row g-3">
    <div class="col-md-4">
      <div class="card text-center">
        <div class="card-body">
          <h3 class="display-6"><?= $compteurs['Disponible'] ?></h3>
          <span class="badge text-bg-success">Disponible</span>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card text-center">
        <div class="card-body">
          <h3 class="display-6"><?= $compteurs['Prêté'] ?></h3>
          <span class="badge text-bg-warning">En prêt</span>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card text-center">
        <div class="card-body">
          <h3 class="display-6"><?= $compteurs['En panne'] ?></h3>
          <span class="badge text-bg-danger">En panne</span>
        </div>
      </div>
    </div>
  </div>
</main>

