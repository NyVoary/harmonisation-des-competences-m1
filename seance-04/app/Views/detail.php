<?php
/** @var array $equipement */
/** @var array $prets */
$equipement = $equipement ?? [];
$prets      = $prets ?? [];
?>
<main class="container my-4">
  <a href="<?= url('/equipements') ?>">← Retour à la liste</a>

  <div class="card my-3">
    <div class="card-body">
      <p class="card-text">
        <?= e($equipement['reference']) ?> · <?= e($equipement['designation']) ?>
        <span class="badge <?= classe_etat($equipement['etat']) ?>">
          <?= e($equipement['etat']) ?>
        </span>
      </p>

      <?php if ($equipement['etat'] === 'Disponible'): ?>
        <a href="<?= url('/prets/nouveau?equipement=' . (int) $equipement['id']) ?>"
           class="btn btn-outline-primary btn-sm">Emprunter</a>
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
          <?= e($pret['emprunteur']) ?> · <?= e($pret['date_sortie']) ?>
          → <?= e($pret['date_retour_prevue']) ?>
          <?php if ($pret['date_retour_effective']): ?>
            (rendu le <?= e($pret['date_retour_effective']) ?>)
          <?php else: ?>
            <form method="post"
                  action="<?= url('/prets/' . (int) $pret['id'] . '/retour') ?>"
                  class="d-inline">
              <button type="submit"
                      class="btn btn-sm btn-outline-secondary">Marquer comme rendu</button>
            </form>
          <?php endif; ?>
        </li>
      <?php endforeach; ?>
    </ul>
  <?php endif; ?>
</main>
